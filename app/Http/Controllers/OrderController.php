<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function home(): View
    {
        $metrics = [
            'products' => Product::count(),
            'customers' => Customer::count(),
            'orders' => Order::count(),
            'low_stock' => Product::where(
                'stock_quantity',
                '<',
                (int) config('inventory.low_stock_threshold', 10),
            )->count(),
        ];

        $lowStock = Product::where(
            'stock_quantity',
            '<',
            (int) config('inventory.low_stock_threshold', 10),
        )->orderBy('stock_quantity')->limit(5)->get();

        $recentOrders = Order::with('customer')->latest()->limit(6)->get();

        return view('dashboard.home', compact('metrics', 'lowStock', 'recentOrders'));
    }

    public function index(): View
    {
        $orders = Order::with('customer')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function dashboard(): View
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);

        $lowStock = Product::where(
            'stock_quantity',
            '<',
            (int) config('inventory.low_stock_threshold', 10),
        )->orderBy('stock_quantity')->get();

        $productData = $products->map(function (Product $product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'tax' => (float) $product->tax_percentage,
                'stock' => $product->stock_quantity,
            ];
        })->values();

        return view('dashboard.index', compact('products', 'lowStock', 'productData', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateOrderRequest $request): RedirectResponse
    {
        $order = $this->orders->create($request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Bill generated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        $order->load(['customer', 'items.product']);

        return view('orders.show', compact('order'));
    }
}
