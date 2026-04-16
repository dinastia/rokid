@extends('layouts.app')

@section('title', 'Finalizar Compra – Rokid Brasil')

@section('content')
<div class="container" style="padding-top:4rem; padding-bottom:5rem; max-width:860px;">

    <h1 style="font-size:1.8rem; font-weight:800; margin-bottom:.5rem;">Finalizar Compra</h1>
    <p style="color:var(--muted); margin-bottom:2.5rem;">Preencha os dados abaixo para concluir seu pedido.</p>

    @if($errors->any())
    <div class="alert-error">
        <ul style="list-style:none;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; align-items:start;">

            {{-- LEFT: Product + Personal --}}
            <div>
                {{-- Product selector --}}
                <div style="background:var(--bg2); border:1px solid var(--border); border-radius:var(--radius); padding:1.5rem; margin-bottom:1.5rem;">
                    <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Produto</h2>

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div style="display:flex; align-items:center; gap:1rem; background:var(--bg3); border:1px solid var(--border); border-radius:10px; padding:1rem; margin-bottom:1rem;">
                        <div style="font-size:2.5rem;">🥽</div>
                        <div>
                            <div style="font-weight:700;">{{ $product->name }}</div>
                            <div style="color:var(--accent2); font-size:.9rem; font-weight:600;">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
                            <div style="color:var(--muted); font-size:.78rem;">{{ $product->color }}</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Quantidade *</label>
                        <select name="quantity" class="form-control" id="quantitySelect" onchange="updatePrice()">
                            @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" data-price="{{ $product->price }}" {{ old('quantity', 1) == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div id="priceDisplay" style="background:var(--bg3); border-radius:8px; padding:1rem; text-align:right;">
                        <div style="color:var(--muted); font-size:.8rem; margin-bottom:.2rem;">Total estimado</div>
                        <div id="priceValue" style="font-size:1.5rem; font-weight:800; color:var(--accent2);"></div>
                        <div id="shippingInfo" style="color:var(--muted); font-size:.75rem; margin-top:.3rem;"></div>
                    </div>
                </div>

                {{-- Personal --}}
                <div style="background:var(--bg2); border:1px solid var(--border); border-radius:var(--radius); padding:1.5rem;">
                    <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Dados Pessoais</h2>
                    <div class="form-group">
                        <label>Nome Completo *</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Seu nome">
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}" placeholder="email@exemplo.com">
                        @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="(11) 91234-5678">
                    </div>
                </div>
            </div>

            {{-- RIGHT: Shipping + Payment --}}
            <div>
                <div style="background:var(--bg2); border:1px solid var(--border); border-radius:var(--radius); padding:1.5rem; margin-bottom:1.5rem;">
                    <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Endereço de Entrega</h2>
                    <div class="form-group">
                        <label>Endereço *</label>
                        <input type="text" name="shipping_address" class="form-control" value="{{ old('shipping_address') }}" placeholder="Rua, número, complemento">
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div style="display:grid; grid-template-columns:2fr 1fr; gap:1rem;">
                        <div class="form-group">
                            <label>Cidade *</label>
                            <input type="text" name="shipping_city" class="form-control" value="{{ old('shipping_city') }}" placeholder="São Paulo">
                            @error('shipping_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>UF *</label>
                            <input type="text" name="shipping_state" class="form-control" maxlength="2" value="{{ old('shipping_state') }}" placeholder="SP">
                            @error('shipping_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label>CEP *</label>
                        <input type="text" name="shipping_zip" class="form-control" value="{{ old('shipping_zip') }}" placeholder="00000-000">
                        @error('shipping_zip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="background:var(--bg2); border:1px solid var(--border); border-radius:var(--radius); padding:1.5rem; margin-bottom:1.5rem;">
                    <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Forma de Pagamento</h2>
                    @foreach([['credit_card','💳 Cartão de Crédito'],['pix','⚡ Pix'],['boleto','🔖 Boleto Bancário']] as [$val,$label])
                    <label style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:8px; cursor:pointer;
                                  border:1px solid {{ old('payment_method') == $val ? 'var(--accent)' : 'var(--border)' }};
                                  margin-bottom:.5rem; background:var(--bg3);">
                        <input type="radio" name="payment_method" value="{{ $val }}" {{ old('payment_method') == $val ? 'checked' : '' }}
                               style="accent-color:var(--accent);">
                        {{ $label }}
                    </label>
                    @endforeach
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; font-size:1.05rem; padding:1rem;">
                    Confirmar Pedido →
                </button>
                <p style="color:var(--muted); font-size:.78rem; text-align:center; margin-top:.75rem;">
                    🔒 Pedido seguro. Você receberá o código de rastreamento por e-mail.
                </p>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const PRODUCT_PRICE = {{ $product->price }};
function updatePrice() {
    const qty = parseInt(document.getElementById('quantitySelect').value) || 1;
    const subtotal = PRODUCT_PRICE * qty;
    const shipping = subtotal >= 2000 ? 0 : 39.90;
    const total = subtotal + shipping;
    document.getElementById('priceValue').textContent =
        'R$ ' + total.toLocaleString('pt-BR', {minimumFractionDigits:2, maximumFractionDigits:2});
    document.getElementById('shippingInfo').textContent =
        shipping === 0 ? '✓ Frete grátis incluído' : '+ R$ 39,90 de frete';
}
document.getElementById('quantitySelect').addEventListener('change', updatePrice);
window.addEventListener('load', updatePrice);
</script>
@endpush
