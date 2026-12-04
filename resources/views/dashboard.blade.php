<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-gray-900">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-col gap-1">
                <h2 class="break-words text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Bem-vindo, {{ auth()->user()->name }}!
                </h2>
                <p class="break-words text-sm text-gray-600">{{ auth()->user()->email }}</p>
            </div>

            <div class="mt-6 rounded-lg border border-indigo-100 bg-indigo-50/40 p-4 sm:p-5">
                <h2 id="dashboard-period-heading" class="text-sm font-semibold text-gray-900">
                    Período do dashboard
                </h2>

                <form method="GET" action="{{ route('dashboard') }}" aria-labelledby="dashboard-period-heading"
                    class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex flex-col gap-1 sm:w-44">
                        <x-input-label for="month" value="Mês" />
                        <select name="month" id="month"
                            class="h-10 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ([
                                1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                                5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                                9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
                            ] as $number => $label)
                                <option value="{{ $number }}" @selected($month === $number)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1 sm:w-28">
                        <x-input-label for="year" value="Ano" />
                        <x-text-input type="number" name="year" id="year" :value="$year" min="1000" max="9999"
                            required class="h-10 w-full text-sm" />
                    </div>

                    <x-primary-button class="h-10 justify-center">
                        Filtrar
                    </x-primary-button>
                </form>
            </div>
        </div>
    <section class="mt-6" aria-labelledby="monthly-summary-heading">
    <h2 id="monthly-summary-heading" class="text-lg font-semibold text-gray-900">
        Resumo do mês
    </h2>
    <dl class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <dt class="text-sm font-medium text-gray-600">Receitas pagas</dt>
            <dd class="mt-2 text-2xl font-semibold text-green-800">
                R$ {{ number_format($paidIncome, 2, ',', '.') }}
            </dd>
        </div>
     <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <dt class="text-sm font-medium text-gray-600">Despesas pagas</dt>
            <dd class="mt-2 text-2xl font-semibold text-red-800">
                R$ {{ number_format($paidExpenses, 2, ',', '.') }}
            </dd>
        </div>
         <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <dt class="text-sm font-medium text-gray-600">Saldo do mês</dt>
            <dd @class([
                'mt-2 text-2xl font-semibold',
                'text-green-800' => $balance > 0,
                'text-red-800' => $balance < 0,
                'text-gray-900' => $balance == 0,
            ])>
                R$ {{ number_format($balance, 2, ',', '.') }}
            </dd>
        </div>
         <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <dt class="text-sm font-medium text-gray-600">Total pendente</dt>
            <dd class="mt-2 text-2xl font-semibold text-amber-800">
                R$ {{ number_format($pendingTotal, 2, ',', '.') }}
            </dd>
        </div>
        </dl>
</section>

<section class="mt-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm"
    aria-labelledby="income-vs-expense-heading">
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <h2 id="income-vs-expense-heading" class="text-lg font-semibold text-gray-900">
            Receitas x Despesas do mês
        </h2>
        <span class="text-sm font-medium text-gray-600">
            Comprometimento: {{ str_replace(',0', '', number_format($expensePercentage, 1, ',', '.')) }}%
        </span>
    </div>

    <dl class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-md bg-green-50 p-3">
            <dt class="text-xs font-medium text-green-800">Receitas do mês</dt>
            <dd class="mt-1 text-base font-semibold text-green-900">
                R$ {{ number_format($paidIncome, 2, ',', '.') }}
            </dd>
        </div>
        <div class="rounded-md bg-red-50 p-3">
            <dt class="text-xs font-medium text-red-800">Despesas do mês</dt>
            <dd class="mt-1 text-base font-semibold text-red-900">
                R$ {{ number_format($paidExpenses, 2, ',', '.') }}
            </dd>
        </div>
        <div class="rounded-md bg-gray-50 p-3">
            <dt class="text-xs font-medium text-gray-700">Saldo</dt>
            <dd @class([
                'mt-1 text-base font-semibold',
                'text-green-800' => $balance > 0,
                'text-red-800' => $balance < 0,
                'text-gray-900' => $balance == 0,
            ])>
                R$ {{ number_format($balance, 2, ',', '.') }}
            </dd>
        </div>
    </dl>

    @php
        $progressWidth = min($expensePercentage, 100);
        $progressColor = match (true) {
            $expensePercentage > 100 => 'bg-red-600',
            $expensePercentage > 70 => 'bg-amber-500',
            default => 'bg-green-600',
        };
        $formattedPercentage = str_replace(',0', '', number_format($expensePercentage, 1, ',', '.'));
    @endphp

    <div class="mt-4">
        <div class="h-3 w-full overflow-hidden rounded-full bg-gray-200" role="progressbar"
            aria-valuenow="{{ $progressWidth }}" aria-valuemin="0" aria-valuemax="100"
            aria-label="Percentual da receita comprometida por despesas">
            <div class="h-full rounded-full transition-all duration-300 {{ $progressColor }}"
                style="width: {{ $progressWidth }}%"></div>
        </div>

        <p class="mt-2 text-sm text-gray-600">
            @if ($paidIncome > 0)
                Você comprometeu <span class="font-semibold text-gray-900">{{ $formattedPercentage }}%</span> da sua receita com despesas neste mês.
            @elseif ($paidExpenses > 0)
                Nenhuma receita paga neste mês para calcular o comprometimento.
            @else
                Nenhuma receita ou despesa paga registrada neste mês.
            @endif
        </p>
    </div>
