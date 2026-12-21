<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderApiController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function store(CreateOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orders->create($request->validated());
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'The order could not be created.',
                'errors' => $exception->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $this->orderPayload($order),
        ], 201);
    }

    public function customerHistory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $customer = Customer::query()
            ->where('email', strtolower(trim($validated['email'])))
            ->with(['orders.items.product'])
            ->first();

        if (! $customer) {
            return response()->json([
                'message' => 'Customer not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Customer order history retrieved successfully.',
            'data' => [
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                ],
                'orders' => $customer->orders->map(function (Order $order) {
                    return [
                        'order_number' => $order->order_number,
                        'order_date' => $order->created_at->toIso8601String(),
                        'subtotal' => $order->subtotal,
                        'tax_amount' => $order->tax_amount,
                        'grand_total' => $order->grand_total,
                        'items' => $order->items->map(function ($item) {
                            return [
                                'product_name' => $item->product->name,
                                'quantity' => $item->quantity,
                                'unit_price' => $item->unit_price,
                            ];
                        })->values(),
                    ];
                })->values(),
            ],
        ]);
    }

    public function lowStock(): JsonResponse
    {
        $threshold = (int) config('inventory.low_stock_threshold', 10);
        $products = Product::query()
            ->where('stock_quantity', '<', $threshold)
            ->orderBy('stock_quantity')
            ->get(['id', 'name', 'code', 'stock_quantity']);

        return response()->json([
            'message' => 'Low-stock products retrieved successfully.',
            'data' => [
                'threshold' => $threshold,
                'products' => $products,
            ],
        ]);
    }

    private function orderPayload(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer' => [
                'id' => $order->customer->id,
                'name' => $order->customer->name,
                'email' => $order->customer->email,
            ],
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->tax_amount,
            'grand_total' => $order->grand_total,
            'amount_paid' => $order->amount_paid,
            'balance' => $order->balance,
            'items' => $order->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'tax_percentage' => $item->tax_percentage,
                    'subtotal' => $item->subtotal,
                    'tax_amount' => $item->tax_amount,
                    'total' => $item->total,
                ];
            })->values(),
        ];
    }
}
