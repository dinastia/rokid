@extends('layouts.app')

@section('title', 'Rokid AI Glass – IA no seu campo de visão')

@section('content')

{{-- HERO --}}
<section style="min-height:92vh;display:flex;align-items:center;justify-content:center;text-align:center;background:radial-gradient(ellipse 80% 60% at 50% 0%,rgba(124,106,255,.22) 0%,transparent 70%),var(--bg);padding:6rem 5% 4rem;">
    <div style="max-width:860px;">
        <div style="display:inline-block;background:rgba(124,106,255,.15);border:1px solid rgba(124,106,255,.3);padding:.35rem 1.1rem;border-radius:50px;font-size:.8rem;color:var(--accent2);margin-bottom:2rem;letter-spacing:.04em;">
            ✦ Agora disponível no Brasil · Lançamento 2026
        </div>
        <h1 style="font-size:clamp(3rem,7vw,5.5rem);font-weight:900;line-height:1.05;margin:0 auto 1.5rem;">Rokid AI Glass</h1>
        <p style="font-size:clamp(1.05rem,2.5vw,1.35rem);color:var(--muted);max-width:600px;margin:0 auto 1rem;line-height:1.7;">
            O primeiro óculos com <strong style="color:var(--text)">GPT-4o integrado</strong>.<br>
            IA generativa, realidade aumentada e design de 49g.
        </p>
        <div style="margin:2rem 0 3rem;">
            <div style="font-size:clamp(2rem,4vw,3rem);font-weight:800;color:var(--accent2);">
                R$ {{ number_format($product->price, 2, ',', '.') }}
            </div>
            <div style="color:var(--muted);font-size:.9rem;margin-top:.3rem;">
                ou 12× de R$ {{ number_format($product->price / 12, 2, ',', '.') }} sem juros · Frete grátis
            </div>
        </div>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('checkout.show') }}" class="btn-primary" style="font-size:1.1rem;padding:.9rem 2.5rem;">Comprar Agora →</a>
            <a href="#especificacoes" class="btn-outline">Ver Especificações</a>
        </div>
    </div>
</section>

{{-- PRODUCT SHOWCASE --}}
<section style="background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:6rem 5%;">
    <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;">
        <div style="text-align:center;">
            <div style="background:var(--bg3);border:1px solid var(--border);border-radius:24px;padding:3rem;display:flex;align-items:center;justify-content:center;min-height:300px;">
                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                     style="max-height:260px;max-width:90%;object-fit:contain;"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <div style="display:none;font-size:8rem;line-height:1;">🥽</div>
            </div>
            @if($product->color)
            <div style="margin-top:1rem;font-size:.8rem;color:var(--muted);letter-spacing:.06em;text-transform:uppercase;">
                Cor: <span style="color:var(--accent2);">{{ $product->color }}</span>
            </div>
            @endif
        </div>
        <div>
            <div style="font-size:.78rem;color:var(--accent2);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.75rem;">Assistente de IA Vestível</div>
            <h2 style="font-size:2.2rem;font-weight:800;line-height:1.2;margin-bottom:1.5rem;">{{ $product->name }}</h2>
            <p style="color:var(--muted);line-height:1.8;font-size:1.02rem;margin-bottom:2rem;">{{ $product->description }}</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:2.5rem;">
                @foreach([
                    ['🤖','GPT-4o','Assistente IA integrado'],
                    ['👁️','Micro-OLED','1080p por olho'],
                    ['⚖️','49g','Design ultraleve'],
                    ['📷','12MP','Câmera com visão IA'],
                ] as [$icon,$title,$desc])
                <div style="background:var(--bg3);border:1px solid var(--border);border-radius:12px;padding:1rem;display:flex;align-items:center;gap:.75rem;">
                    <span style="font-size:1.4rem;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700;font-size:.9rem;">{{ $title }}</div>
                        <div style="color:var(--muted);font-size:.76rem;">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('checkout.show') }}" class="btn-primary" style="display:inline-block;">
                Comprar R$ {{ number_format($product->price, 2, ',', '.') }} →
            </a>
        </div>
    </div>
