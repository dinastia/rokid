<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string',
            'email'         => 'required|email',
        ]);

        $order = Order::with('items.product')
            ->where('tracking_code', strtoupper(trim($request->tracking_code)))
            ->where('customer_email', $request->email)
            ->first();

        if (!$order) {
            return back()->withErrors(['tracking_code' => 'Pedido não encontrado. Verifique o código e o e-mail.'])->withInput();
        }

        return view('tracking.result', compact('order'));
    }
}
