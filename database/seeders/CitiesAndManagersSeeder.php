<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Manager;
use Illuminate\Database\Seeder;

/**
 * Справочник городов и менеджеров.
 *
 * Запуск: php artisan db:seed --class=CitiesAndManagersSeeder
 *
 * Повторный запуск безопасен: существующие города и менеджеры
 * не дублируются, добавляются только новые.
 */
class CitiesAndManagersSeeder extends Seeder
{
    /**
     * Город => список менеджеров этого города.
     * Город без менеджеров — пустой массив.
     */
    protected array $data = [
        // 'Актау' => [
        //     'Иванов Иван',
        //     'Петров Пётр',
        // ],
        // 'Актобе' => [],
        'Актау' => [
            'Конарбай Усен',
            'Рахметов Темирхан',
            'Керимов Шериф',
            'Базарханов Косай',
            'Ялдыров Омирбек',
            'Файзов Нурсултан'
        ],
        'Актобе' => [
            'Байбараков Атабек',
            'Нағашыбаев Асылхан'
        ],
        'Атырау' => [
            '⁠Құрманғазы Батырхан Сакенұлы'
        ],
        'Жанаозен' => [
            'Беккалиев Кенжебай',
            '⁠Жорасов Нурадил',
            '⁠Нурдаулетов Батырхан'
        ]
    ];

    public function run(): void
    {
        foreach ($this->data as $cityName => $managers) {
            $city = City::firstOrCreate(['name' => trim($cityName)]);

            foreach ($managers as $managerName) {
                Manager::firstOrCreate([
                    'name' => trim($managerName),
                    'city_id' => $city->id,
                ]);
            }
        }
    }
}
