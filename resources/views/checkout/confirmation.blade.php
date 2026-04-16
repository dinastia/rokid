@extends('layouts.app')

@section('title', 'Pedido Confirmado – Rokid Brasil')

@section('content')
<div style="min-height:70vh; display:flex; align-items:center; justify-content:center; padding:4rem 5%;">
    <div style="max-width:600px; width:100%; text-align:center;">

        <div style="font-size:4rem; margin-bottom:1rem;">✅</div>
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:.75rem;">Pedido Confirmado!</h1>
        <p style="color:var(--muted); margin-bottom:2.5rem;">
            Obrigado, <strong style="color:var(--text)">{{ $order->customer_name }}</strong>!<br>
            Seu pedido foi recebido e está sendo processado. Você receberá atualizações em <strong style="color:var(--text)">{{ $order->customer_email }}</strong>.
        </p>

        <div style="background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:2rem; margin-bottom:2rem; text-align:left;">
            <div style="text-align:center; margin-bottom:1.5rem;">
                <div style="font-size:.8rem; color:var(--muted); margin-bottom:.4rem;">Código de Rastreamento</div>
                <div style="font-size:1.8rem; font-weight:800; letter-spacing:.1em; color:var(--accent2);">
                    {{ $order->tracking_code }}
                </div>
                <div style="font-size:.78rem; color:var(--muted); margin-top:.3rem;">Guarde este código para rastrear seu pedido</div>
            </div>

            <hr style="border:none; border-top:1px solid var(--border); margin:1.5rem 0;">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; font-size:.9rem;">
                @foreach([
                    ['Status', $order->status_label],
                    ['Pagamento', match($order->payment_method){ 'pix'=>'Pix','boleto'=>'Boleto Bancário',default=>'Cartão de Crédito' }],
                    ['Entrega', $order->shipping_city . ' – ' . $order->shipping_state],
                    ['Total', 'R$ ' . number_format($order->total, 2, ',', '.')],
                ] as [$label, $value])
                <div>
                    <div style="color:var(--muted); font-size:.75rem; margin-bottom:.2rem;">{{ $label }}</div>
                    <div style="font-weight:600;">{{ $value }}</div>
                </div>
                @endforeach
            </div>

            <hr style="border:none; border-top:1px solid var(--border); margin:1.5rem 0;">

            <h3 style="font-size:.9rem; font-weight:700; margin-bottom:1rem;">Itens do Pedido</h3>
            @foreach($order->items as $item)
            <div style="display:flex; justify-content:space-between; font-size:.9rem; padding:.5rem 0; border-bottom:1px solid var(--border);">
                <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span style="color:var(--accent2);">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
            </div>
            @endforeach
            @if($order->shipping_cost > 0)
            <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:.5rem 0; color:var(--muted);">
                <span>Frete</span>
                <span>R$ {{ number_format($order->shipping_cost, 2, ',', '.') }}</span>
            </div>
            @else
            <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:.5rem 0; color:#6ee7b7;">
                <span>Frete</span>
                <span>Grátis</span>
            </div>
            @endif
            <div style="display:flex; justify-content:space-between; font-size:1rem; font-weight:700; padding:.75rem 0 0; color:var(--accent2);">
                <span>Total</span>
                <span>R$ {{ number_format($order->total, 2, ',', '.') }}</span>
            </div>
        </div>

        <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('tracking.index') }}" class="btn-primary">Rastrear Pedido</a>
            <a href="{{ route('home') }}" class="btn-outline">Continuar Comprando</a>
        </div>
    </div>
</div>
@endsection
