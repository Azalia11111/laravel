@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <h1>Корзина</h1>
    <a href="{{ url('/') }}" class="btn ghost">Каталог</a>
</div>

@if(session('status'))
  <div style="padding:10px;border:1px solid #e6f4ea;background:#f3fff6;border-radius:8px;margin-bottom:12px">
    {{ session('status') }}
  </div>
@endif

@php
  $cart = $cart ?? session('cart', ['items'=>[],'total'=>0]);
  $products = $products ?? collect();
@endphp

@if(empty($cart['items']) || count($cart['items']) === 0)
    <div style="padding:20px;background:#fff6f8;border:1px solid rgba(240,138,161,.12);border-radius:8px">Ваша корзина пуста.</div>
@else
  <div style="background:#fff;border:1px solid #eee;padding:12px;border-radius:8px;margin-bottom:12px;">
    <ul style="list-style:none;margin:0;padding:0">
      @foreach($cart['items'] as $id => $rawQty)
        @php
          $product = $products->get($id);
          // поддержка двух форматов корзины: id => qty или id => ['qty'=>n]
          $qty = is_array($rawQty) ? ($rawQty['qty'] ?? 1) : (int)$rawQty;
          $name = $product->name ?? ($product->title ?? 'Товар');
          $price = $product->price ?? 0;
          $image = $product->image ?? null;
          $lineTotal = $price * max(0, $qty);
        @endphp

        <li style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(0,0,0,.04);align-items:center">
          <div style="display:flex;gap:12px;align-items:center;max-width:70%;">
            @if($image)
              <img src="{{ asset(ltrim( '/')) }}" alt="{{ $name }}" style="width:72px;height:56px;object-fit:cover;border-radius:6px">
            @endif
            <div>
              <div style="font-weight:600">{{ $name }}</div>
              <div style="color:#7d7d7d;font-size:13px;">{{ number_format($price,0,'',' ') }} ₽</div>
            </div>
          </div>

          <div style="display:flex;gap:8px;align-items:center">
            <form method="post" action="{{ route('cart.update', $id) }}" style="display:inline-flex;align-items:center;">
              @csrf
              <input type="number" name="qty" value="{{ $qty }}" min="0" style="width:64px;padding:6px;border:1px solid #eee;border-radius:6px;text-align:center">
              <button class="btn" type="submit" style="padding:6px 10px;margin-left:6px">Обновить</button>
            </form>

            <form method="post" action="{{ route('cart.remove', $id) }}" style="display:inline-block;margin-left:6px;">
              @csrf
              <button class="btn ghost" type="submit" onclick="return confirm('Удалить товар?')">Удалить</button>
            </form>

            <div style="font-weight:700;margin-left:12px">{{ number_format($lineTotal,0,'',' ') }} ₽</div>
          </div>
        </li>
      @endforeach
    </ul>

    <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center">
      <div style="font-weight:700">Итого: {{ number_format($cart['total'] ?? 0,0,'',' ') }} ₽</div>

      <div style="display:flex;gap:8px">
        <form method="post" action="{{ route('cart.clear') }}">
          @csrf
          <button class="btn ghost" type="submit" onclick="return confirm('Очистить корзину?')">Очистить</button>
        </form>

      <form method="POST" action="{{ route('orders.store') }}">
  @csrf
  <button type="submit" class="btn">Оформить заказ</button>
</form>

      </div>
    </div>
  </div>
