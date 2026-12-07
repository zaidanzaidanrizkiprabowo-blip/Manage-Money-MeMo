<?php

namespace App\Livewire;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Dashboard extends Component
{
    #[Url]
    public string $month = '';

    public function mount(): void
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            $this->month = now()->format('Y-m');
        }
    }

    public function previousMonth(): void
    {
        $this->month = $this->selectedDate()->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->month = $this->selectedDate()->addMonth()->format('Y-m');
    }

    private function selectedDate(): Carbon
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            return now()->startOfMonth();
        }

        return Carbon::createFromFormat('Y-m', $this->month)->startOfMonth();
    }

    public function render(): View
    {
        $currentDate = $this->selectedDate();
        $monthKey = $currentDate->format('Y-m');
        $monthStart = $currentDate->copy()->startOfMonth()->toDateString();
        $monthEnd = $currentDate->copy()->endOfMonth()->toDateString();
        $sixMonthsStart = $currentDate->copy()->subMonths(5)->startOfMonth()->toDateString();

        // Query 1: Total saldo semua dompet (semua waktu) + cek apakah user sudah punya dompet
        $wallets = Wallet::query()->withBalanceSums()->get(['id', 'opening_balance']);
        $hasWallets = $wallets->isNotEmpty();
        $totalBalance = (int) $wallets->sum(fn (Wallet $w) => $w->computed_balance);

        // Query 2: Pemasukan & pengeluaran 6 bulan terakhir (tanpa transfer & penyesuaian)
        $monthExpr = match (DB::getDriverName()) {
            'pgsql' => "TO_CHAR(transactions.date, 'YYYY-MM')",
            'mysql', 'mariadb' => "DATE_FORMAT(transactions.date, '%Y-%m')",
            default => 'SUBSTR(transactions.date, 1, 7)',
        };

        $sixMonthRows = Transaction::query()
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->whereIn('transactions.type', ['income', 'expense'])
            ->whereBetween('transactions.date', [$sixMonthsStart, $monthEnd])
            ->where(fn ($q) => $q->whereNull('categories.is_system')->orWhere('categories.is_system', false))
            ->selectRaw("{$monthExpr} as ym, transactions.type, SUM(transactions.amount) as total")
            ->groupBy('ym', 'transactions.type')
            ->get();

        $barLabels = [];
        $barIncome = [];
        $barExpense = [];
        $shortMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 5; $i >= 0; $i--) {
            $d = $currentDate->copy()->subMonths($i);
            $ym = $d->format('Y-m');
            $barLabels[] = $shortMonths[$d->month];
            $barIncome[] = (int) ($sixMonthRows->first(fn ($r) => $r->ym === $ym && $r->type === 'income')->total ?? 0);
            $barExpense[] = (int) ($sixMonthRows->first(fn ($r) => $r->ym === $ym && $r->type === 'expense')->total ?? 0);
        }

        $monthlyIncome = end($barIncome) ?: 0;
        $monthlyExpense = end($barExpense) ?: 0;
        $monthlyDiff = $monthlyIncome - $monthlyExpense;

        // Query 3: Pengeluaran bulan ini per kategori (tanpa transfer & penyesuaian)
        $expenseByCategory = Transaction::query()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.type', 'expense')
            ->where('categories.is_system', false)
            ->whereBetween('transactions.date', [$monthStart, $monthEnd])
            ->selectRaw('categories.id as category_id, categories.name as category_name, SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Donut: maks 6 + Lainnya
        $donutLabels = [];
        $donutValues = [];
        $topSix = $expenseByCategory->take(6);
        foreach ($topSix as $row) {
            $donutLabels[] = $row->category_name;
            $donutValues[] = (int) $row->total;
        }
        $othersSum = (int) $expenseByCategory->slice(6)->sum('total');
        if ($othersSum > 0) {
            $donutLabels[] = 'Lainnya';
            $donutValues[] = $othersSum;
        }

        // Query 4: Budget per kategori bulan ini, urut % tertinggi
        $spentMap = $expenseByCategory->pluck('total', 'category_id');
        $budgetItems = Budget::query()
            ->join('categories', 'budgets.category_id', '=', 'categories.id')
            ->where('budgets.month', $monthKey)
            ->select('budgets.category_id', 'budgets.amount', 'categories.name as category_name')
            ->get()
            ->map(function ($b) use ($spentMap) {
                $spent = (int) ($spentMap->get($b->category_id) ?? 0);
                $pct = $b->amount > 0 ? (int) round(($spent / $b->amount) * 100) : 0;

                return [
                    'name' => $b->category_name,
                    'amount' => (int) $b->amount,
                    'spent' => $spent,
                    'pct' => $pct,
                ];
            })
            ->sortByDesc('pct')
            ->values();

        // Query 5: 5 transaksi terakhir
        $recentTransactions = Transaction::query()
            ->leftJoin('wallets as w', 'transactions.wallet_id', '=', 'w.id')
            ->leftJoin('wallets as tw', 'transactions.to_wallet_id', '=', 'tw.id')
            ->leftJoin('categories as c', 'transactions.category_id', '=', 'c.id')
            ->select([
                'transactions.id',
                'transactions.type',
                'transactions.amount',
                'transactions.date',
                'transactions.note',
                'w.name as wallet_name',
                'tw.name as to_wallet_name',
                'c.name as category_name',
                'c.icon as category_icon',
            ])
            ->orderByDesc('transactions.date')
            ->orderByDesc('transactions.id')
            ->limit(5)
            ->get();

        $donutChart = [
            'labels' => $donutLabels,
            'values' => $donutValues,
        ];

        $barChart = [
            'labels' => $barLabels,
            'income' => $barIncome,
            'expense' => $barExpense,
        ];

        $this->dispatch('dashboard-charts-updated', donut: $donutChart, bar: $barChart);

        return view('livewire.dashboard', [
            'currentDate' => $currentDate,
            'monthKey' => $monthKey,
            'hasWallets' => $hasWallets,
            'totalBalance' => $totalBalance,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'monthlyDiff' => $monthlyDiff,
            'budgetItems' => $budgetItems,
            'donutChart' => $donutChart,
            'barChart' => $barChart,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
