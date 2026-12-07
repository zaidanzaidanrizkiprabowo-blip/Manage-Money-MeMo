<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;

it('saves monthly budgets and copies from previous month', function () {
    $user = User::factory()->create();
    $cat = Category::withoutGlobalScopes()
        ->where('user_id', $user->id)
        ->where('type', 'expense')
        ->where('is_system', false)
        ->firstOrFail();

    $this->actingAs($user)
        ->post(route('budgets.store'), [
            'month' => '2026-11',
            'amounts' => [$cat->id => 1000000],
        ])
        ->assertRedirect(route('budgets.index', ['month' => '2026-11']));

    $this->actingAs($user)
        ->post(route('budgets.copy-previous'), [
            'month' => '2026-12',
        ])
        ->assertRedirect(route('budgets.index', ['month' => '2026-12']));

    $decBudget = Budget::withoutGlobalScopes()
        ->where('user_id', $user->id)
        ->where('category_id', $cat->id)
        ->where('month', '2026-12')
        ->first();

    expect($decBudget)->not->toBeNull()
        ->and($decBudget->amount)->toBe(1000000);
});

it('allows unverified user to view budgets but blocks saving', function () {
    $unverified = User::factory()->unverified()->create();

    $this->actingAs($unverified)
        ->get(route('budgets.index'))
        ->assertOk();

    $this->actingAs($unverified)
        ->post(route('budgets.store'), ['month' => '2026-12', 'amounts' => []])
        ->assertRedirect(route('verification.notice'));
});
