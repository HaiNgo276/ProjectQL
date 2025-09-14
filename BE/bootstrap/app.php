<?php

use App\Http\Middleware\CheckApiPermission;
use App\Http\Middleware\ConvertCamelCasetoSnakeCase;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Jwt;
use App\Http\Resources\ApiResource;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: [
            __DIR__ . '/../routes/api.php',
            __DIR__ . '/../routes/modules/user.php',
            __DIR__ . '/../routes/modules/permission.php',
            __DIR__ . '/../routes/modules/post.php',
            __DIR__ . '/../routes/modules/product.php',
            __DIR__ . '/../routes/modules/attribute.php',
    ],
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt' => Jwt::class,
            'convertKey' => ConvertCamelCasetoSnakeCase::class,
            'checkApiPermission' => CheckApiPermission::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return ApiResource::message($e->getMessage(), Response::HTTP_UNAUTHORIZED);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return ApiResource::message($e->getMessage(), Response::HTTP_NOT_FOUND);
        });

        // $exceptions->render(function (Exception $e, Request $request) {
        //     return ApiResource::message($e->getMessage(), Response::HTTP_NOT_FOUND);
        // });

        $exceptions->render(function (\Throwable $e, Request $request) {
            Log::error('Loại Exception: ' . get_class($e));
            Log::error('Thông điệp Exception: ' . $e->getMessage());
            return ApiResource::message($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        });
    })->create();
