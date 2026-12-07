<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;

it('allows user to create, update, and archive category', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('categories.store'), [
            'name' => 'Kopi',
            'type' => 'expense',
            'icon' => 'utensils',
        ])
        ->assertRedirect(route('categories.index'));

    $cat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('name', 'Kopi')->firstOrFail();

    $this->actingAs($user)
        ->post(route('categories.archive', $cat))
        ->assertRedirect(route('categories.index'));

    expect($cat->fresh()->archived_at)->not->toBeNull();
});

it('prevents editing or deleting system category', function () {
    $user = User::factory()->create();
    $systemCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('is_system', true)->firstOrFail();

    $this->actingAs($user)
        ->get(route('categories.edit', $systemCat))
        ->assertNotFound();

    $this->actingAs($user)
        ->delete(route('categories.destroy', $systemCat))
        ->assertNotFound();
});

it('prevents deleting category already used by a transaction', function () {
    $user = User::factory()->create();
    $wallet = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 0, 'color' => '#0f766e',
    ]);
    $cat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'expense')->where('is_system', false)->firstOrFail();

    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'expense', 'amount' => 15000, 'date' => '2026-12-01',
        'wallet_id' => $wallet->id, 'category_id' => $cat->id,
    ]);

    $this->actingAs($user)
        ->delete(route('categories.destroy', $cat))
        ->assertSessionHasErrors('category');
});
