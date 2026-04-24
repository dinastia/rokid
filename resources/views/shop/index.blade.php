@extends('layouts.app')

@section('title', 'Rokid AI Glasses Style – Primeiro Óculos de IA com ChatGPT & Gemini')
@section('description', 'O primeiro óculos de IA do mundo com ChatGPT e Gemini integrados. Ultraleve, câmera 12MP, bateria 12h. Pré-venda aberta para o Brasil.')

@push('styles')
<style>
/* ── HERO ─────────────────────────────────────── */
.hero {
    background: #000;
    color: #fff;
    text-align: center;
    padding: 6rem 5% 0;
    overflow: hidden;
    position: relative;
}
.hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 55% at 50% 0%, rgba(124,106,255,.28) 0%, transparent 65%);
    pointer-events: none;
}
.hero-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    border: 1px solid rgba(251,191,36,.5);
    background: rgba(251,191,36,.08);
    color: #fbbf24; padding: .3rem 1rem; border-radius: 100px;
    font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    margin-bottom: 2rem;
}
.hero h1 {
    font-size: clamp(2.6rem, 6.5vw, 5.5rem);
    font-weight: 900; line-height: 1.05; letter-spacing: -.02em;
    margin: 0 auto 1.25rem; max-width: 820px;
}
.hero h1 em { font-style: normal; color: var(--accent2); }
.hero-sub {
    color: #aaa; font-size: clamp(.95rem, 2vw, 1.15rem);
    max-width: 540px; margin: 0 auto 1rem; line-height: 1.7;
}
.hero-price {
    font-size: clamp(1.6rem, 3.5vw, 2.4rem);
    font-weight: 800; color: #fff; margin-bottom: .3rem;
}
.hero-price-sub { color: #777; font-size: .88rem; margin-bottom: 2.5rem; }
.hero-ctas { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 4rem; }
.hero-image-wrap {
    max-width: 780px; margin: 0 auto;
    background: linear-gradient(to top, rgba(124,106,255,.12), transparent);
    border-radius: 24px 24px 0 0;
    padding: 2.5rem 2.5rem 0;
    border: 1px solid rgba(255,255,255,.08); border-bottom: none;
    display: flex; align-items: flex-end; justify-content: center;
    min-height: 300px;
}
.hero-image-wrap img { max-height: 320px; max-width: 100%; object-fit: contain; display: block; }
.hero-emoji-fallback { font-size: 9rem; line-height: 1; padding-bottom: 2rem; }

/* ── FEATURE BAR ─────────────────────────────── */
.feature-bar {
    background: #fff;
    border-bottom: 1px solid #e8e8e8;
}
.feature-bar-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 5%;
    display: grid; grid-template-columns: repeat(5, 1fr);
}
.feature-bar-item {
    padding: 2.2rem 1.2rem;
    border-right: 1px solid #e8e8e8;
    text-align: center;
}
.feature-bar-item:last-child { border-right: none; }
.feature-bar-icon { font-size: 1.6rem; margin-bottom: .6rem; }
.feature-bar-title { font-weight: 800; font-size: .95rem; margin-bottom: .25rem; color: #000; }
.feature-bar-desc { font-size: .78rem; color: #999; line-height: 1.4; }

/* ── COMFORT SECTION ─────────────────────────── */
.comfort-section {
    background: #fff;
    padding: 7rem 5%;
    border-bottom: 1px solid #e8e8e8;
}
.comfort-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr; gap: 6rem; align-items: center;
}
.comfort-big-num {
    font-size: clamp(4rem, 10vw, 8rem);
    font-weight: 900; line-height: 1; letter-spacing: -.04em;
    color: #000; margin-bottom: .5rem;
}
.comfort-big-num span { font-size: .35em; font-weight: 400; color: #999; letter-spacing: 0; vertical-align: super; }
.comfort-h2 {
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    font-weight: 900; line-height: 1.1; letter-spacing: -.02em;
    margin-bottom: 1rem;
}
.comfort-body { color: #666; line-height: 1.8; font-size: .97rem; margin-bottom: 2.5rem; }
.spec-tags { display: flex; flex-wrap: wrap; gap: .6rem; }
.spec-tag {
    background: #f5f5f5; border: 1px solid #e8e8e8;
    border-radius: 100px; padding: .4rem 1rem;
    font-size: .78rem; font-weight: 600; color: #333;
}
.comfort-image {
    background: #f5f5f5; border-radius: 24px;
    display: flex; align-items: center; justify-content: center;
    min-height: 380px; font-size: 7rem; overflow: hidden;
    position: relative;
}
.comfort-image img { max-height: 380px; max-width: 90%; object-fit: contain; }

/* ── AI INNOVATIONS ───────────────────────────── */
.innovations {
    background: #000; color: #fff;
    padding: 7rem 5%;
}
.innovations-header {
    text-align: center; max-width: 700px; margin: 0 auto 4rem;
}
.innovations-header h2 {
    font-size: clamp(2rem, 4.5vw, 3.5rem);
    font-weight: 900; line-height: 1.1; letter-spacing: -.02em;
    margin-bottom: .75rem;
}
.innovations-header p { color: #888; font-size: 1rem; }
.innovations-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;
}
.inno-card {
    border-radius: 20px; padding: 2.5rem;
    position: relative; overflow: hidden; min-height: 260px;
    display: flex; flex-direction: column; justify-content: flex-end;
    border: 1px solid rgba(255,255,255,.08);
}
.inno-card-bg1 { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
.inno-card-bg2 { background: linear-gradient(135deg, #0d0d0d 0%, #1a0533 50%, #3d1a78 100%); }
.inno-card-bg3 { background: linear-gradient(135deg, #0d1a0d 0%, #0a2e0a 50%, #155215 100%); }
.inno-card-bg4 { background: linear-gradient(135deg, #1a0d00 0%, #2e1a00 50%, #5c3300 100%); }
.inno-card-icon { font-size: 2.8rem; margin-bottom: auto; margin-bottom: 1.5rem; }
.inno-card-num {
    font-size: 3.5rem; font-weight: 900; line-height: 1;
    letter-spacing: -.04em; color: rgba(255,255,255,.15);
    position: absolute; top: 1.5rem; right: 1.5rem;
}
.inno-card h3 { font-size: 1.25rem; font-weight: 800; margin-bottom: .5rem; }
.inno-card p { color: #aaa; font-size: .88rem; line-height: 1.6; }

/* ── AI FEATURES ──────────────────────────────── */
.ai-features { background: #fff; padding: 7rem 5%; border-top: 1px solid #e8e8e8; }
.ai-features-header { text-align: center; max-width: 700px; margin: 0 auto 3.5rem; }
.ai-features-header h2 {
    font-size: clamp(1.8rem, 4vw, 3rem);
    font-weight: 900; line-height: 1.1; letter-spacing: -.02em; margin-bottom: .6rem;
}
.ai-features-header p { color: #777; font-size: 1rem; }
.ai-features-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;
}
.ai-card {
    background: #f8f8f8; border: 1px solid #ebebeb;
    border-radius: 16px; padding: 1.75rem 1.5rem;
    transition: border-color .2s, transform .2s;
}
.ai-card:hover { border-color: #ccc; transform: translateY(-3px); }
.ai-card-icon { font-size: 2rem; margin-bottom: 1rem; }
.ai-card h3 { font-size: .95rem; font-weight: 800; margin-bottom: .4rem; color: #000; }
.ai-card p { font-size: .82rem; color: #777; line-height: 1.6; }

/* ── CAMERA ───────────────────────────────────── */
.camera-section { background: #000; color: #fff; padding: 7rem 5%; }
.camera-inner { max-width: 1200px; margin: 0 auto; }
.camera-top {
    display: grid; grid-template-columns: 1fr 1fr; gap: 5rem;
    align-items: center; margin-bottom: 5rem;
}
.camera-specs { display: flex; gap: 2rem; flex-wrap: wrap; margin-top: 2rem; }
.camera-spec-item { text-align: center; }
.camera-spec-val { font-size: 2rem; font-weight: 900; color: #fff; }
.camera-spec-label { font-size: .75rem; color: #666; text-transform: uppercase; letter-spacing: .06em; }
.camera-image {
    background: #111; border-radius: 20px;
    min-height: 300px; display: flex; align-items: center; justify-content: center;
    font-size: 6rem; border: 1px solid rgba(255,255,255,.06);
}
.camera-image img { max-height: 300px; max-width: 90%; object-fit: contain; border-radius: 20px; }
.camera-gallery {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
}
.camera-thumb {
    background: #111; border-radius: 12px;
    aspect-ratio: 3/4; display: flex; align-items: center; justify-content: center;
    font-size: 3rem; border: 1px solid rgba(255,255,255,.06);
    overflow: hidden;
}
.camera-thumb img { width: 100%; height: 100%; object-fit: cover; }

/* ── CONTROLS ─────────────────────────────────── */
.controls-section { background: #fff; padding: 7rem 5%; border-top: 1px solid #e8e8e8; }
.controls-header { text-align: center; max-width: 700px; margin: 0 auto 3.5rem; }
.controls-header h2 {
    font-size: clamp(1.8rem, 4vw, 3rem);
    font-weight: 900; letter-spacing: -.02em; margin-bottom: .6rem;
}
.controls-header p { color: #777; }
.controls-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem;
}
.control-card {
    border: 1px solid #e8e8e8; border-radius: 16px; padding: 2rem 1.5rem; text-align: center;
    transition: border-color .2s, transform .2s;
}
.control-card:hover { border-color: #000; transform: translateY(-3px); }
.control-icon { font-size: 2.2rem; margin-bottom: 1rem; }
.control-card h3 { font-size: .9rem; font-weight: 800; margin-bottom: .4rem; }
.control-card p { font-size: .8rem; color: #888; line-height: 1.5; }

/* ── AUDIO ────────────────────────────────────── */
.audio-section {
    background: #f5f5f5; padding: 7rem 5%;
    border-top: 1px solid #e8e8e8; border-bottom: 1px solid #e8e8e8;
}
.audio-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr; gap: 6rem; align-items: center;
}
.audio-image {
    background: #e8e8e8; border-radius: 24px;
    min-height: 340px; display: flex; align-items: center; justify-content: center;
    font-size: 7rem; overflow: hidden;
}
.audio-image img { max-height: 340px; max-width: 90%; object-fit: contain; }
.audio-h2 {
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    font-weight: 900; line-height: 1.1; letter-spacing: -.02em; margin-bottom: 1rem;
}
.audio-body { color: #666; font-size: .97rem; line-height: 1.8; margin-bottom: 1.5rem; }
.audio-stat {
    display: flex; gap: .75rem; align-items: flex-start;
    padding: 1.25rem; background: #fff; border-radius: 12px;
    border: 1px solid #e8e8e8; margin-bottom: .75rem;
}
.audio-stat-icon { font-size: 1.5rem; flex-shrink: 0; }
.audio-stat h4 { font-size: .9rem; font-weight: 700; margin-bottom: .2rem; }
.audio-stat p { font-size: .8rem; color: #888; }

/* ── BATTERY ──────────────────────────────────── */
.battery-section { background: #000; color: #fff; padding: 7rem 5%; }
.battery-inner { max-width: 1200px; margin: 0 auto; }
.battery-header { margin-bottom: 4rem; }
.battery-big {
    font-size: clamp(3rem, 8vw, 7rem); font-weight: 900;
    letter-spacing: -.04em; line-height: 1;
    margin-bottom: .5rem;
}
.battery-big span { color: var(--accent2); }
.battery-sub-h2 {
    font-size: clamp(1.3rem, 3vw, 2rem); font-weight: 800;
    line-height: 1.2; color: #ddd; margin-bottom: .75rem;
}
.battery-note { color: #666; font-size: .85rem; max-width: 560px; }
.battery-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;
}
.battery-card {
    background: #111; border: 1px solid rgba(255,255,255,.08);
    border-radius: 16px; padding: 1.75rem 1.5rem;
}
.battery-card-val { font-size: 2rem; font-weight: 900; color: #fff; margin-bottom: .25rem; }
.battery-card-mode { font-size: .8rem; color: #888; line-height: 1.4; }

/* ── PRE-ORDER CTA ────────────────────────────── */
.cta-section {
    background: #000; color: #fff;
    padding: 8rem 5%;
    text-align: center;
    border-top: 1px solid rgba(255,255,255,.06);
    position: relative; overflow: hidden;
}
.cta-section::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 70% 60% at 50% 100%, rgba(124,106,255,.22) 0%, transparent 70%);
    pointer-events: none;
}
.cta-section h2 {
    font-size: clamp(2.2rem, 5.5vw, 4.5rem);
    font-weight: 900; line-height: 1.05; letter-spacing: -.02em;
    margin-bottom: 1rem; max-width: 800px; margin-left: auto; margin-right: auto;
}
.cta-section p { color: #888; font-size: 1.05rem; max-width: 500px; margin: 0 auto 2.5rem; line-height: 1.7; }
.cta-trust {
    margin-top: 2rem;
    display: flex; gap: 2rem; justify-content: center; flex-wrap: wrap;
    color: #666; font-size: .82rem;
}

/* ── RESPONSIVE ───────────────────────────────── */
@media (max-width: 900px) {
    .feature-bar-inner { grid-template-columns: repeat(3, 1fr); }
    .feature-bar-item:nth-child(3) { border-right: none; }
    .feature-bar-item:nth-child(4),
    .feature-bar-item:nth-child(5) { border-right: none; }
    .comfort-grid, .camera-top, .audio-grid { grid-template-columns: 1fr; gap: 3rem; }
    .innovations-grid { grid-template-columns: 1fr; }
    .camera-gallery { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .feature-bar-inner { grid-template-columns: repeat(2, 1fr); }
    .feature-bar-item:nth-child(2n) { border-right: none; }
    .camera-gallery { grid-template-columns: repeat(2, 1fr); }
    .hero h1 { font-size: 2.4rem; }
}
</style>
@endpush

@section('content')

{{-- ── HERO ─────────────────────────────────────── --}}
<section class="hero">
    <div style="position:relative;z-index:1;">
        <div class="hero-badge">⏳ Pré-venda · Lançamento Junho 2026</div>

        <h1>Primeiro Óculos de IA com <em>ChatGPT & Gemini</em></h1>

        <p class="hero-sub">
            IA generativa no seu campo de visão. Ultraleve, câmera 12MP e bateria para o dia inteiro.
        </p>

        <div class="hero-price">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
        <div class="hero-price-sub">ou 12× de R$ {{ number_format($product->price / 12, 2, ',', '.') }} sem juros · Frete grátis</div>

        <div class="hero-ctas">
            <a href="{{ route('preorder.show') }}" class="btn-white">Garantir Pré-venda →</a>
            <a href="#especificacoes" class="btn-outline-white">Ver Especificações</a>
        </div>

        <div class="hero-image-wrap">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="hero-emoji-fallback" style="display:none">🥽</div>
            @else
                <div class="hero-emoji-fallback">🥽</div>
            @endif
        </div>
    </div>
</section>

{{-- ── FEATURE BAR ──────────────────────────────── --}}
<section class="feature-bar">
    <div class="feature-bar-inner">
        @foreach([
            ['⚖️', '38.5g', 'Ultraleve para o dia todo'],
            ['🔬', 'Lentes Personalizadas', 'Prescrição e fotossensível'],
            ['🤖', 'ChatGPT & Gemini', 'IA generativa integrada'],
            ['📷', 'Câmera 12MP', 'Gravação em primeira pessoa'],
            ['🔋', 'Bateria 12h', 'Uso contínuo de AI e áudio'],
        ] as [$icon, $title, $desc])
        <div class="feature-bar-item">
            <div class="feature-bar-icon">{{ $icon }}</div>
            <div class="feature-bar-title">{{ $title }}</div>
            <div class="feature-bar-desc">{{ $desc }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- ── COMFORT ───────────────────────────────────── --}}
<section class="comfort-section">
    <div class="comfort-grid">
        <div>
            <div class="label-tag" style="color:#7c6aff;">Conforto & Design</div>
            <div class="comfort-big-num">38.5<span>g</span></div>
            <h2 class="comfort-h2">Ultra-Leve,<br>Ultra-Flexível</h2>
            <p class="comfort-body">
                Armação TR90 biocompatível com dobradiças em liga de titânio. Distribuição de peso equilibrada e almofadas nasais de silicone proporcionam conforto mesmo após horas de uso contínuo.
            </p>
            <div class="spec-tags">
                @foreach(['Design D-Shape', 'Armação TR90', 'Dobradiças de Titânio', 'Almofadas Nasais', 'Hastes Ergonômicas', 'Sem pressão nos ouvidos'] as $tag)
                <span class="spec-tag">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
        <div class="comfort-image">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <div style="display:none;font-size:7rem;">🥽</div>
            @else
                <span style="font-size:7rem;">🥽</span>
            @endif
        </div>
    </div>
</section>

{{-- ── AI INNOVATIONS ────────────────────────────── --}}
<section class="innovations">
    <div class="innovations-header">
        <div class="label-tag" style="color:#a78bfa;margin-bottom:.75rem;">Inovações</div>
        <h2>Definindo um Novo Padrão para Óculos de IA</h2>
        <p>Quatro avanços inéditos que nenhum outro óculos de IA oferece.</p>
    </div>

    <div class="innovations-grid">
        <div class="inno-card inno-card-bg1">
            <div class="inno-card-num">01</div>
            <div class="inno-card-icon">🌍</div>
            <h3>Primeiro Óculos de IA Globalmente Utilizável</h3>
            <p>Funciona em redes móveis e Wi-Fi de qualquer país, sem configurações adicionais.</p>
        </div>
        <div class="inno-card inno-card-bg2">
            <div class="inno-card-num">02</div>
            <div class="inno-card-icon">🗣️</div>
            <h3>Interação por Voz em 12 Idiomas</h3>
            <p>Português, inglês, japonês, alemão, espanhol, francês, coreano, italiano e mais — em tempo real.</p>
        </div>
        <div class="inno-card inno-card-bg3">
            <div class="inno-card-num">03</div>
            <div class="inno-card-icon">⚡</div>
            <h3>AI Shortcuts: Elegante & Eficiente</h3>
            <p>Dois toques no óculos ativam a IA instantaneamente. Gesto de cabeça para aceitar ou rejeitar chamadas.</p>
        </div>
        <div class="inno-card inno-card-bg4">
            <div class="inno-card-num">04</div>
            <div class="inno-card-icon">🧠</div>
            <h3>ChatGPT 5 + Gemini: Ecossistema Aberto</h3>
            <p>Escolha o modelo de IA da sua preferência. Compatível com os mais avançados modelos de linguagem disponíveis.</p>
        </div>
    </div>
</section>

{{-- ── AI FEATURES ───────────────────────────────── --}}
<section class="ai-features">
    <div class="ai-features-header">
        <div class="label-tag" style="color:#7c6aff;">Hi Rokid</div>
        <h2>IA Ilimitada.<br>Ecossistema Aberto.</h2>
        <p>Tudo o que o ChatGPT faz — agora no seu campo de visão, sem tirar o celular do bolso.</p>
    </div>
    <div class="ai-features-grid">
        @foreach([
            ['🗣️', 'Assistente IA', 'Pergunte qualquer coisa e receba respostas imediatas com ChatGPT 5 e Gemini.'],
            ['📖', 'Tradução em Tempo Real', 'Converse naturalmente em qualquer idioma. Tradução instantânea no campo de visão.'],
            ['🧭', 'Navegação AR', 'Direções passo a passo sobrepostas no mundo real. Sem olhar para o celular.'],
            ['📸', 'Reconhecimento Visual', 'A câmera identifica objetos, textos e monumentos com feedback em tempo real.'],
            ['📝', 'Notas de Reunião por IA', 'A IA captura o que foi dito e transforma em resumos compartilháveis automaticamente.'],
        ] as [$icon, $title, $desc])
        <div class="ai-card">
            <div class="ai-card-icon">{{ $icon }}</div>
            <h3>{{ $title }}</h3>
            <p>{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ── CAMERA ────────────────────────────────────── --}}
<section class="camera-section">
    <div class="camera-inner">
        <div class="camera-top">
            <div>
                <div class="label-tag" style="color:#a78bfa;">Câmera</div>
                <h2 style="font-size:clamp(2rem,5vw,4rem);font-weight:900;line-height:1.05;letter-spacing:-.03em;margin-bottom:1rem;">
                    12MP — Filmagem<br>em Primeira Pessoa
                </h2>
                <p style="color:#888;font-size:.97rem;line-height:1.8;margin-bottom:1.5rem;">
                    Com uma câmera de 12MP na altura dos olhos, você filma do seu ponto de vista — vlogs, tutoriais e memórias, sem usar as mãos.
                </p>
                <div class="camera-specs">
                    @foreach([
                        ['4K', 'Fotos'],
                        ['3K 30fps', 'Vídeo'],
                        ['9:16', 'Formato nativo'],
                        ['3:4', 'Alternativo'],
                    ] as [$val, $label])
                    <div class="camera-spec-item">
                        <div class="camera-spec-val">{{ $val }}</div>
                        <div class="camera-spec-label">{{ $label }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="camera-image">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="Câmera {{ $product->name }}"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                    <span style="display:none;font-size:6rem;">📷</span>
                @else
                    <span style="font-size:6rem;">📷</span>
                @endif
            </div>
        </div>

        <div style="text-align:center;margin-bottom:2rem;">
            <h3 style="font-size:1.5rem;font-weight:800;margin-bottom:.4rem;">Capture Seus Melhores Momentos</h3>
            <p style="color:#666;font-size:.9rem;">Exemplos de fotos capturadas com o Rokid AI Glasses Style</p>
        </div>
        <div class="camera-gallery">
            @foreach([1,2,3,4] as $n)
            <div class="camera-thumb">
                <img src="/images/camera-{{ $n }}.webp" alt="Foto capturada com Rokid AI Glasses Style {{ $n }}">
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CONTROLS ──────────────────────────────────── --}}
<section class="controls-section">
    <div class="controls-header">
        <div class="label-tag" style="color:#7c6aff;">Controles</div>
        <h2>Você no Controle,<br>sem Esforço</h2>
        <p style="color:#777;">Interações que parecem naturais desde o primeiro uso.</p>
    </div>
    <div class="controls-grid">
        @foreach([
            ['🤝', 'Gesto de Cabeça', 'Acene para atender, balance para rejeitar chamadas.'],
            ['📱', 'App Hi Rokid', 'Pareamento via Bluetooth com configuração fácil pelo app.'],
            ['✌️', 'AI Shortcut por Toque', 'Dois dedos para ativar a IA e perguntar qualquer coisa.'],
            ['📸', 'Captura por Botão', 'Um clique para foto, pressão longa para alternar entre vídeo e áudio.'],
            ['🔴', 'Indicador de Privacidade', 'Luz indicadora avisa quando a câmera está gravando.'],
        ] as [$icon, $title, $desc])
        <div class="control-card">
            <div class="control-icon">{{ $icon }}</div>
            <h3>{{ $title }}</h3>
            <p>{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ── AUDIO ─────────────────────────────────────── --}}
<section class="audio-section">
    <div class="audio-grid">
        <div class="audio-image">
            @if($product->image)
                <img src="{{ $product->image }}" alt="Áudio {{ $product->name }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <span style="display:none;font-size:7rem;">🎵</span>
            @else
                <span style="font-size:7rem;">🎵</span>
            @endif
        </div>
        <div>
            <div class="label-tag" style="color:#7c6aff;">Áudio</div>
            <h2 class="audio-h2">Chamadas Privadas,<br>Sem Usar as Mãos</h2>
            <p class="audio-body">
                Atenda ligações diretamente nos óculos com áudio aberto projetado para privacidade. Fale e ouça sem isolar do ambiente ao redor.
            </p>
            <div class="audio-stat">
                <div class="audio-stat-icon">🔊</div>
                <div>
                    <h4>Alto-falantes Direcionais AAC</h4>
                    <p>Focam o som para seus ouvidos enquanto reduzem o vazamento para quem está ao redor.</p>
                </div>
            </div>
            <div class="audio-stat">
                <div class="audio-stat-icon">🎤</div>
                <div>
                    <h4>Microfones com Cancelamento de Ruído</h4>
                    <p>Captam a sua voz com clareza mesmo em ambientes barulhentos.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── BATTERY ───────────────────────────────────── --}}
<section class="battery-section">
    <div class="battery-inner">
        <div class="battery-header">
            <div class="label-tag" style="color:#a78bfa;">Bateria</div>
            <div class="battery-big"><span>12h</span></div>
            <h2 class="battery-sub-h2">Use o Dia Todo</h2>
            <p class="battery-note">
                Bateria de 210mAh que entrega 12 horas de uso de IA, áudio e câmera em condições normais de uso.
            </p>
        </div>
        <div class="battery-grid">
            @foreach([
                ['2h', 'Tradução contínua'],
                ['45min', 'Gravação de vídeo contínua'],
                ['5h', 'Chamadas contínuas'],
                ['6h', 'Música contínua'],
                ['+6h', 'Bateria cápsula portátil (1700mAh)'],
            ] as [$val, $mode])
            <div class="battery-card">
                <div class="battery-card-val">{{ $val }}</div>
                <div class="battery-card-mode">{{ $mode }}</div>
            </div>
            @endforeach
        </div>
        <p style="color:#444;font-size:.75rem;margin-top:1.5rem;">* Dados de laboratório. A autonomia real pode variar conforme uso.</p>
    </div>
</section>

{{-- ── SPECS TABLE ───────────────────────────────── --}}
@if($product->features)
<section id="especificacoes" style="background:#fff;padding:7rem 5%;border-top:1px solid #e8e8e8;">
    <div style="max-width:900px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:3rem;">
            <div class="label-tag" style="color:#7c6aff;">Especificações</div>
            <h2 style="font-size:clamp(1.8rem,4vw,3rem);font-weight:900;letter-spacing:-.02em;">Ficha Técnica</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:.75rem;">
            @foreach(explode("\n", $product->features) as $feature)
                @if(trim($feature))
                <div style="display:flex;align-items:flex-start;gap:.75rem;padding:1rem 1.25rem;border:1px solid #e8e8e8;border-radius:10px;font-size:.9rem;">
                    <span style="color:#7c6aff;font-weight:800;flex-shrink:0;">✓</span>
                    <span style="color:#333;">{{ trim(ltrim(trim($feature), '-')) }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── PRE-ORDER CTA ─────────────────────────────── --}}
<section class="cta-section">
    <div style="position:relative;z-index:1;">
        <div class="hero-badge" style="margin-bottom:1.5rem;">⏳ Lançamento: Junho 2026</div>
        <h2>Pronto para ver o futuro?</h2>
        <p>Estoque limitado para pré-venda. Garanta prioridade de entrega e preço especial de lançamento.</p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('preorder.show') }}" class="btn-white" style="font-size:1.05rem;padding:.9rem 2.5rem;">
                Garantir minha Pré-venda →
            </a>
        </div>
        <div class="cta-trust">
            <span>🚚 Frete grátis</span>
            <span>🔒 Sem cobrança agora</span>
            <span>🎁 Prioridade de entrega</span>
            <span>❌ Cancele quando quiser</span>
        </div>
    </div>
</section>

@endsection