</section>

<section class="mt-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm"
    aria-labelledby="recent-transactions-heading">
    <h2 id="recent-transactions-heading" class="text-lg font-semibold text-gray-900">
        Últimas transações
    </h2>
    <p class="mt-1 text-xs text-gray-500">
        Exibindo os 5 lançamentos mais recentes de todos os períodos.
    </p>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm" aria-labelledby="recent-transactions-heading">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Descrição</th>
                    <th scope="col" class="px-4 py-3">Categoria</th>
                    <th scope="col" class="px-4 py-3">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-right">Valor</th>
                    <th scope="col" class="px-4 py-3">Data</th>
                    <th scope="col" class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-700">
                @forelse ($recentTransactions as $transaction)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $transaction->description }}</td>
                        <td class="px-4 py-3">{{ $transaction->category?->name ?? 'Sem categoria' }}</td>
                        <td class="px-4 py-3">{{ $transaction->type === 'income' ? 'Receita' : 'Despesa' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-medium {{ $transaction->type === 'income' ? 'text-green-800' : 'text-red-800' }}">
                            R$ {{ number_format($transaction->amount, 2, ',', '.') }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $transaction->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @php
                                [$statusLabel, $statusColors] = match ($transaction->status) {
                                    'paid' => ['Pago', 'bg-green-100 text-green-800'],
                                    'pending' => ['Pendente', 'bg-amber-100 text-amber-800'],
                                    'cancelled' => ['Cancelado', 'bg-red-100 text-red-800'],
                                    default => ['—', 'bg-gray-100 text-gray-700'],
                                };
                            @endphp
                            <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusColors }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-5 text-gray-600">
                            Nenhuma transação cadastrada ainda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="mt-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm"
    aria-labelledby="category-expenses-heading">
    <h2 id="category-expenses-heading" class="text-lg font-semibold text-gray-900">
        Despesas pagas por categoria
    </h2>

    <ul class="mt-3 divide-y divide-gray-200">
        @forelse ($expensesByCategory as $categoryExpense)
            <li class="flex items-baseline justify-between gap-4 py-3 text-sm">
                <span class="min-w-0 break-words text-gray-700">
                    {{ $categoryExpense->category?->name ?? 'Sem categoria' }}
                </span>
                <span class="whitespace-nowrap font-semibold text-red-800">
                    R$ {{ number_format($categoryExpense->total, 2, ',', '.') }}
                </span>
            </li>
        @empty
            <li class="py-3 text-sm text-gray-600">
                Nenhuma despesa paga neste período.
            </li>
        @endforelse
    </ul>
@if ($expensesByCategory->isNotEmpty())
    @php
        $chartExpenses = $expensesByCategory->map(fn ($categoryExpense) => [
            'label' => $categoryExpense->category?->name ?? 'Sem categoria',
            'total' => (float) $categoryExpense->total,
        ]);
    @endphp

    <div class="relative mt-6 h-72">
        <canvas
            id="expenses-by-category-chart"
            data-expenses="{{ $chartExpenses->toJson() }}"
            role="img"
            aria-label="Gráfico de barras das despesas pagas por categoria"
        ></canvas>
    </div>
@endif    
</section>    
    </div>
</x-app-layout>
