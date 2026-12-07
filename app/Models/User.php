<?php

namespace App\Models;

use App\Services\DefaultCategorySeeder;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            DefaultCategorySeeder::seedForUser($user);
        });

        static::deleting(function (User $user) {
            $user->transactions()->withoutGlobalScopes()->where('user_id', $user->id)->delete();
            $user->budgets()->withoutGlobalScopes()->where('user_id', $user->id)->delete();
            $user->wallets()->withoutGlobalScopes()->where('user_id', $user->id)->delete();
            $user->categories()->withoutGlobalScopes()->where('user_id', $user->id)->delete();
        });
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }
}
