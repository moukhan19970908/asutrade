<?php

namespace App\Services\Mobizon;

/**
 * Результат отправки через Mobizon.
 *
 * status — код состояния для нашего API, code — код ответа Mobizon
 * (null, если до Mobizon запрос не дошёл).
 *
 * @see https://help.mobizon.com/help/api-docs/other#ApiCode
 */
class MobizonResponse
{
    public function __construct(
        public readonly int $status,
        public readonly ?int $code,
        public readonly string $message,
        public readonly array $data = [],
    ) {}

    /**
     * Ответ Mobizon: 0 — выполнено, 100 — принято и будет выполнено в фоне,
     * 1 — ошибка проверки параметров (номер, текст, подпись), остальное — сбой шлюза.
     */
    public static function fromApi(int $code, string $message, mixed $data): self
    {
        $data = json_decode(json_encode($data ?? []), true);

        $status = match (true) {
            in_array($code, [0, 100], true) => 200,
            $code === 1 => 422,
            default => 502,
        };

        return new self($status, $code, $message, is_array($data) ? $data : ['data' => $data]);
    }

    /**
     * Отправка не состоялась до обращения к Mobizon или он не ответил.
     */
    public static function failed(int $status, string $message, ?string $detail = null): self
    {
        return new self($status, null, $message, $detail !== null ? ['detail' => $detail] : []);
    }

    public function successful(): bool
    {
        return $this->status === 200;
    }

    public function messageId(): ?string
    {
        return $this->id('messageId');
    }

    public function campaignId(): ?string
    {
        return $this->id('campaignId');
    }

    /**
     * Текст ошибки вместе с подробностями: по полям при ошибке проверки
     * или сообщением исключения при недоступности сервиса.
     */
    public function error(): string
    {
        $details = array_filter($this->data, fn ($value) => is_scalar($value) && $value !== '');

        if ($details === []) {
            return $this->message;
        }

        $details = implode('; ', array_map(
            fn ($key, $value) => is_int($key) ? (string) $value : $key.': '.$value,
            array_keys($details),
            $details,
        ));

        return trim($this->message.' ('.$details.')');
    }

    protected function id(string $key): ?string
    {
        $id = $this->data[$key] ?? null;

        return is_scalar($id) && (string) $id !== '' ? (string) $id : null;
    }
}
