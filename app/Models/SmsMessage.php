<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SMS, отправленное через шлюз (Mobizon), — и удачная попытка, и нет.
 */
class SmsMessage extends Model
{
    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    /** Код подтверждения номера. */
    public const PURPOSE_OTP = 'otp';

    protected $fillable = [
        'phone',
        'text',
        'purpose',
        'provider',
        'status',
        'message_id',
        'campaign_id',
        'provider_code',
        'error',
        'response',
    ];

    protected function casts(): array
    {
        return [
            'provider_code' => 'integer',
            'response' => 'array',
        ];
    }
}
