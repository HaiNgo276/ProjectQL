<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Interfaces\Auth\AuthServiceInterface;
use App\Services\Impl\Auth\AuthService;

use App\Services\Impl\User\UserService;
use App\Services\Interfaces\User\UserServiceInterface;

use App\Services\Impl\User\UserCatalogueService;
use App\Services\Interfaces\User\UserCatalogueServiceInterface;

use App\Services\Impl\Permission\PermissionService;
use App\Services\Interfaces\Permission\PermissionServiceInterface;

use App\Services\Impl\ImageService;
use App\Services\Interfaces\ImageServiceInterface;

use App\Services\Impl\Post\PostCatalogueService;
use App\Services\Interfaces\Post\PostCatalogueServiceInterface;

use App\Services\Impl\Post\PostService;
use App\Services\Interfaces\Post\PostServiceInterface;

use App\Services\Impl\Product\ProductCatalogueService;
use App\Services\Interfaces\Product\ProductCatalogueServiceInterface;

use App\Services\Impl\Product\ProductService;
use App\Services\Interfaces\Product\ProductServiceInterface;

use App\Services\Impl\Attribute\AttributeCatalogueService;
use App\Services\Interfaces\Attribute\AttributeCatalogueServiceInterface;

use App\Services\Impl\Attribute\AttributeService;
use App\Services\Interfaces\Attribute\AttributeServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(UserCatalogueServiceInterface::class, UserCatalogueService::class);
        $this->app->bind(PermissionServiceInterface::class, PermissionService::class);
        $this->app->bind(ImageServiceInterface::class, ImageService::class);
        $this->app->bind(PostCatalogueServiceInterface::class, PostCatalogueService::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(ProductCatalogueServiceInterface::class, ProductCatalogueService::class);
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
        $this->app->bind(AttributeCatalogueServiceInterface::class, AttributeCatalogueService::class);
        $this->app->bind(AttributeServiceInterface::class, AttributeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