</section>

{{-- AI FEATURES --}}
<section style="padding:6rem 5%;">
    <div class="container">
        <div style="text-align:center;margin-bottom:4rem;">
            <h2 style="font-size:2.2rem;font-weight:800;margin-bottom:.75rem;">IA que trabalha por você</h2>
            <p style="color:var(--muted);max-width:500px;margin:0 auto;">Tudo o que o ChatGPT faz, agora no seu campo de visão — sem tirar o telefone do bolso.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.5rem;">
            @foreach([
                ['🗣️','Responde em tempo real','Fale com o Rokid AI Glass e receba respostas GPT-4o sobrepostas no mundo real.'],
                ['📖','Lê e traduz textos','Aponte para qualquer texto e obtenha tradução instantânea em qualquer idioma.'],
                ['🧭','Navegação AR','Setas de navegação projetadas no mundo real. Sem olhar para o celular.'],
                ['📸','Reconhece objetos','A câmera identifica produtos e monumentos e fornece informações contextuais.'],
                ['🎵','Áudio sem fones','Alto-falantes diretivos emitem som só para você, sem isolar do ambiente.'],
                ['🔔','Notificações visuais','Mensagens e alertas aparecem discretamente no seu campo de visão.'],
            ] as [$icon,$title,$desc])
            <div style="background:var(--bg2);border:1px solid var(--border);border-radius:16px;padding:1.75rem;transition:border-color .25s,transform .25s;"
                 onmouseover="this.style.borderColor='rgba(124,106,255,.5)';this.style.transform='translateY(-3px)'"
                 onmouseout="this.style.borderColor='var(--border)';this.style.transform='translateY(0)'">
                <div style="font-size:2rem;margin-bottom:1rem;">{{ $icon }}</div>
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem;">{{ $title }}</h3>
                <p style="color:var(--muted);font-size:.87rem;line-height:1.6;">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SPECS --}}
@if($product->features)
<section id="especificacoes" style="background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:6rem 5%;">
    <div class="container">
        <div style="text-align:center;margin-bottom:3rem;">
            <h2 style="font-size:2rem;font-weight:800;margin-bottom:.5rem;">Especificações Técnicas</h2>
            <p style="color:var(--muted);">Engenharia de ponta em 49 gramas.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:.75rem;max-width:900px;margin:0 auto;">
            @foreach(explode("\n", $product->features) as $feature)
                @if(trim($feature))
                <div style="display:flex;align-items:flex-start;gap:.75rem;padding:.85rem 1.1rem;background:var(--bg3);border:1px solid var(--border);border-radius:10px;font-size:.92rem;">
                    <span style="color:var(--accent2);font-weight:700;flex-shrink:0;">✓</span>
                    <span>{{ trim(ltrim(trim($feature), '-')) }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA FINAL --}}
<section style="padding:7rem 5%;text-align:center;background:radial-gradient(ellipse 60% 50% at 50% 100%,rgba(124,106,255,.15) 0%,transparent 70%);">
    <div style="max-width:600px;margin:0 auto;">
        <h2 style="font-size:clamp(2rem,5vw,3rem);font-weight:900;margin-bottom:1rem;line-height:1.1;">Pronto para ver o futuro?</h2>
        <p style="color:var(--muted);font-size:1.1rem;margin-bottom:2.5rem;line-height:1.6;">
            Estoque limitado. Frete grátis para todo o Brasil. Parcele em 12× sem juros.
        </p>
        <a href="{{ route('checkout.show') }}" class="btn-primary" style="font-size:1.15rem;padding:1rem 3rem;">
            Comprar Rokid AI Glass →
        </a>
        <div style="margin-top:1.5rem;display:flex;gap:2rem;justify-content:center;flex-wrap:wrap;color:var(--muted);font-size:.85rem;">
            <span>🚚 Frete grátis</span>
            <span>🔒 Pagamento seguro</span>
            <span>🔄 30 dias para devolução</span>
            <span>📦 Rastreamento em tempo real</span>
        </div>
    </div>
</section>

@endsection
