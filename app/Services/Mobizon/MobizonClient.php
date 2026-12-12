<?php

namespace App\Services\Mobizon;

use App\Models\SmsMessage;
use Illuminate\Support\Facades\Log;
use Mobizon\MobizonApi;
use Throwable;

/**
 * Отправка SMS через Mobizon (библиотека mobizon/mobizon-php).
 *
 * Каждая попытка отправки — и удачная, и нет — сохраняется в sms_messages.
 *
 * @see https://help.mobizon.com/help/api-docs/message#SendSmsMessage
 */
class MobizonClient
{
    public const PROVIDER = 'mobizon';

    public function __construct(
        protected string $apiKey,
        protected string $apiServer,
        protected string $alphaname = '',
        protected int $timeout = 20,
        protected bool $verify = true,
    ) {}

    /**
     * Ключ и сервер API заданы: без них отправлять некуда.
     */
    public function configured(): bool
    {
        return $this->apiKey !== '' && $this->apiServer !== '';
    }

    /**
     * Отправка одного SMS и запись о нём в sms_messages.
     *
     * POST /service/message/sendSmsMessage
     * Успешный ответ: {"code":0,"data":{"campaignId":"…","messageId":"…","status":1},"message":""}
     *
     * @param  string|null  $purpose  назначение сообщения, например SmsMessage::PURPOSE_OTP
     */
    public function sendSms(string $phone, string $text, ?string $purpose = null): MobizonResponse
    {
        $recipient = preg_replace('/\D+/', '', $phone) ?? '';
        $response = $this->deliver($recipient, $text);

        SmsMessage::create([
            'phone' => $recipient,
            'text' => $text,
            'purpose' => $purpose,
            'provider' => self::PROVIDER,
            'status' => $response->successful() ? SmsMessage::STATUS_SENT : SmsMessage::STATUS_FAILED,
            'message_id' => $response->messageId(),
            'campaign_id' => $response->campaignId(),
            'provider_code' => $response->code,
            'error' => $response->successful() ? null : $response->error(),
            'response' => $response->data ?: null,
        ]);

        return $response;
    }

    protected function deliver(string $recipient, string $text): MobizonResponse
    {
        if (strlen($recipient) < 10 || strlen($recipient) > 15) {
            return MobizonResponse::failed(422, 'Некорректный номер телефона');
        }

        if (! $this->configured()) {
            Log::warning('Mobizon: не заданы MOBIZON_API_KEY или MOBIZON_API_SERVER, SMS не отправлено', [
                'phone' => $recipient,
            ]);

            return MobizonResponse::failed(503, 'Отправка SMS не настроена');
        }

        try {
            $api = $this->api();
        } catch (Throwable $e) {
            Log::error('Mobizon: неверные настройки клиента', ['message' => $e->getMessage()]);

            return MobizonResponse::failed(503, 'Отправка SMS настроена неверно', $e->getMessage());
        }

        // Без альфаимени Mobizon подставляет свою общую подпись.
        $params = array_filter([
            'recipient' => $recipient,
            'text' => $text,
            'from' => $this->alphaname,
        ], fn ($value) => $value !== '');

        try {
            $api->call('message', 'sendSMSMessage', $params);
        } catch (Throwable $e) {
            Log::error('Mobizon: сервис недоступен', ['phone' => $recipient, 'message' => $e->getMessage()]);

            return MobizonResponse::failed(504, 'Сервис SMS недоступен', $e->getMessage());
        }

        $response = MobizonResponse::fromApi((int) $api->getCode(), (string) $api->getMessage(), $api->getData());

        if (! $response->successful()) {
            Log::warning('Mobizon: SMS не отправлено', [
                'phone' => $recipient,
                'code' => $response->code,
                'message' => $response->message,
                'data' => $response->data,
            ]);
        }

        return $response;
    }

    protected function api(): MobizonApi
    {
        $api = new class($this->apiKey, $this->apiServer, ['timeout' => $this->timeout, 'skipVerifySSL' => ! $this->verify]) extends MobizonApi
        {
            // Библиотека ограничивает timeout только соединение, а на весь запрос
            // ставит 600 секунд: зависший шлюз держал бы запрос клиента 10 минут.
            public function limitRequestTime(int $seconds): void
            {
                curl_setopt($this->curl, CURLOPT_TIMEOUT, $seconds);
            }
        };

        $api->limitRequestTime($this->timeout);

        return $api;
    }
}
