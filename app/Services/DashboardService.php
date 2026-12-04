<?php

namespace App\Services;

use App\Models\User;

class DashboardService
{
    public function getData(User $user, int $month, int $year): array
    {
        $periodTransactions = $user->transactions()
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        $paidIncome = (clone $periodTransactions)
            ->where('type', 'income')
            ->where('status', 'paid')
            ->sum('amount');
        $paidExpenses = (clone $periodTransactions)
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->sum('amount');

        $balance = round($paidIncome - $paidExpenses, 2);

        $pendingTotal = (clone $periodTransactions)
            ->where('status', 'pending')
            ->sum('amount');

        $expensePercentage = $paidIncome > 0
            ? round(($paidExpenses / $paidIncome) * 100, 1)
            : 0.0;

        $recentTransactions = $user->transactions()
            ->with('category')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $expensesByCategory = (clone $periodTransactions)
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->select('category_id')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category:id,name')
            ->orderByDesc('total')
            ->get();

        return compact(
            'paidIncome',
            'paidExpenses',
            'balance',
            'pendingTotal',
            'expensePercentage',
            'recentTransactions',
            'expensesByCategory',
        );
    }
}