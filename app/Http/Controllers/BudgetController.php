<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->input('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', (string) $month)) {
            $month = now()->format('Y-m');
        }

        $date = Carbon::createFromFormat('Y-m', $month);
        $start = $date->copy()->startOfMonth()->toDateString();
        $end = $date->copy()->endOfMonth()->toDateString();

        $categories = Category::userSelectable()
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        $budgets = Budget::where('month', $month)
            ->get()
            ->keyBy('category_id');

        $spentByCategory = Transaction::query()
            ->where('type', 'expense')
            ->whereBetween('date', [$start, $end])
            ->whereIn('category_id', $categories->pluck('id'))
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return view('budgets.index', compact(
            'month',
            'date',
            'categories',
            'budgets',
            'spentByCategory'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'amounts' => ['required', 'array'],
            'amounts.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $month = $validated['month'];
        $userId = Auth::id();

        $validCategoryIds = Category::query()
            ->where('type', 'expense')
            ->where('is_system', false)
            ->pluck('id')
            ->all();

        foreach ($validated['amounts'] as $categoryId => $amount) {
            $categoryId = (int) $categoryId;
            if (! in_array($categoryId, $validCategoryIds, true)) {
                continue;
            }

            if ($amount === null || (int) $amount === 0) {
                Budget::where('month', $month)
                    ->where('category_id', $categoryId)
                    ->delete();
            } else {
                Budget::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'category_id' => $categoryId,
                        'month' => $month,
                    ],
                    [
                        'amount' => (int) $amount,
                    ]
                );
            }
        }

        return redirect()
            ->route('budgets.index', ['month' => $month])
            ->with('success', 'Budget bulan ini berhasil disimpan.');
    }

    public function copyPrevious(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $month = $validated['month'];
        $prevMonth = Carbon::createFromFormat('Y-m', $month)->subMonth()->format('Y-m');
        $userId = Auth::id();

        $prevBudgets = Budget::where('month', $prevMonth)->get();

        if ($prevBudgets->isEmpty()) {
            return redirect()
                ->route('budgets.index', ['month' => $month])
                ->withErrors(['budget' => 'Tidak ada budget pada bulan sebelumnya.']);
        }

        foreach ($prevBudgets as $prev) {
            Budget::updateOrCreate(
                [
                    'user_id' => $userId,
                    'category_id' => $prev->category_id,
                    'month' => $month,
                ],
                [
                    'amount' => $prev->amount,
                ]
            );
        }

        return redirect()
            ->route('budgets.index', ['month' => $month])
            ->with('success', 'Budget berhasil disalin dari bulan lalu.');
    }
}
