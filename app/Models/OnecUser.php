<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Клиент 1С, созданный через POST /api/createUser.
 */
class OnecUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'firebase_token',
        'city_id',
        'manager_id',
    ];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'user_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Менеджер, который помог клиенту зарегистрироваться.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Manager::class);
    }
}
