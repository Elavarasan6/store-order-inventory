<?php

namespace App\Services;

use App\Jobs\SendOrderConfirmation;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(array $data): Order
    {
        $order = DB::transaction(function () use ($data) {
            $customer = Customer::query()->firstOrCreate(
                ['email' => strtolower(trim($data['customer']['email']))],
                ['name' => trim($data['customer']['name'])],
            );

            $quantities = [];
            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'items' => 'Every product quantity must be at least 1.',
                    ]);
                }

                $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
            }

            $productIds = array_keys($quantities);
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => "Product {$productId} no longer exists.",
                    ]);
                }

                if ($quantity > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'items' => "{$product->name} has only {$product->stock_quantity} units available.",
                    ]);
                }
            }

            $subtotalCents = 0;
            $taxCents = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                $unitPriceCents = (int) round(((float) $product->price) * 100);
                $taxHundredths = (int) round(((float) $product->tax_percentage) * 100);
                $lineSubtotalCents = $quantity * $unitPriceCents;
                $lineTaxCents = self::calculateTaxCents($lineSubtotalCents, $taxHundredths);

                $subtotalCents += $lineSubtotalCents;
                $taxCents += $lineTaxCents;
            }

            $grandTotalCents = $subtotalCents + $taxCents;
            $amountPaidCents = isset($data['amount_paid'])
                ? (int) round(((float) $data['amount_paid']) * 100)
                : 0;

            if ($amountPaidCents > 0 && $amountPaidCents < $grandTotalCents) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Amount paid must be at least the grand total of '.$this->centsToDecimal($grandTotalCents).'.',
                ]);
            }

            $balanceCents = $amountPaidCents > 0
                ? $amountPaidCents - $grandTotalCents
                : 0;

            $order = Order::create([
                'customer_id' => $customer->id,
                'created_by' => auth()->id(),
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'subtotal' => $this->centsToDecimal($subtotalCents),
                'tax_amount' => $this->centsToDecimal($taxCents),
                'grand_total' => $this->centsToDecimal($grandTotalCents),
                'amount_paid' => $amountPaidCents > 0
                    ? $this->centsToDecimal($amountPaidCents)
                    : null,
                'balance' => $amountPaidCents > 0
                    ? $this->centsToDecimal($balanceCents)
                    : null,
                'payment_status' => $amountPaidCents >= $grandTotalCents && $amountPaidCents > 0
                    ? 'paid'
                    : 'pending',
                'status' => 'completed',
            ]);

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                $unitPriceCents = (int) round(((float) $product->price) * 100);
                $taxHundredths = (int) round(((float) $product->tax_percentage) * 100);
                $lineSubtotalCents = $quantity * $unitPriceCents;
                $lineTaxCents = self::calculateTaxCents($lineSubtotalCents, $taxHundredths);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $this->centsToDecimal($unitPriceCents),
                    'purchase_price' => $this->centsToDecimal(
                        (int) round(((float) $product->purchase_price) * 100),
                    ),
                    'tax_percentage' => $product->tax_percentage,
                    'subtotal' => $this->centsToDecimal($lineSubtotalCents),
                    'tax_amount' => $this->centsToDecimal($lineTaxCents),
                    'total' => $this->centsToDecimal($lineSubtotalCents + $lineTaxCents),
                ]);

                $stockBefore = $product->stock_quantity;
                $product->decrement('stock_quantity', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'change_quantity' => -$quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $quantity,
                    'reason' => 'sale',
                    'note' => 'Stock deducted for '.$order->order_number,
                ]);
            }

            return $order->load(['customer', 'items.product']);
        });

        SendOrderConfirmation::dispatch($order);

        return $order;
    }

    private function centsToDecimal(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    public static function calculateTaxCents(int $subtotalCents, int $taxHundredths): int
    {
        return intdiv(($subtotalCents * $taxHundredths) + 5000, 10000);
    }
}
