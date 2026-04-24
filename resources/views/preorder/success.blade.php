@extends('layouts.app')

@section('title', 'Pré-venda confirmada – Rokid AI Glasses Style')

@section('content')

<section style="min-height:85vh;display:flex;align-items:center;justify-content:center;
    padding:4rem 5%;background:#000;color:#fff;position:relative;overflow:hidden;">

    <div style="position:absolute;inset:0;
        background:radial-gradient(ellipse 70% 50% at 50% 0%,rgba(52,211,153,.12) 0%,transparent 70%);
        pointer-events:none;"></div>

    <div style="position:relative;z-index:1;max-width:560px;width:100%;text-align:center;">

        <div style="width:80px;height:80px;background:rgba(52,211,153,.15);
            border:2px solid rgba(52,211,153,.4);border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            font-size:2.4rem;margin:0 auto 2rem;">🎉</div>

        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;
            letter-spacing:-.02em;margin-bottom:.75rem;line-height:1.1;">
            Você está na lista!
        </h1>
        <p style="color:#aaa;font-size:1rem;line-height:1.7;margin-bottom:2rem;">
            Olá, <strong style="color:#fff;">{{ $preOrder->name }}</strong>!<br>
            Você é o <strong style="color:#a78bfa;">#{{ $position }}º</strong> na fila de pré-venda
            do Rokid AI Glasses Style.
        </p>

        {{-- DETAILS --}}
        <div style="background:#111;border:1px solid rgba(255,255,255,.08);
            border-radius:16px;padding:1.75rem;margin-bottom:1.5rem;text-align:left;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <div style="font-size:.7rem;color:#555;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">Nome</div>
                    <div style="font-weight:600;">{{ $preOrder->name }}</div>
                </div>
                <div>
                    <div style="font-size:.7rem;color:#555;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">E-mail</div>
                    <div style="font-weight:600;word-break:break-all;font-size:.9rem;">{{ $preOrder->email }}</div>
                </div>
                @if($preOrder->phone)
                <div>
                    <div style="font-size:.7rem;color:#555;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">WhatsApp</div>
                    <div style="font-weight:600;">{{ $preOrder->phone }}</div>
                </div>
                @endif
                @if($preOrder->state)
                <div>
                    <div style="font-size:.7rem;color:#555;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">Estado</div>
                    <div style="font-weight:600;">{{ $preOrder->state }}</div>
                </div>
                @endif
            </div>
            <div style="border-top:1px solid rgba(255,255,255,.06);margin-top:1.25rem;padding-top:1.25rem;
                display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
                <span style="font-size:.85rem;color:#666;">Produto reservado</span>
                <span style="font-weight:700;color:#a78bfa;">Rokid AI Glasses Style</span>
            </div>
            <div style="border-top:1px solid rgba(255,255,255,.06);margin-top:1rem;padding-top:1rem;
                display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
                <span style="font-size:.85rem;color:#666;">Previsão de lançamento</span>
                <span style="font-weight:700;color:#fbbf24;">Junho 2026</span>
            </div>
        </div>

        {{-- NEXT STEPS --}}
        <div style="background:rgba(124,106,255,.08);border:1px solid rgba(124,106,255,.2);
            border-radius:12px;padding:1.25rem;margin-bottom:2rem;text-align:left;">
            <div style="font-size:.72rem;font-weight:700;color:#a78bfa;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.75rem;">O que acontece agora</div>
            <div style="display:flex;flex-direction:column;gap:.55rem;font-size:.88rem;color:#aaa;">
                <div>📧 E-mail de confirmação enviado para <strong style="color:#fff;">{{ $preOrder->email }}</strong></div>
                <div>🔔 Você será avisado assim que as vendas abrirem em junho de 2026</div>
                <div>🎁 Clientes da pré-venda têm prioridade de entrega e preço especial</div>
            </div>
        </div>

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('home') }}" class="btn-outline-white">← Ver o produto</a>
            <a href="{{ route('preorder.show') }}" class="btn-white">Indicar um amigo</a>
        </div>

        <p style="margin-top:2rem;font-size:.78rem;color:#555;">
            Dúvidas? <a href="mailto:contato@rokid.com.br" style="color:#a78bfa;">contato@rokid.com.br</a>
        </p>
    </div>
</section>

@endsection
