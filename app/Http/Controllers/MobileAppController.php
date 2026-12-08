<?php

namespace App\Http\Controllers;

use App\Support\Device;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Страница мобильного приложения ASU Auto.
 *
 * С телефона сразу перенаправляем в магазин: Android — Google Play,
 * iOS — App Store. На компьютере — обе инструкции и QR-код.
 */
class MobileAppController extends Controller
{
    /**
     * GET /prilozhenie
     */
    public function index(Request $request): View|RedirectResponse
    {
        $platform = Device::platform();

        // С телефона отправляем сразу в магазин приложений: iPhone — в App Store,
        // Android — в Google Play. Промежуточная страница там не нужна,
        // приложение ставится в один шаг.
        // ?noredirect=1 оставляет страницу — для проверки и для тех,
        // кто пришёл почитать инструкцию с чужого телефона.
        $storeUrl = match ($platform) {
            'ios' => config('mobile_app.ios_url'),
            'android' => config('mobile_app.android_url'),
            default => null,
        };

        if ($storeUrl && ! $request->boolean('noredirect')) {
            return redirect()->away($storeUrl);
        }

        return view('mobile-app.index', [
            'platform' => $platform,
        ]);
    }

    /**
     * GET /download/asuauto.apk
     *
     * Раньше здесь отдавался APK. Теперь приложение в Google Play —
     * старые ссылки и QR-коды ведут туда.
     */
    public function download(): RedirectResponse
    {
        return redirect()->away(config('mobile_app.android_url'), 301);
    }
}
