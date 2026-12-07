<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->input('month', now()->format('Y-m'));
        $walletId = $request->input('wallet_id');
        $categoryId = $request->input('category_id');
        $type = $request->input('type');
        $search = trim((string) $request->input('q', ''));

        $query = Transaction::query()
            ->with(['wallet', 'toWallet', 'category'])
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
            $end = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();
            $query->whereBetween('date', [$start, $end]);
        }

        if ($walletId) {
            $query->where(function ($q) use ($walletId) {
                $q->where('wallet_id', $walletId)
                    ->orWhere('to_wallet_id', $walletId);
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if (in_array($type, ['income', 'expense', 'transfer'], true)) {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $query->where('note', 'like', '%' . $search . '%');
        }

        $transactions = $query->paginate(30)->withQueryString();
        $grouped = $transactions->getCollection()->groupBy(fn (Transaction $t) => $t->date->format('Y-m-d'));

        $wallets = Wallet::orderBy('name')->get();
        $categories = Category::where('is_system', false)->orderBy('name')->get();

        return view('transactions.index', compact(
            'transactions',
            'grouped',
            'wallets',
            'categories',
            'month',
            'walletId',
            'categoryId',
            'type',
            'search'
        ));
    }

    public function create(Request $request): View
    {
        $wallets = Wallet::active()->orderBy('name')->get();
        $categories = Category::userSelectable()->orderBy('name')->get();
        $defaultType = in_array($request->input('type'), ['income', 'expense', 'transfer'], true)
            ? $request->input('type')
            : 'expense';

        return view('transactions.create', compact('wallets', 'categories', 'defaultType'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTransaction($request);

        Transaction::create($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        $wallets = Wallet::query()
            ->where(fn ($q) => $q->whereNull('archived_at')
                ->orWhere('id', $transaction->wallet_id)
                ->orWhere('id', $transaction->to_wallet_id))
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->where('is_system', false)
            ->where(fn ($q) => $q->whereNull('archived_at')->orWhere('id', $transaction->category_id))
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $validated = $this->validateTransaction($request);

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTransaction(Request $request): array
    {
        $type = $request->input('type');
        $userId = Auth::id();

        $rules = [
            'type' => ['required', 'in:income,expense,transfer'],
            'amount' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'wallet_id' => [
                'required',
                Rule::exists('wallets', 'id')->where('user_id', $userId),
            ],
            'note' => ['nullable', 'string', 'max:255'],
        ];

        if ($type === 'transfer') {
            $rules['to_wallet_id'] = [
                'required',
                'different:wallet_id',
                Rule::exists('wallets', 'id')->where('user_id', $userId),
            ];
            $rules['category_id'] = ['nullable'];
        } else {
            $rules['to_wallet_id'] = ['nullable'];
            $rules['category_id'] = [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $userId)
                    ->where('type', $type)
                    ->where('is_system', 0),
            ];
        }

        $validated = $request->validate($rules);

        if ($type === 'transfer') {
            $validated['category_id'] = null;
        } else {
            $validated['to_wallet_id'] = null;
        }

        return $validated;
    }
}
