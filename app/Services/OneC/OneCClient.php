<?php

namespace App\Services\OneC;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Клиент HTTP-сервиса 1С AsuAutoV2.
 *
 * Каждый метод возвращает OneCResponse — статус и уже разобранное тело,
 * чтобы контроллер мог отдать наружу тот же код ответа, что вернула 1С.
 */
class OneCClient
{
    public function __construct(
        protected string $baseUrl,
        protected string $login,
        protected string $password,
        protected int $timeout = 20,
        protected bool $verify = true,
        protected int $historyCacheTtl = 0,
        protected int $levelsCacheTtl = 0,
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function checkUser(string $phone): OneCResponse
    {
        return $this->get('/api/checkUser', ['phone' => $this->normalizePhone($phone)]);
    }

    public function createUser(string $name, string $phone): OneCResponse
    {
        return $this->send(fn (PendingRequest $r) => $r->post(
            $this->baseUrl.'/api/createUser',
            ['name' => $name, 'phone' => $this->normalizePhone($phone)],
        ), 'POST /api/createUser');
    }

    /**
     * Ключ кэша уровней. Сбросить вручную: php artisan cache:forget onec:levels
     */
    public const LEVELS_CACHE_KEY = 'onec:levels';

    /**
     * Уровни программы лояльности. Успешный ответ 1С кэшируется на levelsCacheTtl секунд.
     *
     * @param  bool  $fresh  true — не брать из кэша, сходить в 1С и обновить кэш
     */
    public function getLevels(bool $fresh = false): OneCResponse
    {
        return $this->cached(
            self::LEVELS_CACHE_KEY,
            $this->levelsCacheTtl,
            $fresh,
            fn () => $this->get('/api/getLevels'),
        );
    }

    /**
     * История покупок клиента. Успешный ответ 1С кэшируется на historyCacheTtl секунд.
     *
     * @param  array{clientId?: string|null, phone?: string|null}  $params
     * @param  bool  $fresh  true — не брать из кэша, сходить в 1С и обновить кэш
     */
    public function getHistory(array $params, bool $fresh = false): OneCResponse
    {
        $query = array_filter([
            'clientId' => $params['clientId'] ?? null,
            'phone' => isset($params['phone']) ? $this->normalizePhone($params['phone']) : null,
        ], fn ($v) => $v !== null && $v !== '');

        return $this->cached(
            $this->historyCacheKey($query),
            $this->historyCacheTtl,
            $fresh,
            fn () => $this->get('/api/getHistory', $query),
        );
    }

    /**
     * Отдаёт ответ 1С из кэша или запрашивает его и кладёт в кэш на $ttl секунд.
     * Кэшируются только успешные ответы: ошибки и «не найдено» — нет.
     * $ttl <= 0 — кэш выключен.
     *
     * @param  callable(): OneCResponse  $fetch
     */
    protected function cached(string $key, int $ttl, bool $fresh, callable $fetch): OneCResponse
    {
        if ($ttl <= 0) {
            return $fetch();
        }

        if (! $fresh && is_array($cached = Cache::get($key))) {
            return new OneCResponse($cached['status'], $cached['data']);
        }

        $response = $fetch();

        if ($response->successful()) {
            Cache::put($key, ['status' => $response->status, 'data' => $response->data], $ttl);
        }

        return $response;
    }

    /**
     * Сбросить кэш истории по номеру телефона (например, при удалении аккаунта).
     */
    public function forgetHistory(string $phone): void
    {
        Cache::forget($this->historyCacheKey(['phone' => $this->normalizePhone($phone)]));
    }

    /**
     * В ключе хэш, а не сам телефон: номер не светится в таблице кэша.
     */
    protected function historyCacheKey(array $query): string
    {
        ksort($query);

        return 'onec:history:'.sha1(json_encode($query));
    }

    public function findClientByQr(string $code): OneCResponse
    {
        return $this->get('/api/findClientByQr', ['code' => $code]);
    }

    protected function get(string $path, array $query = []): OneCResponse
    {
        return $this->send(
            fn (PendingRequest $r) => $r->get($this->baseUrl.$path, $query),
            'GET '.$path,
        );
    }

    /**
     * @param  callable(PendingRequest): Response  $callback
     */
    protected function send(callable $callback, string $label): OneCResponse
    {
        try {
            $response = $callback($this->request());
        } catch (ConnectionException $e) {
            Log::error('1C: сервис недоступен', ['request' => $label, 'message' => $e->getMessage()]);

            return new OneCResponse(504, [
                'error' => 'Сервис 1С недоступен',
                'detail' => $e->getMessage(),
            ]);
        }

        if ($response->failed()) {
            Log::warning('1C: ошибочный ответ', [
                'request' => $label,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        return new OneCResponse($response->status(), $this->decode($response));
    }

    protected function request(): PendingRequest
    {
        return Http::withBasicAuth($this->login, $this->password)
            ->acceptJson()
            ->withOptions(['verify' => $this->verify])
            ->timeout($this->timeout);
    }

    /**
     * 1С не всегда отдаёт корректный Content-Type, поэтому разбираем тело вручную.
     */
    protected function decode(Response $response): array
    {
        $body = trim($response->body());

        if ($body === '') {
            return $response->successful() ? [] : ['error' => 'Пустой ответ от 1С'];
        }

        $decoded = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Некорректный ответ 1С', 'detail' => $body];
        }

        return is_array($decoded) ? $decoded : ['data' => $decoded];
    }

    /**
     * 1С сама чистит спецсимволы, но отправляем уже нормализованный номер.
     */
    protected function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }
}
