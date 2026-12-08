{{-- Шаги установки на Android: всё через Google Play. --}}
<a href="{{ config('mobile_app.android_url') }}" target="_blank" rel="noopener noreferrer"
   class="inline-flex items-center gap-2 py-3 px-6 bg-green-600 text-white font-semibold rounded-md hover:bg-green-700 transition-colors duration-200 mb-5">
    <i class="fab fa-google-play"></i>
    Открыть в Google Play
</a>

<ol class="space-y-3 text-gray-700 text-sm list-decimal list-inside">
    <li>Нажмите «Открыть в Google Play» — откроется страница ASU Auto.</li>
    <li>Нажмите «Установить» и дождитесь окончания загрузки.</li>
    <li>Откройте приложение.</li>
    <li>Войдите по номеру телефона — код придёт в WhatsApp.</li>
</ol>

<p class="text-xs text-gray-500 mt-4">
    Требуется Android {{ config('mobile_app.android_min') }} или новее. Ничего скачивать вручную не нужно —
    установка идёт обычным путём через Google Play.
</p>
