<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items.product');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->with('category')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        return view('admin.orders.create', compact('products', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'status' => 'required|in:draft,pending,processing,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'nullable|integer|min:0|max:9999',
        ]);

        $total = 0;
        $validItems = array_filter($validated['items'], function ($row) {
            return !empty($row['product_id']) && ((int) ($row['quantity'] ?? 0)) > 0;
        });
        foreach ($validItems as $row) {
            $product = Product::find($row['product_id']);
            $total += $product->price * (int) $row['quantity'];
        }
        if (count($validItems) === 0) {
            return back()->withInput()->withErrors(['items' => 'Debe agregar al menos un producto con cantidad.']);
        }

        $order = Order::create([
            'user_id' => $validated['user_id'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'total_amount' => $total,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validItems as $row) {
            $product = Product::find($row['product_id']);
            $qty = (int) $row['quantity'];
            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $product->price,
                'subtotal' => $product->price * $qty,
            ]);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Pedido creado.');
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('items.product');
        $products = Product::where('is_active', true)->with('category')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        return view('admin.orders.edit', compact('order', 'products', 'users'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'status' => 'required|in:draft,pending,processing,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
        ]);

        $order->update($validated);
        return redirect()->route('admin.orders.show', $order)->with('success', 'Pedido actualizado.');
    }

    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Pedido eliminado.');
    }
}
