<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class ReceiptScanner
{
    /**
     * Resize gambar maks lebar 1200px di memori lalu kirim ke API LLM vision.
     *
     * @return array{merchant: string, date: string, total: int, category: string, category_id: int|null, type: string}|null
     */
    public function scan(UploadedFile $file, User $user): ?array
    {
        $apiKey = config('services.receipt_llm.api_key');
        if (empty($apiKey)) {
            return null;
        }

        $jpegBinary = $this->resizeToMaxWidth($file, 1200);
        if ($jpegBinary === null) {
            return null;
        }

        $categories = Category::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->where('is_system', false)
            ->whereNull('archived_at')
            ->get(['id', 'name', 'type']);

        $expenseNames = $categories->where('type', 'expense')->pluck('name')->implode(', ');
        $incomeNames = $categories->where('type', 'income')->pluck('name')->implode(', ');

        $prompt = implode("\n", [
            'Baca struk/nota ini dan kembalikan HANYA JSON valid tanpa teks tambahan atau markdown.',
            'Format JSON:',
            '{"merchant":"string","date":"YYYY-MM-DD","total":int,"category":"string","type":"expense|income"}',
            'Pilih category dari daftar berikut:',
            "- expense: {$expenseNames}",
            "- income: {$incomeNames}",
            'total harus bilangan bulat rupiah positif tanpa titik/koma. Jika tanggal tidak terbaca, gunakan ' . now()->toDateString() . '.',
        ]);

        $response = Http::withToken($apiKey)
            ->timeout(25)
            ->post(config('services.receipt_llm.endpoint'), [
                'model' => config('services.receipt_llm.model'),
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => 'data:image/jpeg;base64,' . base64_encode($jpegBinary),
                                ],
                            ],
                        ],
                    ],
                ],
                'max_tokens' => 300,
                'temperature' => 0,
            ]);

        if (! $response->successful()) {
            return null;
        }

        $content = data_get($response->json(), 'choices.0.message.content');
        if (! is_string($content)) {
            return null;
        }

        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($content));
        $parsed = json_decode((string) $cleaned, true);

        if (! is_array($parsed)) {
            return null;
        }

        $type = $parsed['type'] ?? null;
        $total = isset($parsed['total']) ? (int) $parsed['total'] : 0;
        $date = (string) ($parsed['date'] ?? '');

        if (! in_array($type, ['expense', 'income'], true) || $total <= 0) {
            return null;
        }

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = now()->toDateString();
        }

        $categoryName = trim((string) ($parsed['category'] ?? ''));
        $matchedCategory = $categories
            ->where('type', $type)
            ->first(fn (Category $c) => strcasecmp($c->name, $categoryName) === 0);

        return [
            'merchant' => mb_substr(trim((string) ($parsed['merchant'] ?? '')), 0, 255),
            'date' => $date,
            'total' => $total,
            'category' => $matchedCategory?->name ?? $categoryName,
            'category_id' => $matchedCategory?->id,
            'type' => $type,
        ];
    }

    private function resizeToMaxWidth(UploadedFile $file, int $maxWidth): ?string
    {
        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return null;
        }

        $origWidth = imagesx($src);
        $origHeight = imagesy($src);

        if ($origWidth > $maxWidth && $origWidth > 0) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($origHeight * $maxWidth) / $origWidth);
            $dst = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($src);
            $src = $dst;
        }

        ob_start();
        imagejpeg($src, null, 85);
        $binary = ob_get_clean();
        imagedestroy($src);

        return is_string($binary) && $binary !== '' ? $binary : null;
    }
}
