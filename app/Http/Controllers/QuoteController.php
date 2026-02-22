<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function form()
    {
        $products = Product::where('is_active', true)->with('category')->orderBy('name')->get();
        return view('quote.form', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:2000',
            'products' => 'nullable|array',
            'products.*.product_id' => 'nullable|exists:products,id',
            'products.*.quantity' => 'nullable|integer|min:0|max:9999',
        ], [], [
            'customer_name' => 'nombre',
            'customer_email' => 'correo',
            'customer_phone' => 'teléfono',
        ]);

        $user = $request->user();
        $total = 0;
        $items = [];

        if (!empty($validated['products'])) {
            foreach ($validated['products'] as $row) {
                $qty = (int) ($row['quantity'] ?? 0);
                if ($qty < 1) {
                    continue;
                }
                $product = Product::find($row['product_id'] ?? null);
                if ($product && $product->is_active) {
                    $subtotal = $product->price * $qty;
                    $total += $subtotal;
                    $items[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'unit_price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        if (count($items) > 0) {
            $order = Order::create([
                'user_id' => $user?->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => $validated['message'] ?? null,
            ]);
            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        }

        if (count($items) === 0 && !empty(trim($validated['message'] ?? ''))) {
            Inquiry::create([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone'] ?? null,
                'subject' => 'Solicitud de cotización',
                'message' => $validated['message'],
                'type' => 'quote',
                'source' => 'web_quote',
                'status' => 'pending',
            ]);
        }

        return redirect()->route('quote.form')
            ->with('quote_success', true)
            ->with('quote_message', 'Tu solicitud de cotización ha sido enviada. Nos pondremos en contacto contigo pronto.');
    }
}
