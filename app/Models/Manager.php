<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Справочник менеджеров: кто помог клиенту зарегистрироваться в приложении.
 */
class Manager extends Model
{
    protected $fillable = [
        'name',
        'city_id',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function onecUsers(): HasMany
    {
        return $this->hasMany(OnecUser::class);
    }
}
