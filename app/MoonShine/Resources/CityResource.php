<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use App\Models\City;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends ModelResource<City>
 */
class CityResource extends ModelResource
{
    protected string $model = City::class;

    protected string $title = 'Города';

    protected string $column = 'name';

    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Название', 'name')->sortable(),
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
                    ->placeholder('Введите название города'),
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
            Text::make('Название', 'name'),
            HasMany::make('Менеджеры', 'managers', resource: ManagerResource::class),
        ];
    }

    /**
     * @param City $item
     *
     * @return array<string, mixed>
     */
    protected function rules(mixed $item): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities', 'name')->ignore($item?->getKey()),
            ],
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
