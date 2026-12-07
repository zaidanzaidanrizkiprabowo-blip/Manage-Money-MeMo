<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

it('scans receipt image via LLM vision and matches user category', function () {
    config([
        'services.receipt_llm.api_key' => 'test-key',
        'services.receipt_llm.endpoint' => 'https://api.example.test/v1/chat/completions',
    ]);

    $user = User::factory()->create();
    $makanCat = Category::withoutGlobalScopes()
        ->where('user_id', $user->id)
        ->where('name', 'Makan')
        ->where('type', 'expense')
        ->firstOrFail();

    Http::fake([
        'https://api.example.test/*' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'merchant' => 'Warung Padang',
                            'date' => '2026-12-07',
                            'total' => 35000,
                            'category' => 'Makan',
                            'type' => 'expense',
                        ]),
                    ],
                ],
            ],
        ], 200),
    ]);

    $image = UploadedFile::fake()->image('struk.jpg', 1600, 1200);

    $this->actingAs($user)
        ->postJson(route('receipts.scan'), ['image' => $image])
        ->assertOk()
        ->assertJson([
            'merchant' => 'Warung Padang',
            'date' => '2026-12-07',
            'total' => 35000,
            'category' => 'Makan',
            'category_id' => $makanCat->id,
            'type' => 'expense',
        ]);
});

it('returns 422 message when LLM output is invalid JSON', function () {
    config([
        'services.receipt_llm.api_key' => 'test-key',
        'services.receipt_llm.endpoint' => 'https://api.example.test/v1/chat/completions',
    ]);

    $user = User::factory()->create();

    Http::fake([
        'https://api.example.test/*' => Http::response([
            'choices' => [
                ['message' => ['content' => 'maaf tidak terbaca']],
            ],
        ], 200),
    ]);

    $image = UploadedFile::fake()->image('blur.jpg', 400, 400);

    $this->actingAs($user)
        ->postJson(route('receipts.scan'), ['image' => $image])
        ->assertStatus(422)
        ->assertJson(['message' => 'Struk tidak terbaca, isi manual']);
});

it('enforces 30 scans per user per day limit', function () {
    config([
        'services.receipt_llm.api_key' => 'test-key',
        'services.receipt_llm.endpoint' => 'https://api.example.test/v1/chat/completions',
    ]);

    $user = User::factory()->create();

    Http::fake([
        'https://api.example.test/*' => Http::response([
            'choices' => [
                ['message' => ['content' => '{"merchant":"Toko","date":"2026-12-07","total":10000,"category":"Makan","type":"expense"}']],
            ],
        ], 200),
    ]);

    $image = UploadedFile::fake()->image('struk.jpg', 300, 300);

    for ($i = 0; $i < 30; $i++) {
        $this->actingAs($user)
            ->postJson(route('receipts.scan'), ['image' => $image])
            ->assertOk();
    }

    $this->actingAs($user)
        ->postJson(route('receipts.scan'), ['image' => $image])
        ->assertStatus(429);
});
