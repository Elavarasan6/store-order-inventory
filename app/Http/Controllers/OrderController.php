<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function home(): View
    {
        if (auth()->user()?->role !== 'admin') {
            return $this->counterDashboard();
        }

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

        $completedOrders = Order::with('items')
            ->where('status', 'completed')
            ->get();

        $grossRevenue = $completedOrders->sum(fn (Order $order) => (float) $order->subtotal);
        $costOfGoods = $completedOrders->sum(
            fn (Order $order) => $order->items->sum(
                fn ($item) => (float) $item->purchase_price * (int) $item->quantity,
            ),
        );
        $grossProfit = $grossRevenue - $costOfGoods;
        $profitMargin = $grossRevenue > 0
            ? ($grossProfit / $grossRevenue) * 100
            : 0;

        $metrics['gross_revenue'] = $grossRevenue;
        $metrics['gross_profit'] = $grossProfit;
        $metrics['profit_margin'] = $profitMargin;

        return view('dashboard.admin', compact('metrics', 'lowStock', 'recentOrders'));
    }

    public function counterDashboard(): View
    {
        $today = now()->toDateString();
        $completedOrders = Order::with('items')
            ->where('status', 'completed')
            ->get();

        $grossRevenue = $completedOrders->sum(fn (Order $order) => (float) $order->subtotal);
        $costOfGoods = $completedOrders->sum(
            fn (Order $order) => $order->items->sum(
                fn ($item) => (float) $item->purchase_price * (int) $item->quantity,
            ),
        );
        $grossProfit = $grossRevenue - $costOfGoods;
        $profitMargin = $grossRevenue > 0 ? ($grossProfit / $grossRevenue) * 100 : 0;

        $metrics = [
            'today_orders' => Order::whereDate('created_at', $today)
                ->count(),
            'today_sales' => (float) Order::whereDate('created_at', $today)
                ->whereDate('created_at', $today)
                ->where('status', 'completed')
                ->sum('grand_total'),
            'gross_revenue' => $grossRevenue,
            'gross_profit' => $grossProfit,
            'profit_margin' => $profitMargin,
            'products' => Product::count(),
            'customers' => Customer::count(),
            'low_stock' => Product::where(
                'stock_quantity',
                '<',
                (int) config('inventory.low_stock.threshold', 10),
            )->count(),
        ];

        $recentOrders = Order::with('customer')
            ->latest()
            ->limit(8)
            ->get();

        $lowStock = Product::where(
            'stock_quantity',
            '<',
            (int) config('inventory.low_stock_threshold', 10),
        )->orderBy('stock_quantity')->limit(5)->get();

        return view('dashboard.counter', compact('metrics', 'recentOrders', 'lowStock'));
    }

    public function index(): View
    {
        $query = Order::with('customer')->latest();
        $orders = $query->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function stockMovements(): View
    {
        $movements = StockMovement::with(['product', 'order'])
            ->latest()
            ->paginate(20);

        return view('stock-movements.index', compact('movements'));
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

    public function pdf(Order $order): Response
    {
        $order->load(['customer', 'items.product']);

        $pdf = Pdf::loadView('orders.pdf', compact('order'))
            ->setPaper('a4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$order->order_number.'.pdf"',
        ]);
    }

    public function exportCsv()
    {
        $orders = Order::with('customer')->latest()->get();

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order Number',
                'Customer',
                'Email',
                'Subtotal',
                'Tax',
                'Grand Total',
                'Amount Paid',
                'Payment Status',
                'Order Status',
                'Date',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->customer->name,
                    $order->customer->email,
                    $order->subtotal,
                    $order->tax_amount,
                    $order->grand_total,
                    $order->amount_paid,
                    $order->payment_status,
                    $order->status,
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'orders.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        if ($order->status === 'cancelled') {
            return back()->withErrors(['order' => 'This order has already been cancelled.']);
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $lockedOrder->load('items');

            foreach ($lockedOrder->items as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                $stockBefore = $product->stock_quantity;
                $product->increment('stock_quantity', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'order_id' => $lockedOrder->id,
                    'change_quantity' => $item->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore + $item->quantity,
                    'reason' => 'cancellation',
                    'note' => 'Stock restored for '.$lockedOrder->order_number,
                ]);
            }

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'payment_status' => 'refunded',
            ]);
        });

        return back()->with('success', 'Order cancelled and stock restored.');
    }
}
