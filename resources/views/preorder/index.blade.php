@extends('layouts.app')

@section('title', 'Pré-venda – Rokid AI Glasses Style | Lançamento Junho 2026')
@section('description', 'Garanta seu Rokid AI Glasses Style com prioridade de entrega. Lançamento oficial no Brasil em junho de 2026.')

@push('styles')
<style>
.preorder-hero {
    background: #000; color: #fff;
    padding: 6rem 5% 7rem;
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
}
.preorder-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 55% at 50% 0%, rgba(124,106,255,.28) 0%, transparent 65%);
    pointer-events: none;
}
.preorder-inner {
    position: relative; z-index: 1;
    max-width: 1100px; width: 100%; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr; gap: 6rem; align-items: center;
}
.countdown-row { display: flex; gap: 1rem; flex-wrap: wrap; margin: 2rem 0; }
.countdown-box {
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
    border-radius: 12px; padding: 1rem 1.25rem; min-width: 76px; text-align: center;
}
.countdown-box .num { font-size: 2rem; font-weight: 900; color: #a78bfa; line-height: 1; }
.countdown-box .lbl { font-size: .65rem; color: #666; text-transform: uppercase; letter-spacing: .06em; margin-top: .3rem; }
.preorder-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    border: 1px solid rgba(251,191,36,.5); background: rgba(251,191,36,.08);
    color: #fbbf24; padding: .3rem 1rem; border-radius: 100px;
    font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    margin-bottom: 1.5rem;
}
.preorder-h1 {
    font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 900;
    line-height: 1.1; letter-spacing: -.02em; margin-bottom: 1rem;
}
.preorder-sub { color: #aaa; font-size: .97rem; line-height: 1.7; margin-bottom: 1.5rem; }
.counter-note { color: #666; font-size: .85rem; margin-top: -.5rem; margin-bottom: 1.5rem; }
.counter-note strong { color: #a78bfa; }

/* Form card */
.form-card {
    background: #fff; color: #000;
    border-radius: 20px; padding: 2.5rem;
}
.form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.states-select {
    width: 100%; padding: .75rem 1rem;
    background: #f5f5f5; border: 1px solid #e8e8e8;
    border-radius: 10px; color: #000; font-size: .95rem;
    transition: border-color .2s; appearance: none; cursor: pointer;
}
.states-select:focus { outline: none; border-color: #000; background: #fff; }

/* Benefits */
.benefit-list { display: flex; flex-direction: column; gap: .65rem; margin-top: 1.75rem; }
.benefit-row { display: flex; gap: .6rem; font-size: .88rem; color: #aaa; align-items: flex-start; }
.benefit-row .check { color: #34d399; font-weight: 700; flex-shrink: 0; }

/* Product brief strip */
.product-strip {
    background: #f5f5f5; padding: 5rem 5%;
    border-top: 1px solid #e8e8e8; border-bottom: 1px solid #e8e8e8;
}
.product-strip-grid {
    max-width: 1100px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;
}
.product-strip-card {
    background: #fff; border: 1px solid #e8e8e8; border-radius: 14px;
    padding: 1.4rem 1.2rem; text-align: center;
}
.product-strip-card .icon { font-size: 1.8rem; margin-bottom: .6rem; }
.product-strip-card .label { font-size: .85rem; font-weight: 700; color: #000; }

@media (max-width: 900px) {
    .preorder-inner { grid-template-columns: 1fr; gap: 3rem; }
}
@media (max-width: 600px) {
    .form-grid-2 { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

{{-- HERO + FORM --}}
<section class="preorder-hero">
    <div class="preorder-inner">

        {{-- LEFT: copy --}}
        <div>
            <div class="preorder-badge">⏳ Pré-venda Aberta · Junho 2026</div>
            <h1 class="preorder-h1">Garanta seu<br><span style="color:#a78bfa;">Rokid AI Glasses Style</span></h1>
            <p class="preorder-sub">
                As vendas oficiais abrem em <strong style="color:#fff;">junho de 2026</strong>.
                Registre-se agora e garanta prioridade de entrega e preço especial de pré-lançamento.
            </p>

            {{-- COUNTDOWN --}}
            <div class="countdown-row" id="countdown">
                <div class="countdown-box"><div class="num" id="cd-days">--</div><div class="lbl">dias</div></div>
                <div class="countdown-box"><div class="num" id="cd-hours">--</div><div class="lbl">horas</div></div>
                <div class="countdown-box"><div class="num" id="cd-minutes">--</div><div class="lbl">min</div></div>
                <div class="countdown-box"><div class="num" id="cd-seconds">--</div><div class="lbl">seg</div></div>
            </div>

            @if($total > 0)
            <p class="counter-note">
                <strong>{{ number_format($total, 0, ',', '.') }}</strong> pessoas já garantiram seu lugar
            </p>
            @endif

            <div class="benefit-list">
                <div class="benefit-row"><span class="check">✓</span><span>Prioridade de entrega</span></div>
                <div class="benefit-row"><span class="check">✓</span><span>Preço especial de pré-lançamento</span></div>
                <div class="benefit-row"><span class="check">✓</span><span>Aviso por e-mail e WhatsApp no lançamento</span></div>
                <div class="benefit-row"><span class="check">✓</span><span>Cancele a qualquer momento, sem custo</span></div>
            </div>
        </div>

        {{-- RIGHT: form --}}
        <div class="form-card">
            <h2 style="font-size:1.3rem;font-weight:900;margin-bottom:.3rem;letter-spacing:-.01em;">Registrar Pré-venda</h2>
            <p style="color:#888;font-size:.85rem;margin-bottom:1.75rem;">Sem cobrança agora. Você só paga quando as vendas abrirem.</p>

            @if($errors->any())
            <div class="alert-error" style="margin-bottom:1.2rem;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('preorder.store') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nome completo *</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name') }}" placeholder="Seu nome" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="seu@email.com" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="phone">WhatsApp</label>
                        <input type="tel" id="phone" name="phone" class="form-control"
                               value="{{ old('phone') }}" placeholder="(11) 9 0000-0000">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="state">Estado</label>
                        <select id="state" name="state" class="states-select">
                            <option value="">Selecione</option>
                            @foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                            <option value="{{ $uf }}" {{ old('state') === $uf ? 'selected' : '' }}>{{ $uf }}</option>
                            @endforeach
                        </select>
                        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Mensagem (opcional)</label>
                    <textarea id="notes" name="notes" class="form-control" rows="2"
                              placeholder="Alguma dúvida ou comentário?">{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-black" style="width:100%;font-size:1rem;padding:.9rem;border-radius:10px;margin-top:.25rem;">
                    Garantir meu lugar →
                </button>

                <p style="text-align:center;font-size:.75rem;color:#aaa;margin-top:.9rem;">
                    🔒 Seus dados só são usados para notificá-lo no lançamento.
                </p>
            </form>
        </div>

    </div>
</section>

{{-- PRODUCT STRIP --}}
<section class="product-strip">
    <div style="text-align:center;max-width:700px;margin:0 auto 3rem;">
        <div style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#7c6aff;margin-bottom:.6rem;">O que você vai receber</div>
        <h2 style="font-size:clamp(1.6rem,3.5vw,2.5rem);font-weight:900;letter-spacing:-.02em;margin-bottom:.75rem;">{{ $product->name }}</h2>
        <p style="color:#777;font-size:.97rem;line-height:1.8;">{{ $product->description }}</p>
    </div>
    <div class="product-strip-grid">
        @foreach([
            ['🤖','ChatGPT & Gemini'],
            ['👁️','Display Micro-OLED'],
            ['⚖️','38.5g ultraleve'],
            ['📷','Câmera 12MP'],
            ['🔋','Bateria 12h'],
            ['📶','Wi-Fi + BT 5.3'],
        ] as [$icon, $label])
        <div class="product-strip-card">
            <div class="icon">{{ $icon }}</div>
            <div class="label">{{ $label }}</div>
        </div>
        @endforeach
    </div>
    <div style="text-align:center;margin-top:2.5rem;">
        <div style="font-size:1.5rem;font-weight:900;color:#000;">
            R$ {{ number_format($product->price, 2, ',', '.') }}
        </div>
        <div style="color:#999;font-size:.85rem;margin-top:.3rem;">
            Preço de lançamento · 12× sem juros · Frete grátis
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const launch = new Date('2026-06-01T00:00:00-03:00');
    function tick() {
        const diff = launch - Date.now();
        if (diff <= 0) { document.getElementById('countdown').style.display = 'none'; return; }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        document.getElementById('cd-days').textContent    = String(d).padStart(2,'0');
        document.getElementById('cd-hours').textContent   = String(h).padStart(2,'0');
        document.getElementById('cd-minutes').textContent = String(m).padStart(2,'0');
        document.getElementById('cd-seconds').textContent = String(s).padStart(2,'0');
    }
    tick(); setInterval(tick, 1000);
</script>
@endpush
