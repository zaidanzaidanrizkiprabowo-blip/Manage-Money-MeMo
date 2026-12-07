<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

it('shows generic login error and locks after 5 failed attempts', function () {
    $user = User::factory()->create(['email' => 'rate@example.com']);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => 'rate@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // 6th attempt must be throttled
    $response = $this->post('/login', [
        'email' => 'rate@example.com',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('Terlalu banyak percobaan login');
});

it('cascades account deletion across wallets, categories, transactions, and budgets', function () {
    $user = User::factory()->create();
    $wallet = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 100000, 'color' => '#0f766e',
    ]);
    $cat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'expense')->where('is_system', false)->firstOrFail();

    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'expense', 'amount' => 25000, 'date' => '2026-12-07',
        'wallet_id' => $wallet->id, 'category_id' => $cat->id,
    ]);
    Budget::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'category_id' => $cat->id, 'month' => '2026-12', 'amount' => 500000,
    ]);

    $this->actingAs($user)
        ->delete('/profile', ['password' => 'password'])
        ->assertRedirect('/');

    expect(User::find($user->id))->toBeNull()
        ->and(Wallet::withoutGlobalScopes()->where('user_id', $user->id)->count())->toBe(0)
        ->and(Category::withoutGlobalScopes()->where('user_id', $user->id)->count())->toBe(0)
        ->and(Transaction::withoutGlobalScopes()->where('user_id', $user->id)->count())->toBe(0)
        ->and(Budget::withoutGlobalScopes()->where('user_id', $user->id)->count())->toBe(0);
});

it('clears database sessions on password reset', function () {
    config(['session.driver' => 'database']);

    $user = User::factory()->create();
    DB::table('sessions')->insert([
        'id' => 'other-session-id',
        'user_id' => $user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'PestTest',
        'payload' => base64_encode('test'),
        'last_activity' => time(),
    ]);

    $token = Password::createToken($user);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertRedirect(route('login'));

    expect(DB::table('sessions')->where('user_id', $user->id)->count())->toBe(0);
});

it('serves valid PWA manifest and service worker files', function () {
    expect(file_exists(public_path('manifest.webmanifest')))->toBeTrue()
        ->and(file_exists(public_path('sw.js')))->toBeTrue()
        ->and(file_exists(public_path('icons/icon-192.png')))->toBeTrue()
        ->and(file_exists(public_path('icons/icon-512.png')))->toBeTrue();

    $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
    expect($manifest['short_name'] ?? null)->toBe('DompetKu')
        ->and($manifest['display'] ?? null)->toBe('standalone');
});
