<?php

namespace App\Http\Middleware;

use App\Enum\Common;
use App\Http\Resources\ApiResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Interfaces\Permission\PermissionServiceInterface as PermissionService;
use Illuminate\Support\Str;

class CheckApiPermission
{

    private $permissionService;
    private $auth;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
        $this->auth = auth(Common::API);
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $action = $request->route()->getActionName();
        [$controller, $method] = explode('@', $action);

        $controllerName = str_replace('_controller', 's', Str::snake(class_basename($controller)));
        $permissionName = "{$controllerName}:{$method}";

        if(!$permission = $this->permissionService->findByField('name', $permissionName)){
            return ApiResource::message('Không tìm thấy quyền trong danh sách', Response::HTTP_NOT_FOUND);
        }
        
        $requireValue = $permission->value;

        /** @var User user */
        $user = $this->auth->user();
        if(!$user){
            return ApiResource::message('Không thể xác thực được user', Response::HTTP_UNAUTHORIZED);
        }
        $user->load('user_catalogues.permissions');

        $hasPermission = false;
        foreach($user->user_catalogues as $key => $val){
            $permissions = $val->permissions->where('module',  $controllerName)->pluck('value')->toArray();
            $totalPermissions = array_reduce($permissions, function($carry, $item){
                return $carry | $item;
            }, 0);
            if(($totalPermissions & $requireValue) === $requireValue){
                $hasPermission = true;
                break;
            }
        }
        if(!$hasPermission){
            return ApiResource::message('Bạn không có quyền truy cập chức năng này', Response::HTTP_FORBIDDEN);
        }
        
        return $next($request);
    }
}
