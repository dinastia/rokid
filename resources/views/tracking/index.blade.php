@extends('layouts.app')

@section('title', 'Rastrear Pedido – Rokid Brasil')

@section('content')
<div style="min-height:70vh; display:flex; align-items:center; justify-content:center; padding:4rem 5%;">
    <div style="max-width:460px; width:100%;">

        <div style="text-align:center; margin-bottom:2.5rem;">
            <div style="font-size:3.5rem; margin-bottom:1rem;">📦</div>
            <h1 style="font-size:2rem; font-weight:800; margin-bottom:.6rem;">Rastrear Pedido</h1>
            <p style="color:var(--muted); font-size:.95rem; line-height:1.6;">
                Informe o código de rastreamento e o e-mail usado na compra para acompanhar seu pedido.
            </p>
        </div>

        @if($errors->any())
        <div class="alert-error" style="margin-bottom:1.5rem;">
            @foreach($errors->all() as $error)
                <p style="margin:.2rem 0;">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        @if(session('error'))
        <div class="alert-error" style="margin-bottom:1.5rem;">
            {{ session('error') }}
        </div>
        @endif

        <div style="background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:2rem;">
            <form action="{{ route('tracking.track') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="tracking_code">Código de Rastreamento</label>
                    <input
                        type="text"
                        id="tracking_code"
                        name="tracking_code"
                        placeholder="RKD-XXXXXXXX"
                        value="{{ old('tracking_code') }}"
                        style="text-transform:uppercase; letter-spacing:.05em;"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="email">E-mail do Pedido</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="seu@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>
                <button type="submit" class="btn-primary" style="width:100%; margin-top:.5rem;">
                    Rastrear Pedido
                </button>
            </form>
        </div>

        <div style="text-align:center; margin-top:1.5rem; font-size:.85rem; color:var(--muted);">
            Ainda não comprou?
            <a href="{{ route('home') }}" style="color:var(--accent2); text-decoration:none; font-weight:600;">Ver produtos</a>
        </div>
    </div>
</div>
@endsection
