<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BestSeller;
use Illuminate\Http\JsonResponse;

/**
 * Хиты продаж для мобильного приложения ASU Auto.
 *
 * Данные заполняются в админке MoonShine (раздел «Хиты продаж»).
 */
class BestSellerController extends Controller
{
    /**
     * GET /api/getBestSellers
     *
     * Возвращает активные хиты продаж в порядке поля «Порядок».
     */
    public function getBestSellers(): JsonResponse
    {
        $items = BestSeller::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (BestSeller $item) => [
                'id' => $item->id,
                'name' => $item->name,
                'image' => $item->image ? asset('storage/' . $item->image) : null,
            ]);

        return response()->json($items, 200);
    }
}
