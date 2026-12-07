<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;

it('creates expense and transfer transactions properly', function () {
    $user = User::factory()->create();
    $cash = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 500000, 'color' => '#0f766e',
    ]);
    $bank = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'BCA', 'type' => 'bank', 'opening_balance' => 1000000, 'color' => '#1d4ed8',
    ]);
    $expenseCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'expense')->where('is_system', false)->firstOrFail();

    $this->actingAs($user)
        ->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => 50000,
            'date' => '2026-12-07',
            'wallet_id' => $cash->id,
            'category_id' => $expenseCat->id,
            'note' => 'Makan siang',
        ])
        ->assertRedirect(route('transactions.index'));

    $this->actingAs($user)
        ->post(route('transactions.store'), [
            'type' => 'transfer',
            'amount' => 200000,
            'date' => '2026-12-07',
            'wallet_id' => $bank->id,
            'to_wallet_id' => $cash->id,
            'category_id' => $expenseCat->id, // should be nulled for transfer
        ])
        ->assertRedirect(route('transactions.index'));

    $transfer = Transaction::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'transfer')->firstOrFail();

    expect($transfer->category_id)->toBeNull()
        ->and($transfer->to_wallet_id)->toBe($cash->id)
        ->and($cash->calculateBalance())->toBe(650000)
        ->and($bank->calculateBalance())->toBe(800000);
});

it('rejects transfer to same wallet and blocks cross-user access with 404', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $walletA = Wallet::withoutGlobalScopes()->create([
        'user_id' => $userA->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 100000, 'color' => '#0f766e',
    ]);
    $catA = Category::withoutGlobalScopes()->where('user_id', $userA->id)->where('type', 'expense')->where('is_system', false)->firstOrFail();

    $this->actingAs($userA)
        ->post(route('transactions.store'), [
            'type' => 'transfer',
            'amount' => 10000,
            'date' => '2026-12-07',
            'wallet_id' => $walletA->id,
            'to_wallet_id' => $walletA->id,
        ])
        ->assertSessionHasErrors('to_wallet_id');

    $txA = Transaction::withoutGlobalScopes()->create([
        'user_id' => $userA->id, 'type' => 'expense', 'amount' => 10000, 'date' => '2026-12-07',
        'wallet_id' => $walletA->id, 'category_id' => $catA->id,
    ]);

    $this->actingAs($userB)
        ->get(route('transactions.edit', $txA))
        ->assertNotFound();
});
