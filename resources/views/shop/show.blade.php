@extends('layouts.app')

@section('title', $product->name . ' – Rokid Brasil')
@section('description', Str::limit($product->description, 160))

@section('content')
<div class="container" style="padding-top:4rem; padding-bottom:5rem;">

    <a href="{{ route('home') }}" style="color:var(--muted); font-size:.88rem; display:inline-flex; align-items:center; gap:.4rem; margin-bottom:2.5rem;">
        ← Voltar aos produtos
    </a>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:start;">

        {{-- Image --}}
        <div style="background:var(--bg2); border:1px solid var(--border); border-radius:20px; padding:3rem;
                    display:flex; align-items:center; justify-content:center; min-height:360px;">
            <img src="{{ $product->image }}" alt="{{ $product->name }}"
                 style="max-width:100%; max-height:320px; object-fit:contain;"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
            <div style="display:none; flex-direction:column; align-items:center; gap:1rem; color:var(--muted);">
                <span style="font-size:5rem;">🥽</span>
                <span>{{ $product->name }}</span>
            </div>
        </div>

        {{-- Info --}}
        <div>
            @if($product->color)
            <div style="font-size:.75rem; color:var(--accent2); text-transform:uppercase; letter-spacing:.08em; margin-bottom:.5rem;">
                {{ $product->color }}
            </div>
            @endif

            <h1 style="font-size:2.2rem; font-weight:800; line-height:1.2; margin-bottom:1rem;">{{ $product->name }}</h1>

            <p style="color:var(--muted); margin-bottom:1.5rem; line-height:1.7;">{{ $product->description }}</p>

            <div style="font-size:2rem; font-weight:800; color:var(--accent2); margin-bottom:.4rem;">
                R$ {{ number_format($product->price, 2, ',', '.') }}
            </div>
            <div style="color:var(--muted); font-size:.85rem; margin-bottom:2rem;">
                ou 12x de R$ {{ number_format($product->price / 12, 2, ',', '.') }} sem juros no cartão
            </div>

            @if($product->stock > 0)
            <a href="{{ route('checkout.show', ['product' => $product->slug]) }}" class="btn-primary" style="width:100%; text-align:center; display:block; margin-bottom:1rem;">
                Comprar Agora
            </a>
            <div style="color:#6ee7b7; font-size:.85rem; display:flex; align-items:center; gap:.4rem;">
                <span>●</span> {{ $product->stock }} unidades em estoque · envio em até 2 dias úteis
            </div>
            @else
            <div class="btn-primary" style="opacity:.4; cursor:not-allowed; text-align:center;">Esgotado</div>
            @endif
        </div>
    </div>

    {{-- Features --}}
    @if($product->features)
    <div style="margin-top:4rem; background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:2.5rem;">
        <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:1.5rem;">Especificações</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:.75rem;">
            @foreach(explode("\n", $product->features) as $feature)
                @if(trim($feature))
                <div style="display:flex; align-items:flex-start; gap:.6rem; color:var(--muted); font-size:.9rem; padding:.6rem .8rem; background:var(--bg3); border-radius:8px;">
                    <span style="color:var(--accent2); flex-shrink:0;">✓</span>
                    {{ ltrim(trim($feature), '-') }}
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
