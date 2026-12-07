<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use BelongsToUser, HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'opening_balance',
        'color',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'integer',
            'archived_at' => 'datetime',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeWithBalanceSums(Builder $query): Builder
    {
        return $query
            ->withSum(['transactions as income_sum' => fn (Builder $q) => $q->where('type', 'income')], 'amount')
            ->withSum(['transactions as expense_sum' => fn (Builder $q) => $q->where('type', 'expense')], 'amount')
            ->withSum(['transactions as transfer_out_sum' => fn (Builder $q) => $q->where('type', 'transfer')], 'amount')
            ->withSum(['incomingTransfers as transfer_in_sum' => fn (Builder $q) => $q->where('type', 'transfer')], 'amount');
    }

    public function getComputedBalanceAttribute(): int
    {
        if (array_key_exists('income_sum', $this->attributes)) {
            return (int) $this->opening_balance
                + (int) ($this->attributes['income_sum'] ?? 0)
                - (int) ($this->attributes['expense_sum'] ?? 0)
                - (int) ($this->attributes['transfer_out_sum'] ?? 0)
                + (int) ($this->attributes['transfer_in_sum'] ?? 0);
        }

        return $this->calculateBalance();
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'wallet_id');
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transaction::class, 'to_wallet_id');
    }

    /**
     * Hitung saldo dompet: opening + income - expense - transfer_out + transfer_in
     */
    public function calculateBalance(): int
    {
        $income = (int) $this->transactions()->where('type', 'income')->sum('amount');
        $expense = (int) $this->transactions()->where('type', 'expense')->sum('amount');
        $transferOut = (int) $this->transactions()->where('type', 'transfer')->sum('amount');
        $transferIn = (int) $this->incomingTransfers()->where('type', 'transfer')->sum('amount');

        return (int) $this->opening_balance + $income - $expense - $transferOut + $transferIn;
    }

    public function hasTransactions(): bool
    {
        return $this->transactions()->exists() || $this->incomingTransfers()->exists();
    }
}
