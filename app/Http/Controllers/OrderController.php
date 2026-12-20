<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'items.product'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'nullable|in:pending,lunas,batal',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->withInput()->withErrors(['quantity' => 'Stok produk tidak mencukupi.']);
        }

        DB::transaction(function () use ($validated, $product) {
            $price = $product->price;
            $subtotal = $price * $validated['quantity'];

            $order = Order::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'total_amount' => $subtotal,
                'status' => $validated['status'] ?? 'lunas',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('orders.index')->with('success', 'Transaksi kasir berhasil disimpan.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}