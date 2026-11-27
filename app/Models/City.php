<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Справочник городов для регистрации клиента в мобильном приложении.
 */
class City extends Model
{
    protected $fillable = [
        'name',
    ];

    public function managers(): HasMany
    {
        return $this->hasMany(Manager::class);
    }

    public function onecUsers(): HasMany
    {
        return $this->hasMany(OnecUser::class);
    }
}
