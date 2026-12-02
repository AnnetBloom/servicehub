<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Company;

class ContractApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_store_fails_on_non_existing_company(): void
    {
        $response = $this->postJson("/api/contracts", [
            'company_id' => 9999,
            'date_start' => '2023-01-01',
            'date_end' => '2023-12-31',
            'price' => 1000,
            'currency' => 'USD',
            'billing_period' => 'monthly',
            'status' => 'expired',   
        ]);
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['company_id']);
    }

    public function test_store_fails_on_create_with_soft_deleted_company(): void 
    {
        $company = Company::factory()->create();
        $company->delete();

        $response = $this->postJson("/api/contracts", [
            'company_id' => $company->id,
            'date_start' => '2023-01-01',
            'date_end' => null,
            'price' => 500,
            'currency' => 'USD',
            'billing_period' => 'monthly',
            'status' => 'active',   
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['company_id']);

    }

    public function test_create_without_status(): void 
    {
        $company = Company::factory()->create();

        $response = $this->postJson("/api/contracts", [
            'company_id' => $company->id,
            'date_start' => '2023-01-01',
            'date_end' => null,
            'price' => 500,
            'currency' => 'USD',
            'billing_period' => 'monthly',
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['status' => 'draft']);

        $this->assertDatabaseHas('contracts', [
            'company_id' => $company->id,
            'date_start' => '2023-01-01',
            'date_end' => null,
            'price' => 500,
            'currency' => 'USD',
            'billing_period' => 'monthly',
            'status' => 'draft',
        ]);
    }

    public function test_price_must_be_greater_than_zero(): void 
    {
        $company = Company::factory()->create();

        $response = $this->postJson("/api/contracts", [
            'company_id' => $company->id,
            'date_start' => '2023-01-01',
            'date_end' => null,
            'price' => 0,
            'currency' => 'USD',
            'billing_period' => 'monthly',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['price']);
    }
}

/*
Какие тесты я предлагаю включить в наш план
Не будем писать всё сразу.
Приоритет	Тест	Что защищаем
1	Создание с корректными данными	Основной сценарий
1	Компания не существует	Целостность данных
1	Компания удалена	Целостность данных
1	Цена равна 0	Финансовое правило
1	Цена отрицательная	Финансовое правило
1	Дата окончания раньше начала	Корректность периода
1	Несколько активных контрактов одной компании	Бизнес-ограничения
2	Недопустимый статус	Целостность данных
2	Недопустимый billing_period	Целостность данных
2	Истёкший контракт автоматически получает expired	Жизненный цикл
2	Контракт без date_end не истекает автоматически	Жизненный цикл
*/