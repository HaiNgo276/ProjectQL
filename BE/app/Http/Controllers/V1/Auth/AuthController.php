<?php
namespace App\Http\Controllers\V1\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\AuthRequest;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Response;
use App\Services\Interfaces\Auth\AuthServiceInterface as AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller {

    private $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(AuthRequest $request) : JsonResponse{
        $response = $this->authService->signin($request);
        return ApiResource::ok($response['auth'], 'success')->withCookie($response['cookie']); 
    }

    public function me(Request $request) : JsonResponse{
        $response =  $this->authService->getMe();
        return ApiResource::ok($response, 'success');
    }

    public function refresh(Request  $request) : JsonResponse {
        $response =  $this->authService->refresh($request);
        return ApiResource::ok($response['auth'])->withCookie($response['cookie']);
    }

    public function logout() : JsonResponse {
        $response = $this->authService->logout();
        return ApiResource::message('Đăng xuất thành công');
        
    }

}