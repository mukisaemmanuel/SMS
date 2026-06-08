<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Budget;
use App\Models\Goal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FinancialDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a User
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Create Accounts
        $bank = Account::create([
            'user_id' => $user->id,
            'name' => 'Main Bank Account',
            'type' => 'bank',
            'balance' => 5000.00,
            'currency' => 'USD',
        ]);

        $cash = Account::create([
            'user_id' => $user->id,
            'name' => 'Physical Wallet',
            'type' => 'cash',
            'balance' => 200.00,
            'currency' => 'USD',
        ]);

        // 3. Create Categories
        $salaryCat = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income', 'color' => 'green']);
        $foodCat = Category::create(['user_id' => $user->id, 'name' => 'Food & Dining', 'type' => 'expense', 'color' => 'orange']);
        $rentCat = Category::create(['user_id' => $user->id, 'name' => 'Rent', 'type' => 'expense', 'color' => 'red']);
        $transportCat = Category::create(['user_id' => $user->id, 'name' => 'Transport', 'type' => 'expense', 'color' => 'blue']);

        // 4. Create Transactions for the current month
        $now = Carbon::now();

        // Income
        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $bank->id,
            'category_id' => $salaryCat->id,
            'amount' => 4500.00,
            'type' => 'income',
            'date' => $now->copy()->startOfMonth(),
            'description' => 'Monthly Salary',
        ]);

        // Expenses
        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $bank->id,
            'category_id' => $rentCat->id,
            'amount' => 1200.00,
            'type' => 'expense',
            'date' => $now->copy()->startOfMonth()->addDays(1),
            'description' => 'Monthly Rent',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $cash->id,
            'category_id' => $foodCat->id,
            'amount' => 50.00,
            'type' => 'expense',
            'date' => $now->copy()->subDays(2),
            'description' => 'Grocery Shopping',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $cash->id,
            'category_id' => $foodCat->id,
            'amount' => 30.00,
            'type' => 'expense',
            'date' => $now->copy()->subDays(1),
            'description' => 'Dinner Out',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $bank->id,
            'category_id' => $transportCat->id,
            'amount' => 100.00,
            'type' => 'expense',
            'date' => $now->copy()->subDays(3),
            'description' => 'Fuel',
        ]);

        // 5. Create Budgets
        Budget::create([
            'user_id' => $user->id,
            'category_id' => $foodCat->id,
            'amount' => 400.00,
            'period' => 'monthly',
            'start_date' => $now->copy()->startOfMonth(),
        ]);

        Budget::create([
            'user_id' => $user->id,
            'category_id' => $transportCat->id,
            'amount' => 150.00,
            'period' => 'monthly',
            'start_date' => $now->copy()->startOfMonth(),
        ]);

        // 6. Create Goals
        Goal::create([
            'user_id' => $user->id,
            'name' => 'Emergency Fund',
            'target_amount' => 10000.00,
            'current_amount' => 5200.00,
            'deadline' => $now->copy()->addYear(),
        ]);

        Goal::create([
            'user_id' => $user->id,
            'name' => 'New Laptop',
            'target_amount' => 2000.00,
            'current_amount' => 800.00,
            'deadline' => $now->copy()->addMonths(6),
        ]);
    }
}
