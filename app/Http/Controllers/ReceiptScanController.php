<?php

namespace App\Http\Controllers;

use App\Services\ReceiptScanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class ReceiptScanController extends Controller
{
    public function __invoke(Request $request, ReceiptScanner $scanner): JsonResponse
    {
        $user = Auth::user();
        $key = 'receipt-scan:' . $user->id . ':' . now()->toDateString();

        if (RateLimiter::tooManyAttempts($key, 30)) {
            return response()->json([
                'message' => 'Batas maksimal 30 scan struk per hari telah tercapai.',
            ], 429);
        }

        $request->validate([
            'image' => ['required', 'image', 'max:10240'],
        ]);

        RateLimiter::hit($key, 86400);

        $result = $scanner->scan($request->file('image'), $user);

        if ($result === null) {
            return response()->json([
                'message' => 'Struk tidak terbaca, isi manual',
            ], 422);
        }

        return response()->json($result);
    }
}
