<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enum\Common;
use App\Http\Resources\ApiResource;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;

class Jwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $guarad = Common::API): Response{
        try {
            if(!$request->hasHeader('Authorization')){
                return ApiResource::message('Khong tim thay AccessToken hop le', Response::HTTP_NOT_FOUND);
            }
            $payload = JWTAuth::parseToken()->getPayload();
            if($payload->get('guard') !== $guarad){
                return ApiResource::message('AccessToken khong hop le', Response::HTTP_BAD_REQUEST);
            }
            $user = JWTAuth::parseToken()->authenticate();
            if(!$user){
                return ApiResource::message('AccessToken khong hop le', Response::HTTP_BAD_REQUEST);
            }
            return $next($request);
        }catch(TokenInvalidException $e){
            return ApiResource::message('AccessToken khong dung format', Response::HTTP_BAD_REQUEST);
        } catch(TokenExpiredException $e){
            return ApiResource::message('AccessToken da het han', Response::HTTP_BAD_REQUEST);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
