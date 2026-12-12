<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 20);
            $table->text('text');
            // Назначение: otp — код подтверждения номера.
            $table->string('purpose', 32)->nullable();
            $table->string('provider', 32);
            // sent — шлюз принял сообщение, failed — отправка не удалась.
            $table->string('status', 16);
            // Идентификаторы сообщения и кампании в Mobizon.
            $table->string('message_id', 64)->nullable();
            $table->string('campaign_id', 64)->nullable();
            // Код ответа Mobizon; null — до шлюза запрос не дошёл.
            $table->integer('provider_code')->nullable();
            $table->text('error')->nullable();
            $table->json('response')->nullable();
            $table->timestamps();

            $table->index(['phone', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_messages');
    }
};
