<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $product = Product::where('active', true)->firstOrFail();
        return view('checkout.index', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:products,id',
            'quantity'         => 'required|integer|min:1|max:10',
            'customer_name'    => 'required|string|max:120',
            'customer_email'   => 'required|email|max:120',
            'customer_phone'   => 'nullable|string|max:30',
            'shipping_address' => 'required|string|max:255',
            'shipping_city'    => 'required|string|max:80',
            'shipping_state'   => 'required|string|max:2',
            'shipping_zip'     => 'required|string|max:10',
            'payment_method'   => 'required|in:credit_card,pix,boleto',
        ]);

        $product  = Product::findOrFail($validated['product_id']);
        $quantity = (int) $validated['quantity'];
        $subtotal = round($product->price * $quantity, 2);
        $shipping = $subtotal >= 2000 ? 0 : 39.90;
        $total    = $subtotal + $shipping;

        $order = Order::create([
            'tracking_code'    => Order::generateTrackingCode(),
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_phone'   => $validated['customer_phone'] ?? null,
            'shipping_address' => $validated['shipping_address'],
            'shipping_city'    => $validated['shipping_city'],
            'shipping_state'   => $validated['shipping_state'],
            'shipping_zip'     => $validated['shipping_zip'],
            'subtotal'         => $subtotal,
            'shipping_cost'    => $shipping,
            'total'            => $total,
            'payment_method'   => $validated['payment_method'],
            'status'           => 'pending',
            'payment_status'   => 'pending',
        ]);

        OrderItem::create([
            'order_id'     => $order->id,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'quantity'     => $quantity,
            'unit_price'   => $product->price,
            'subtotal'     => $subtotal,
        ]);

        return redirect()->route('order.confirmation', $order->tracking_code);
    }

    public function confirmation(string $code)
    {
        $order = Order::with('items.product')->where('tracking_code', $code)->firstOrFail();
        return view('checkout.confirmation', compact('order'));
    }
}
