<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tereka AI - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <!-- Navigation -->
    <nav class="bg-blue-600 p-4 shadow-lg text-white">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">🤖 Tereka AI Finance</h1>
            <div>
                <span class="mr-4">Welcome, {{ $user->name }}</span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <h3 class="text-gray-500 text-sm uppercase font-semibold">Total Balance</h3>
                <p class="text-3xl font-bold">${{ number_format($totalBalance, 2) }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                <h3 class="text-gray-500 text-sm uppercase font-semibold">Income (This Month)</h3>
                <p class="text-3xl font-bold text-green-600">+${{ number_format($monthlyIncome, 2) }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
                <h3 class="text-gray-500 text-sm uppercase font-semibold">Expenses (This Month)</h3>
                <p class="text-3xl font-bold text-red-600">-${{ number_format($monthlyExpenses, 2) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Recent Transactions -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-700">Recent Transactions</h3>
                </div>
                <div class="p-0">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentTransactions as $tx)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tx->date->format('M d') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $tx->description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tx->category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold {{ $tx->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $tx->type == 'income' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Budget Progress -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-700">Budget Progress</h3>
                </div>
                <div class="p-6 space-y-6">
                    @foreach($budgets as $budget)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">{{ $budget->category->name }}</span>
                            <span class="text-sm font-medium text-gray-700">${{ number_format($budget->spent, 0) }} / ${{ number_format($budget->amount, 0) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full {{ $budget->percentage > 90 ? 'bg-red-600' : ($budget->percentage > 70 ? 'bg-yellow-400' : 'bg-green-500') }}" style="width: {{ min($budget->percentage, 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Saving Goals -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden lg:col-span-2">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-700">Financial Goals</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($goals as $goal)
                    @php $goalPct = ($goal->current_amount / $goal->target_amount) * 100; @endphp
                    <div class="border rounded-lg p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-bold text-gray-800">{{ $goal->name }}</h4>
                            <span class="text-blue-600 font-bold">{{ number_format($goalPct, 1) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
                            <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $goalPct }}%"></div>
                        </div>
                        <p class="text-sm text-gray-600">Saved ${{ number_format($goal->current_amount, 0) }} of ${{ number_format($goal->target_amount, 0) }} target</p>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Tutor Section -->
        <div class="mt-12 bg-blue-50 border border-blue-200 p-8 rounded-xl shadow-inner">
            <div class="flex items-start">
                <div class="text-4xl mr-6">👨‍🏫</div>
                <div>
                    <h3 class="text-xl font-bold text-blue-900 mb-2">Tereka AI's Learning Insight</h3>
                    <p class="text-blue-800 mb-4">
                        This dashboard was built using <strong>Laravel Blade</strong> and <strong>Tailwind CSS</strong>.
                        In Laravel, <strong>Blade</strong> is a powerful templating engine that allows you to use plain PHP in your templates,
                        but with a much cleaner syntax like <code>@{{ $variable }}</code> and <code>@@foreach</code>.
                    </p>
                    <a href="/tutor-docs" class="text-blue-700 font-bold hover:underline">Read the full Architecture Guide →</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center p-8 text-gray-500 text-sm">
        Built with ❤️ for a Laravel Learner. Powered by Tereka AI.
    </footer>
</body>
</html>
