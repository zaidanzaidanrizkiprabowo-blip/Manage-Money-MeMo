<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(): View
    {
        $wallets = Wallet::query()
            ->withBalanceSums()
            ->withCount(['transactions', 'incomingTransfers'])
            ->orderByRaw('archived_at IS NOT NULL')
            ->orderBy('name')
            ->get();

        return view('wallets.index', compact('wallets'));
    }

    public function create(): View
    {
        return view('wallets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:cash,bank,ewallet'],
            'opening_balance' => ['required', 'integer'],
            'color' => ['required', 'string', 'max:20', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        Wallet::create($validated);

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil ditambahkan.');
    }

    public function edit(Wallet $wallet): View
    {
        Gate::authorize('update', $wallet);

        return view('wallets.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet): RedirectResponse
    {
        Gate::authorize('update', $wallet);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:cash,bank,ewallet'],
            'opening_balance' => ['required', 'integer'],
            'color' => ['required', 'string', 'max:20', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $wallet->update($validated);

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil diperbarui.');
    }

    public function destroy(Wallet $wallet): RedirectResponse
    {
        Gate::authorize('delete', $wallet);

        if ($wallet->hasTransactions()) {
            return back()->withErrors(['wallet' => 'Dompet yang sudah memiliki transaksi hanya bisa diarsipkan.']);
        }

        $wallet->delete();

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil dihapus.');
    }

    public function archive(Wallet $wallet): RedirectResponse
    {
        Gate::authorize('update', $wallet);

        $wallet->update([
            'archived_at' => $wallet->archived_at ? null : now(),
        ]);

        $message = $wallet->archived_at ? 'Dompet diarsipkan.' : 'Dompet diaktifkan kembali.';

        return redirect()->route('wallets.index')->with('success', $message);
    }

    public function adjust(Request $request, Wallet $wallet): RedirectResponse
    {
        Gate::authorize('update', $wallet);

        $validated = $request->validate([
            'actual_balance' => ['required', 'integer'],
        ]);

        $currentBalance = $wallet->calculateBalance();
        $diff = (int) $validated['actual_balance'] - $currentBalance;

        if ($diff === 0) {
            return redirect()->route('wallets.index')->with('success', 'Saldo dompet sudah sesuai.');
        }

        $systemCategory = Category::where('is_system', true)->firstOrFail();

        Transaction::create([
            'type' => $diff > 0 ? 'income' : 'expense',
            'amount' => abs($diff),
            'date' => now()->toDateString(),
            'wallet_id' => $wallet->id,
            'category_id' => $systemCategory->id,
            'note' => 'Penyesuaian saldo',
        ]);

        return redirect()->route('wallets.index')->with('success', 'Saldo dompet berhasil disesuaikan.');
    }
}
