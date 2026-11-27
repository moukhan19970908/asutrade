<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Manager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Справочники городов и менеджеров для регистрации клиента
 * в мобильном приложении ASU Auto (POST /api/createUser).
 *
 * Данные берутся из локальной БД (админка MoonShine), к 1С не обращаемся.
 */
class RegistrationReferenceController extends Controller
{
    /**
     * GET /api/getCities
     *
     * Возвращает все города, отсортированные по названию.
     */
    public function getCities(): JsonResponse
    {
        $cities = City::query()
            ->orderBy('name')
            ->get()
            ->map(fn (City $city) => [
                'id' => $city->id,
                'name' => $city->name,
            ]);

        return response()->json($cities, 200);
    }

    /**
     * GET /api/getManagers
     * GET /api/getManagers?city_id=1
     *
     * Без city_id возвращает всех менеджеров, с city_id — только менеджеров этого города.
     */
    public function getManagers(Request $request): JsonResponse
    {
        $data = $request->validate([
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
        ]);

        $managers = Manager::query()
            ->with('city')
            ->when(
                isset($data['city_id']),
                fn ($query) => $query->where('city_id', $data['city_id'])
            )
            ->orderBy('name')
            ->get()
            ->map(fn (Manager $manager) => [
                'id' => $manager->id,
                'name' => $manager->name,
                'cityId' => $manager->city_id,
                'cityName' => $manager->city?->name,
            ]);

        return response()->json($managers, 200);
    }
}
