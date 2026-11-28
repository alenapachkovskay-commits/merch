<div class="cart-tabs">
    <a href="{{ route('cart.index') }}"
       class="tab-btn {{ ($active ?? '') === 'cart' ? 'active' : '' }}">Корзина</a>
    <a href="{{ route('favorites.index') }}"
       class="tab-btn {{ ($active ?? '') === 'favorites' ? 'active' : '' }}">Избранное</a>
</div>
