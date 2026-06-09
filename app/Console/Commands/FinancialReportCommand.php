<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\Budget;
use App\Models\Goal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FinancialReportCommand extends Command
{
    protected $signature = 'tereka:report {user_id=1}';
    protected $description = 'Generate a financial report summary for a user';

    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User not found!");
            return;
        }

        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $transactions = Transaction::where('user_id', $userId)
            ->with('category')
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();

        $income = $transactions->where('type', 'income')->sum('amount');
        $expenses = $transactions->where('type', 'expense')->sum('amount');
        $savings = $income - $expenses;
        $savingsRate = $income > 0 ? ($savings / $income) * 100 : 0;

        $this->info("--------------------------------------------------");
        $this->info("📊 FINANCIAL REPORT FOR: " . strtoupper($user->name));
        $this->info("📅 Period: " . $startOfMonth->format('M Y'));
        $this->info("--------------------------------------------------");

        $this->line("💰 Total Income:   $" . number_format($income, 2));
        $this->line("💸 Total Expenses: $" . number_format($expenses, 2));
        $this->line("🏦 Net Savings:    $" . number_format($savings, 2));
        $this->line("📈 Savings Rate:   " . number_format($savingsRate, 2) . "%");
        $this->info("--------------------------------------------------");

        $this->info("📂 CATEGORY BREAKDOWN (EXPENSES)");
        $categoryExpenses = $transactions->where('type', 'expense')->groupBy('category_id');
        foreach ($categoryExpenses as $categoryId => $items) {
            $categoryName = $items->first()->category->name;
            $amount = $items->sum('amount');
            $this->line("- {$categoryName}: $" . number_format($amount, 2));
        }

        $this->info("--------------------------------------------------");
        $this->info("⚠️ BUDGET ALERTS");
        $budgets = Budget::where('user_id', $userId)->get();
        foreach ($budgets as $budget) {
            $spent = $transactions->where('type', 'expense')
                ->where('category_id', $budget->category_id)
                ->sum('amount');

            $percentage = ($spent / $budget->amount) * 100;
            if ($percentage >= 100) {
                $this->error("🚨 OVERSPENT: {$budget->category->name} (Limit: \${$budget->amount}, Spent: \${$spent})");
            } elseif ($percentage >= 80) {
                $this->warn("⚠️ WARNING: {$budget->category->name} is at " . number_format($percentage, 0) . "% of budget.");
            } else {
                $this->line("✅ {$budget->category->name}: " . number_format($percentage, 0) . "% used.");
            }
        }

        $this->info("--------------------------------------------------");
        $this->info("🎯 GOALS PROGRESS");
        $goals = Goal::where('user_id', $userId)->get();
        foreach ($goals as $goal) {
            $percentage = ($goal->current_amount / $goal->target_amount) * 100;
            $this->line("- {$goal->name}: " . number_format($percentage, 1) . "% (\$" . number_format($goal->current_amount, 0) . " / \$" . number_format($goal->target_amount, 0) . ")");
        }

        $this->info("--------------------------------------------------");
        $this->info("🤖 TEREKA'S INSIGHT");
        if ($savingsRate > 20) {
            $this->info("Excellent work! You are saving more than 20% of your income. Consider investing the surplus.");
        } elseif ($savingsRate > 0) {
            $this->comment("You are living within your means, but try to find small ways to increase your savings rate to 20%.");
        } else {
            $this->error("Warning: Your expenses exceed your income this month. Let's review your discretionary spending.");
        }
    }
}
