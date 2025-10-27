<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of active orders.
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $products = Product::all();
        return view('orders.create', compact('products'));
    }

    /**
     * Store a newly created order (transaction).
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'total' => 0,
                'amount_paid' => 0,
                'change' => 0,
                'status' => 'active',
            ]);

            $total = 0;

            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $quantity = (int) $productData['quantity'];

                if ($product->stock < $quantity) {
                    throw new \Exception("Not enough stock for {$product->name}");
                }

                $product->stock -= $quantity;
                $product->save();

                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $amountPaid = (float) $request->amount_paid;
            $change = max($amountPaid - $total, 0);

            $order->update([
                'total' => $total,
                'amount_paid' => $amountPaid,
                'change' => $change,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    /**
     * Mark the specified order as cancelled (void).
     */
    public function destroy(Order $order)
    {
        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')->with('success', 'Order has been voided successfully.');
    }

    /**
     * List cancelled orders.
     */
    public function cancelled()
    {
        $orders = Order::with('items.product')
            ->where('status', 'cancelled')
            ->latest()
            ->get();

        return view('orders.cancelled', compact('orders'));
    }

    /**
     * Restore a cancelled order.
     */
    public function restore(Order $order)
    {
        $order->update(['status' => 'active']);

        return redirect()->route('orders.cancelled')->with('success', 'Order restored successfully.');
    }
}