@endif
@php $isAuth = auth()->check(); @endphp
<div class="auth-overlay" id="authOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);align-items:center;justify-content:center;z-index:9999">
  <div class="auth-modal" role="dialog" aria-modal="true" style="background:#fff;border-radius:12px;padding:18px;max-width:480px;width:94%;position:relative">
    <button id="authClose" style="position:absolute;right:12px;top:8px;background:none;border:0;font-size:18px;cursor:pointer">✕</button>

    <div style="display:flex;gap:8px;margin-bottom:12px">
      <div class="auth-tab" data-tab="login" style="flex:1;padding:8px;border-radius:8px;text-align:center;cursor:pointer;background:#f6f6f6">Вход</div>
      <div class="auth-tab active" data-tab="register" style="flex:1;padding:8px;border-radius:8px;text-align:center;cursor:pointer;background:#f08aa1;color:#fff;font-weight:700">Регистрация</div>
    </div>

    <div id="authPanels">
      <!-- Login -->
      <div class="auth-panel" data-panel="login" style="display:none">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div style="margin-bottom:8px"><input name="email" type="email" placeholder="Email" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px"></div>
          <div style="margin-bottom:8px"><input name="password" type="password" placeholder="Пароль" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px"></div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
            <button type="submit" class="btn">Войти</button>
            <a href="#" class="ghost-link" data-switch="register" style="color:#7d7d7d">Нет аккаунта?</a>
          </div>
        </form>
      </div>

      <!-- Register -->
      <div class="auth-panel" data-panel="register" style="display:block">
        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div style="margin-bottom:8px"><input name="name" type="text" placeholder="Имя" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px" value="{{ old('name') }}"></div>
          <div style="margin-bottom:8px"><input name="email" type="email" placeholder="Email" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px" value="{{ old('email') }}"></div>
          <div style="margin-bottom:8px"><input name="password" type="password" placeholder="Пароль" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px"></div>
          <div style="margin-bottom:8px"><input name="password_confirmation" type="password" placeholder="Повтор пароля" style="width:100%;padding:9px;border:1px solid rgba(0,0,0,.07);border-radius:8px"></div>

          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
            <button type="submit" class="btn">Зарегистрироваться</button>
            <a href="#" class="ghost-link" data-switch="login" style="color:#7d7d7d">Войти</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  const isAuth = {{ auth()->check() ? 'true' : 'false' }};
  const overlay = document.getElementById('authOverlay');
  const closeBtn = document.getElementById('authClose');
  const tabs = document.querySelectorAll('.auth-tab');
  const panels = document.querySelectorAll('.auth-panel');
  const switches = document.querySelectorAll('.ghost-link[data-switch]');
  const checkoutForm = document.querySelector('form[action="{{ route('orders.store') }}"]');

  function openAuth(defaultTab = 'register'){
    if (!overlay) return;
    overlay.style.display = 'flex';
    selectTab(defaultTab);
    // focus first input
    const firstInput = overlay.querySelector('input');
    if (firstInput) firstInput.focus();
  }

  function closeAuth(){
    if (!overlay) return;
    overlay.style.display = 'none';
  }

  function selectTab(name){
    tabs.forEach(t=>{
      const active = t.dataset.tab === name;
      t.classList.toggle('active', active);
      t.style.background = active ? '#f08aa1' : '#f6f6f6';
      t.style.color = active ? '#fff' : '#000';
    });
    panels.forEach(p=>{
      p.style.display = (p.dataset.panel === name) ? 'block' : 'none';
    });
  }

  // attach tab clicks
  tabs.forEach(t=>{
    t.addEventListener('click', function(e){
      selectTab(this.dataset.tab);
    });
  });

  // attach ghost-link switches
  switches.forEach(s=>{
    s.addEventListener('click', function(e){
      e.preventDefault();
      const to = this.dataset.switch;
      selectTab(to);
    });
  });

  // close handlers
  closeBtn && closeBtn.addEventListener('click', function(e){ e.preventDefault(); closeAuth(); });
  overlay && overlay.addEventListener('click', function(e){
    if (e.target === overlay) closeAuth();
  });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') closeAuth();
  });

  // if there is a visible "open-auth" element, attach it too (optional)
  const openBtn = document.getElementById('open-auth');
  openBtn && openBtn.addEventListener('click', function(e){
    e.preventDefault();
    openAuth('login');
  });

  // intercept checkout submit for guests
  if (checkoutForm){
    checkoutForm.addEventListener('submit', function(e){
      if (!isAuth){
        e.preventDefault();
        openAuth('login');
      }
    });
  }
})();
</script>

@endsection
