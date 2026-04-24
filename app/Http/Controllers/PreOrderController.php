<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreOrder;
use App\Models\Product;

class PreOrderController extends Controller
{
    public function show()
    {
        $product = Product::where('active', true)->firstOrFail();
        $total   = PreOrder::count();

        return view('preorder.index', compact('product', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:pre_orders,email',
            'phone' => 'nullable|string|max:30',
            'state' => 'nullable|string|size:2',
            'notes' => 'nullable|string|max:500',
        ], [
            'email.unique' => 'Este e-mail já está registrado na pré-venda.',
        ]);

        $preOrder = PreOrder::create([
            ...$validated,
            'token' => PreOrder::generateToken(),
        ]);

        return redirect()->route('preorder.success', $preOrder->token);
    }

    public function success(string $token)
    {
        $preOrder = PreOrder::where('token', $token)->firstOrFail();
        $position = PreOrder::where('id', '<=', $preOrder->id)->count();

        return view('preorder.success', compact('preOrder', 'position'));
    }
}
