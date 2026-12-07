<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\ConfiguratorContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use App\MoonShine\Resources\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRoleResource;
use App\MoonShine\Resources\CategoryResource;
use App\MoonShine\Resources\ProductResource;
use App\MoonShine\Resources\BrandResource;
use App\MoonShine\Resources\UserResource;
use App\MoonShine\Resources\OrderResource;
use App\MoonShine\Resources\OrderItemResource;
use App\MoonShine\Resources\PersonalDiscountResource;
use App\MoonShine\Resources\CarMarkResource;
use App\MoonShine\Resources\CarModelResource;
use App\MoonShine\Resources\CityResource;
use App\MoonShine\Resources\ManagerResource;
use App\MoonShine\Resources\BestSellerResource;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\MoonShineAuth;
use MoonShine\MenuManager\MenuItem;
use MoonShine\Permissions\Traits\HasMoonShinePermissions;
use MoonShine\Permissions\Traits\WithPermissions;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * @param  MoonShine  $core
     * @param  MoonShineConfigurator  $config
     *
     */
    public function boot(CoreContract $core, ConfiguratorContract $config): void
    {
        $core
            ->resources([
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
                CategoryResource::class,
                ProductResource::class,
                BrandResource::class,
                UserResource::class,
                OrderResource::class,
                OrderItemResource::class,
                PersonalDiscountResource::class,
                CarMarkResource::class,
                CarModelResource::class,
                CityResource::class,
                ManagerResource::class,
                BestSellerResource::class,
            ])
            ->pages([
                ...$config->getPages(),
            ])
        ;
    }

    public function menu(): array
    {
        return [
            MenuItem::make('Каталог', [
                MenuItem::make('Категории', new CategoryResource())->canSee(fn() => MoonshineUser::$moonshine_user_role_id === 2),
                MenuItem::make('Товары', ProductResource::class),
                MenuItem::make('Бренд', BrandResource::class),
                MenuItem::make('Персональные скидки', new PersonalDiscountResource()),
                MenuItem::make('Хиты продаж', BestSellerResource::class),
            ]),
            MenuItem::make('Пользователи', [
                MenuItem::make('Пользователи', new UserResource()),
            ]),
            MenuItem::make('Справочники', [
                MenuItem::make('Марки', CarMarkResource::class),
                MenuItem::make('Модели', CarModelResource::class),
                MenuItem::make('Города', CityResource::class),
                MenuItem::make('Менеджеры', ManagerResource::class),
            ]),
            MenuItem::make('Заказы', [
                MenuItem::make('Заказы', new OrderResource()),
                MenuItem::make('Элементы заказов', new OrderItemResource()),
            ]),
        ];
    }
}
