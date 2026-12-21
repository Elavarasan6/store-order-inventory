<?php

namespace Tests\Feature;

use App\Jobs\SendOrderConfirmation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class StoreOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
        ]));
    }

    public function test_billing_page_has_customer_and_product_select_controls(): void
    {
        $this->get('/billing')
            ->assertOk()
            ->assertSee('customerSelect')
            ->assertSee('productChoices')
            ->assertSee('paidButton')
            ->assertSee('Paid');
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Bread',
            'code' => 'PRD-BREAD',
            'price' => '50.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 10,
        ], $attributes));
    }

    public function test_it_successfully_creates_an_order(): void
    {
        $product = $this->product();

        $response = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.subtotal', '100.00')
            ->assertJsonPath('data.grand_total', '105.00');
    }

    public function test_it_calculates_subtotal_correctly(): void
    {
        $product = $this->product(['price' => '50.00']);

        $response = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $response->assertJsonPath('data.subtotal', '100.00');
    }

    public function test_it_calculates_tax_correctly(): void
    {
        $product = $this->product(['price' => '50.00', 'tax_percentage' => '8.00']);

        $response = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $response->assertJsonPath('data.tax_amount', '8.00');
    }

    public function test_it_calculates_grand_total_correctly(): void
    {
        $product = $this->product(['price' => '50.00', 'tax_percentage' => '8.00']);

        $response = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $response->assertJsonPath('data.grand_total', '108.00');
    }

    public function test_it_deducts_stock_after_successful_order(): void
    {
        $product = $this->product(['stock_quantity' => 10]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertCreated();

        $this->assertSame(7, $product->fresh()->stock_quantity);
    }

    public function test_it_rejects_insufficient_stock(): void
    {
        $product = $this->product(['stock_quantity' => 2]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertStatus(422);
    }

    public function test_stock_remains_unchanged_after_failed_order(): void
    {
        $product = $this->product(['stock_quantity' => 2]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertStatus(422);

        $this->assertSame(2, $product->fresh()->stock_quantity);
    }

    public function test_it_rejects_missing_customer_information(): void
    {
        $product = $this->product();

        $this->postJson('/api/orders', [
            'customer' => ['email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertStatus(422);
    }

    public function test_it_rejects_invalid_quantity(): void
    {
        $product = $this->product();

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 0]],
        ])->assertStatus(422);
    }

    public function test_it_rejects_amount_paid_below_the_grand_total(): void
    {
        $product = $this->product(['price' => '50.00', 'tax_percentage' => '5.00']);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'amount_paid' => '100.00',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount_paid');

        $this->assertSame(10, $product->fresh()->stock_quantity);
    }

    public function test_it_retrieves_customer_order_history(): void
    {
        $product = $this->product();

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();

        $this->getJson('/api/customers/orders?email=john@example.com')
            ->assertOk()
            ->assertJsonPath('data.customer.email', 'john@example.com')
            ->assertJsonCount(1, 'data.orders');
    }

    public function test_it_retrieves_low_stock_products(): void
    {
        $this->product(['name' => 'Low Item', 'code' => 'LOW-1', 'stock_quantity' => 2]);

        $this->getJson('/api/products/low-stock')
            ->assertOk()
            ->assertJsonFragment(['code' => 'LOW-1', 'stock_quantity' => 2]);
    }

    public function test_it_dispatches_order_confirmation_job(): void
    {
        Queue::fake();
        $product = $this->product();

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();

        Queue::assertPushed(SendOrderConfirmation::class);
    }

    public function test_cancelling_an_order_restores_stock_and_records_movement(): void
    {
        $product = $this->product(['stock_quantity' => 10]);

        $created = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertCreated();

        $orderId = $created->json('data.id');

        $this->post("/orders/{$orderId}/cancel")
            ->assertRedirect();

        $this->assertSame(10, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'cancelled',
            'payment_status' => 'refunded',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $orderId,
            'product_id' => $product->id,
            'change_quantity' => 3,
            'reason' => 'cancellation',
        ]);
    }

    public function test_it_exports_orders_as_csv(): void
    {
        $response = $this->get('/orders/export/csv');

        $response->assertOk();
        $this->assertStringStartsWith(
            'text/csv',
            $response->headers->get('content-type') ?? '',
        );
    }

    public function test_it_generates_a_pdf_invoice(): void
    {
        $product = $this->product();

        $created = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();

        $orderId = $created->json('data.id');

        $this->get("/orders/{$orderId}/pdf")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_stock_movement_ledger_is_available(): void
    {
        $this->get('/stock-movements')
            ->assertOk()
            ->assertSee('Stock movement ledger');
    }

    public function test_two_competing_orders_cannot_oversell_one_unit(): void
    {
        $product = $this->product(['stock_quantity' => 1]);

        $first = $this->postJson('/api/orders', [
            'customer' => ['name' => 'First Buyer', 'email' => 'first@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $second = $this->postJson('/api/orders', [
            'customer' => ['name' => 'Second Buyer', 'email' => 'second@example.com'],
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $successful = collect([$first, $second])
            ->filter(fn ($response) => $response->status() === 201)
            ->count();

        $this->assertSame(1, $successful);
        $this->assertSame(0, $product->fresh()->stock_quantity);
    }
}
