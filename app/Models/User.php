<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'password',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function getRememberTokenName(): string
    {
        return '';
    }

    public function updatedDevices(): HasMany
    {
        return $this->hasMany(Device::class, 'updated_by');
    }
}