<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use App\Models\Manager;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends ModelResource<Manager>
 */
class ManagerResource extends ModelResource
{
    protected string $model = Manager::class;

    protected string $title = 'Менеджеры';

    protected string $column = 'name';

    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Имя', 'name')->sortable(),
            BelongsTo::make('Город', 'city', 'name', CityResource::class)->sortable(),
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                Text::make('Имя', 'name')
                    ->required()
                    ->placeholder('Введите имя менеджера'),
                BelongsTo::make('Город', 'city', 'name', CityResource::class)
                    ->nullable()
                    ->searchable()
                    ->placeholder('Выберите город'),
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Имя', 'name'),
            BelongsTo::make('Город', 'city', 'name', CityResource::class),
        ];
    }

    /**
     * @param Manager $item
     *
     * @return array<string, string[]|string>
     */
    protected function rules(mixed $item): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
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
