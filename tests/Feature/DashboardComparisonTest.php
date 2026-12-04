<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardComparisonTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_income_vs_expense_comparison_and_percentage(): void
    {
        $user = User::factory()->create();

        $incomeCategory = $user->categories()->create([
            'name' => 'Salário',
            'type' => 'income',
        ]);

        $expenseCategory = $user->categories()->create([
            'name' => 'Moradia',
            'type' => 'expense',
        ]);

        $user->transactions()->create([
            'category_id' => $incomeCategory->id,
            'description' => 'Salário mensal',
            'amount' => 3000.00,
            'type' => 'income',
            'date' => '2026-11-05',
            'status' => 'paid',
        ]);

        $user->transactions()->create([
            'category_id' => $expenseCategory->id,
            'description' => 'Aluguel',
            'amount' => 1200.00,
            'type' => 'expense',
            'date' => '2026-11-10',
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard', [
            'month' => 11,
            'year' => 2026,
        ]));

        $response->assertOk();
        $response->assertSee('Receitas x Despesas do mês');
        $response->assertSee('R$ 3.000,00');
        $response->assertSee('R$ 1.200,00');
        $response->assertSee('R$ 1.800,00');
        $response->assertSee('Comprometimento: 40%');
        $response->assertSee('da sua receita com despesas neste mês.');
    }

    public function test_dashboard_handles_zero_income_without_division_by_zero(): void
    {
        $user = User::factory()->create();

        $expenseCategory = $user->categories()->create([
            'name' => 'Alimentação',
            'type' => 'expense',
        ]);

        $user->transactions()->create([
            'category_id' => $expenseCategory->id,
            'description' => 'Mercado',
            'amount' => 150.00,
            'type' => 'expense',
            'date' => '2026-11-10',
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard', [
            'month' => 11,
            'year' => 2026,
        ]));

        $response->assertOk();
        $response->assertSee('Comprometimento: 0%');
        $response->assertSee('Nenhuma receita paga neste mês para calcular o comprometimento.');
    }
}
