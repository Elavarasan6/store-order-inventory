<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
            'role' => 'counter',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_counter_cannot_cancel_orders(): void
    {
        $counter = User::factory()->create(['role' => 'counter']);
        $product = Product::create([
            'name' => 'Bread',
            'code' => 'AUTH-BREAD',
            'price' => '50.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 10,
        ]);

        $created = $this->actingAs($counter)->postJson('/api/orders', [
            'customer' => ['name' => 'Test Customer', 'email' => 'auth@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();
        $orderId = $created->json('data.id');

        $this->actingAs($counter)->post("/orders/{$orderId}/cancel")
            ->assertForbidden();
    }
}
