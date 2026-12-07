<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use App\Models\BestSeller;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Enums\SortDirection;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

/**
 * @extends ModelResource<BestSeller>
 */
class BestSellerResource extends ModelResource
{
    protected string $model = BestSeller::class;

    protected string $title = 'Хиты продаж';

    protected string $column = 'name';

    protected string $sortColumn = 'sort';

    protected SortDirection $sortDirection = SortDirection::ASC;

    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Image::make('Картинка', 'image')->disk('public'),
            Text::make('Название', 'name')->sortable(),
            Number::make('Порядок', 'sort')->sortable(),
            Switcher::make('Активен', 'is_active')->sortable(),
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                Text::make('Название', 'name')
                    ->required()
                    ->placeholder('Введите название'),
                Image::make('Картинка', 'image')
                    ->disk('public')
                    ->dir('best-sellers')
                    ->allowedExtensions(['jpg', 'jpeg', 'png', 'webp'])
                    // Обязательна только при создании: при редактировании остаётся старая.
                    ->required(fn () => $this->getItemID() === null),
                Number::make('Порядок', 'sort')
                    ->min(0)
                    ->default(0)
                    ->hint('Чем меньше число, тем выше в списке'),
                Switcher::make('Активен', 'is_active')
                    ->default(true),
            ]),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'name'),
            Image::make('Картинка', 'image')->disk('public'),
            Number::make('Порядок', 'sort'),
            Switcher::make('Активен', 'is_active'),
        ];
    }

    /**
     * @param BestSeller $item
     *
     * @return array<string, mixed>
     */
    protected function rules(mixed $item): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // При редактировании картинку можно не перезагружать — остаётся старая.
            'image' => [$item?->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return list<string>
     */
    protected function search(): array
    {
        return ['id', 'name'];
    }
}
