<?php

use App\Models\Category;
use App\Models\User;

it('redirects guest from home to login', function () {
    $this->get('/')->assertRedirect(route('login'));
});

it('redirects authenticated user from home to dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('dashboard'));
});

it('seeds default categories including system adjustment category when user is created', function () {
    $user = User::factory()->create();

    $categories = Category::withoutGlobalScopes()->where('user_id', $user->id)->get();

    expect($categories)->toHaveCount(13)
        ->and($categories->where('type', 'expense')->where('is_system', false))->toHaveCount(8)
        ->and($categories->where('type', 'income')->where('is_system', false))->toHaveCount(4)
        ->and($categories->where('is_system', true)->first()?->name)->toBe('Penyesuaian');
});
