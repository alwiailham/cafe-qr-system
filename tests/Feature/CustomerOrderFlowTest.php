<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_menu()
    {
        $table = Table::factory()->create();
        
        $response = $this->get('/menu?table=' . $table->qr_code_token);
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.menu');
    }
    
    public function test_customer_can_create_cash_order()
    {
        $table = Table::factory()->create();
        $menu = Menu::factory()->create(['is_available' => true]);
        
        $orderData = [
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 2]
            ],
            'payment_method' => 'cash',
            'table_token' => $table->qr_code_token
        ];
        
        $response = $this->postJson('/api/v1/orders', $orderData);
        
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'order' => [
                        'status' => 'unpaid',
                        'payment_method' => 'cash'
                    ]
                ]
            ]);
    }
    
    public function test_customer_cannot_order_unavailable_menu()
    {
        $table = Table::factory()->create();
        $menu = Menu::factory()->create(['is_available' => false]);
        
        $orderData = [
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1]
            ],
            'payment_method' => 'cash',
            'table_token' => $table->qr_code_token
        ];
        
        $response = $this->postJson('/api/v1/orders', $orderData);
        
        $response->assertStatus(500);
    }
}