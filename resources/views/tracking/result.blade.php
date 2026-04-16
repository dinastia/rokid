@extends('layouts.app')

@section('title', 'Pedido {{ $order->tracking_code }} – Rokid Brasil')

@section('content')
<div style="max-width:700px; margin:0 auto; padding:4rem 5%;">

    {{-- Header --}}
    <div style="text-align:center; margin-bottom:3rem;">
        <h1 style="font-size:1.8rem; font-weight:800; margin-bottom:.4rem;">Status do Pedido</h1>
        <div style="font-size:1.3rem; font-weight:700; letter-spacing:.08em; color:var(--accent2);">
            {{ $order->tracking_code }}
        </div>
    </div>

    {{-- Status Timeline --}}
    @php
        $steps = [
            'pending'    => ['Aguardando', '⏳'],
            'confirmed'  => ['Confirmado',  '✅'],
            'processing' => ['Preparando',  '🔧'],
            'shipped'    => ['Enviado',     '🚚'],
            'delivered'  => ['Entregue',    '🎉'],
        ];
        $allStatuses = array_keys($steps);
        $currentIndex = array_search($order->status, $allStatuses);
    @endphp

    <div style="background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:2rem; margin-bottom:2rem;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; position:relative;">
            {{-- Connector line --}}
            <div style="
                position:absolute; top:1.4rem; left:5%; right:5%; height:2px;
                background:var(--border); z-index:0;
            "></div>
            <div style="
                position:absolute; top:1.4rem; left:5%;
                width:{{ max(0, ($currentIndex / (count($steps)-1)) * 90) }}%;
                height:2px; background:var(--accent2); z-index:1; transition:width .6s;
            "></div>

            @foreach($steps as $status => [$label, $icon])
            @php $idx = array_search($status, $allStatuses); @endphp
            <div style="flex:1; text-align:center; position:relative; z-index:2;">
                <div style="
                    width:2.8rem; height:2.8rem; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    margin:0 auto .6rem;
                    font-size:1.1rem;
                    background:{{ $idx <= $currentIndex ? 'var(--accent2)' : 'var(--bg)' }};
                    border:2px solid {{ $idx <= $currentIndex ? 'var(--accent2)' : 'var(--border)' }};
                    color:{{ $idx <= $currentIndex ? '#000' : 'var(--muted)' }};
                    transition:all .4s;
                ">{{ $icon }}</div>
                <div style="font-size:.72rem; color:{{ $idx <= $currentIndex ? 'var(--text)' : 'var(--muted)' }}; font-weight:{{ $idx === $currentIndex ? '700' : '400' }};">
                    {{ $label }}
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align:center; margin-top:1.8rem;">
            <span style="
                background:{{ $order->status_color }}22;
                color:{{ $order->status_color }};
                border:1px solid {{ $order->status_color }}44;
                border-radius:20px; padding:.35rem 1.2rem; font-size:.85rem; font-weight:600;
            ">{{ $order->status_label }}</span>
        </div>
    </div>

    {{-- Order Details Grid --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
        @foreach([
            ['Cliente', $order->customer_name],
            ['E-mail', $order->customer_email],
            ['Telefone', $order->customer_phone ?: '—'],
            ['Pagamento', match($order->payment_method){ 'pix'=>'Pix','boleto'=>'Boleto Bancário',default=>'Cartão de Crédito' }],
            ['Endereço', $order->shipping_address . ', ' . $order->shipping_city],
            ['CEP', $order->shipping_zip . ' – ' . $order->shipping_state],
        ] as [$label, $value])
        <div style="background:var(--bg2); border:1px solid var(--border); border-radius:10px; padding:1rem;">
            <div style="font-size:.72rem; color:var(--muted); margin-bottom:.3rem;">{{ $label }}</div>
            <div style="font-size:.9rem; font-weight:600; word-break:break-all;">{{ $value }}</div>
        </div>
        @endforeach
    </div>

    {{-- Items --}}
    <div style="background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:1.5rem; margin-bottom:2rem;">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Itens do Pedido</h3>
        @foreach($order->items as $item)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 0; border-bottom:1px solid var(--border);">
            <div>
                <div style="font-size:.9rem; font-weight:600;">{{ $item->product_name }}</div>
                <div style="font-size:.78rem; color:var(--muted);">{{ $item->quantity }}× – R$ {{ number_format($item->unit_price, 2, ',', '.') }} cada</div>
            </div>
            <div style="font-size:.95rem; font-weight:700; color:var(--accent2);">
                R$ {{ number_format($item->subtotal, 2, ',', '.') }}
            </div>
        </div>
        @endforeach

        <div style="margin-top:1rem; padding-top:.8rem;">
            @if($order->shipping_cost > 0)
            <div style="display:flex; justify-content:space-between; font-size:.85rem; color:var(--muted); margin-bottom:.4rem;">
                <span>Frete</span><span>R$ {{ number_format($order->shipping_cost, 2, ',', '.') }}</span>
            </div>
            @else
            <div style="display:flex; justify-content:space-between; font-size:.85rem; color:#6ee7b7; margin-bottom:.4rem;">
                <span>Frete</span><span>Grátis</span>
            </div>
            @endif
            <div style="display:flex; justify-content:space-between; font-size:1.05rem; font-weight:800; color:var(--accent2);">
                <span>Total</span><span>R$ {{ number_format($order->total, 2, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
        <a href="{{ route('tracking.index') }}" class="btn-outline">Rastrear Outro Pedido</a>
        <a href="{{ route('home') }}" class="btn-primary">Ver Produtos</a>
    </div>
</div>
@endsection
