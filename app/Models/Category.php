<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use BelongsToUser, HasFactory;

    public const ICONS = [
        'utensils' => 'Makan',
        'car' => 'Transportasi',
        'shopping-bag' => 'Belanja',
        'receipt' => 'Tagihan',
        'film' => 'Hiburan',
        'heart-pulse' => 'Kesehatan',
        'graduation-cap' => 'Pendidikan',
        'banknote' => 'Uang',
        'gift' => 'Hadiah',
        'store' => 'Usaha',
        'home' => 'Rumah',
        'ellipsis' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'icon',
        'is_system',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeUserSelectable(Builder $query): Builder
    {
        return $query->where('is_system', false)->whereNull('archived_at');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function isInUse(): bool
    {
        return $this->transactions()->exists() || $this->budgets()->exists();
    }
}
