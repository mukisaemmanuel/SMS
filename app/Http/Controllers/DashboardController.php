<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\Goal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the financial dashboard for the demo user.
     */
    public function index()
    {
        // For this demo, we assume User ID 1
        $user = User::find(1);

        if (!$user) {
            return "Demo user not found. Please run 'php artisan db:seed --class=FinancialDataSeeder' first.";
        }

        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // Totals
        $totalBalance = Account::where('user_id', $user->id)->sum('balance');

        $monthTransactions = Transaction::where('user_id', $user->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();

        $monthlyIncome = $monthTransactions->where('type', 'income')->sum('amount');
        $monthlyExpenses = $monthTransactions->where('type', 'expense')->sum('amount');

        // Recent Transactions
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->with(['category', 'account'])
            ->latest('date')
            ->take(5)
            ->get();

        // Budget Status
        $budgets = Budget::where('user_id', $user->id)
            ->with('category')
            ->get()
            ->map(function ($budget) use ($monthTransactions) {
                $spent = $monthTransactions->where('category_id', $budget->category_id)
                    ->where('type', 'expense')
                    ->sum('amount');
                $budget->spent = $spent;
                $budget->percentage = $budget->amount > 0 ? ($spent / $budget->amount) * 100 : 0;
                return $budget;
            });

        // Goals
        $goals = Goal::where('user_id', $user->id)->get();

        return view('dashboard', compact(
            'user',
            'totalBalance',
            'monthlyIncome',
            'monthlyExpenses',
            'recentTransactions',
            'budgets',
            'goals'
        ));
    }
}
