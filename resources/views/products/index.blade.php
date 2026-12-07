<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Maison Élégance — Boutique de Sacs</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f8f9fa; color: #222; }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 12px 28px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .brand-wrap { display: flex; align-items: center; gap: 10px; text-decoration: none; color: #111; }
        .brand { font-size: 20px; font-weight: bold; letter-spacing: 0.3px; }
        .brand-sub { font-size: 12px; color: #6b7280; }
        .nav-links { display: flex; gap: 14px; margin-left: 10px; }
        .nav-links a { text-decoration: none; color: #374151; font-size: 14px; font-weight: 600; }
        .nav-links a:hover { color: #ea580c; }

        .search-box {
            flex: 1;
            max-width: 340px;
            display: flex;
            align-items: center;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 6px 12px;
        }
        .search-box input {
            width: 100%;
            border: none;
            background: transparent;
            outline: none;
            font-size: 13px;
            color: #111;
        }

        .header-icons { display: flex; align-items: center; gap: 16px; }
        .icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            color: #111;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
        }
        .icon-btn:hover { background: #fff7ed; border-color: #fdba74; color: #ea580c; }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ea580c;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            min-width: 17px;
            height: 17px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .hero { background: linear-gradient(135deg, #1f2937, #7c2d12); color: #fff; padding: 28px 30px; text-align: center; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; display: flex; flex-direction: column; justify-content: space-between; }
        .card img { width: 100%; height: 160px; object-fit: cover; border-radius: 6px; background: #f3f4f6; }
        .title { font-weight: bold; margin: 10px 0 4px; font-size: 15px; }
        .price { color: #b45309; font-weight: bold; margin-bottom: 10px; }
        .btn-cart { width: 100%; padding: 8px; border: none; border-radius: 5px; background: #ea580c; color: #fff; font-weight: bold; cursor: pointer; }
        .btn-cart:hover { background: #c2410c; }
        footer { text-align: center; padding: 20px; margin-top: 30px; background: #fff; border-top: 1px solid #e5e7eb; font-size: 14px; }

        .cart-drawer { display: none; position: fixed; top: 0; right: 0; width: 320px; height: 100%; background: #fff; box-shadow: -4px 0 16px rgba(0,0,0,0.15); z-index: 100; padding: 18px; flex-direction: column; justify-content: space-between; }
        .cart-drawer.open { display: flex; }
        .cart-item { display: flex; gap: 10px; align-items: center; border-bottom: 1px solid #eee; padding: 10px 0; }
        .cart-item img { width: 52px; height: 52px; object-fit: cover; border-radius: 6px; }
    </style>
</head>
<body>
    <header>
        <div style="display:flex; align-items:center; gap:16px;">
            <a href="{{ route('products.index') }}" class="brand-wrap">
                <span style="font-size:20px;">👜</span>
                <div>
                    <div class="brand">Maison Élégance</div>
                    <div class="brand-sub">Boutique de Sacs</div>
                </div>
            </a>
            <nav class="nav-links">
                <a href="{{ route('products.index') }}">Produits</a>
                
            </nav>
        </div>

        <div class="search-box">
            <span style="margin-right:8px; color:#6b7280;">🔍</span>
            <input type="text" id="searchInput" placeholder="Rechercher un sac...">
        </div>

        <div class="header-icons">
            
        <div style="position: relative; display: inline-block;">
    <button type="button" id="userMenuBtn" class="icon-btn" title="Mon compte" aria-label="Compte">
        <!-- h-t l-icon dyal personne dyalk hna -->
         <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/>
    </svg>
    </button>

    <div id="userDropdown" style="display: none; position: absolute; right: 0; top: 100%; background: #fff; border: 1px solid #ddd; min-width: 190px; z-index: 999;">
        @guest
            <a href="{{ route('login') }}" style="display: block; padding: 8px 12px;">Se connecter</a>
            <a href="/register" style="display: block; padding: 8px 12px;">Créer un compte</a>
        @endguest

        @auth
            @can('access-admin')
                <a href="{{ route('admin.dashboard') }}" style="display: block; padding: 8px 12px;">Dashboard</a>
            @endcan

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="display: block; width: 100%; text-align: left; padding: 8px 12px; background: none; border: 0;">
                    Se déconnecter
                </button>
            </form>
        @endauth
    </div>
</div>
           

        <button type="button" id="openCartBtn" class="icon-btn" title="Panier">

                🛒
                <span class="cart-badge" id="cartCount">{{ session('cart_count', 0) }}</span>
            </button>
        </div>

    </header>

    <section class="hero">
        <h2>PROMOTION SPÉCIALE — MAISON ÉLÉGANCE</h2>
        <p>Découvrez notre collection de sacs élégants</p>
    </section>

    <div class="container">
        <h3 style="margin-bottom: 14px;">NOS SACS LES PLUS POPULAIRES</h3>

        @php
            $imageMap = [
                1 => 'sacroyalcuir.jfif',
                2 => 'bandouliere elegance beige.png',
                3 => 'pochette soireedoe.jfif',
                4 => 'cabas.jfif',
                5 => 'Tumi Sac à dos Celina Medium Bordeaux.jfif',
                6 => 'mini sac classique blanc.jfif',
            ];
        @endphp

        <div class="grid" id="productsGrid">
            @forelse($products as $product)
                @php
                    $fileName = $imageMap[$product->id] ?? 'sacroyalcuir.jfif';
                @endphp
                <div class="card" data-name="{{ strtolower($product->name) }}">
                    <div>
                        <img src="{{ asset('image/' . $fileName) }}" alt="{{ $product->name }}">
                        <div class="title">{{ $product->name }}</div>
                        <div class="price">{{ number_format($product->price, 2) }} MAD</div>
                    </div>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-cart">Ajouter au panier</button>
                    </form>
                </div>
            @empty
                <p>Aucun produit disponible pour le moment.</p>
            @endforelse
        </div>
    </div>
<style>
    .me-cat-wrap {
        max-width: 1120px;
        margin: 36px auto 28px;
        padding: 0 16px;
    }
    .me-cat-heading {
        text-align: center;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 18px;
    }
    .me-cat-row {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }
    .me-cat-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 16px 10px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        text-decoration: none;
        color: #111827 !important;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }
    .me-cat-box:hover {
        border-color: #6b7280;
        transform: translateY(-2px);
    }
    .me-cat-box img {
        width: 56px !important;
        height: 56px !important;
        max-width: 56px !important;
        max-height: 56px !important;
        object-fit: contain !important;
        display: block;
    }
    .me-cat-name {
        margin: 0 !important;
        color: #111827 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        display: block !important;
    }
    @media (max-width: 900px) {
        .me-cat-row { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 520px) {
        .me-cat-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<section class="me-cat-wrap" id="categories">
    <h2 class="me-cat-heading">Catégories</h2>

    <div class="me-cat-row">
        <a href="{{ url('/categories/1/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('cuir2.png.jfif')) }}" alt="Cuir">
    <p class="me-cat-name">Cuir</p>
</a>
<a href="{{ url('/categories/2/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('bondouliere beige2.png.jfif')) }}" alt="Bandoulière">
    <p class="me-cat-name">Bandoulière</p>
</a>

<a href="{{ url('/categories/3/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('soiredor2.png.jfif')) }}" alt="Soirée">
    <p class="me-cat-name">Soirée</p>
</a>

<a href="{{ url('/categories/4/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('busnicecamel2.png.jfif')) }}" alt="Cabas">
    <p class="me-cat-name">Cabas</p>
</a>

<a href="{{ url('/categories/5/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('sac a dos2.png.jfif')) }}" alt="Dos">
    <p class="me-cat-name">Dos</p>
</a>

<a href="{{ url('/categories/6/products') }}" class="me-cat-box">
    <img src="{{ asset('image/' . rawurlencode('minisac classique blanc2.png.jfif')) }}" alt="Mini">
    <p class="me-cat-name">Mini</p>
</a>
        
    </div>
</section>
    <footer>
        Maison Élégance — Tous droits réservés
    </footer>

    <aside class="cart-drawer" id="cartDrawer">
        <div style="overflow-y:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <strong>Mon Panier</strong>
                <button type="button" id="closeCartBtn" style="border:none; background:none; font-size:18px; cursor:pointer;">✕</button>


            </div>
          @forelse(session('cart', []) as $id => $item)
    <div class="cart-item">
        <img src="{{ asset('image/' . $item['image']) }}" alt="{{ $item['name'] }}">
        <div>
            <div style="font-size:13px; font-weight:bold;">{{ $item['name'] }}</div>
            <div style="font-size:12px; color:#b45309;">
                {{ $item['qty'] }} × {{ number_format($item['price'], 2) }} MAD
                <a href="{{ url('/cart/minus/' . $id) }}" style="margin-left:10px; color:#dc2626; font-weight:bold; text-decoration:none;">− 1</a>
            </div>
        </div>
    </div>
@empty
                <p style="font-size:13px; color:#6b7280;">Votre panier est vide.</p>
            @endforelse
        </div>
    </aside>

    <script>
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('#productsGrid .card');

        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            cards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                card.style.display = name.includes(q) ? 'flex' : 'none';
            });
        });

        const drawer = document.getElementById('cartDrawer');
        document.getElementById('openCartBtn')?.addEventListener('click', () => drawer.classList.add('open'));
        document.getElementById('closeCartBtn')?.addEventListener('click', () => drawer.classList.remove('open'));
    </script>
    @can('access-admin')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
@endcan
<div style="position: relative; display: inline-block;">
    <button type="button" id="userMenuBtn" aria-label="Compte">
        <!-- khlli logo dyal personne dyalk hna -->
    </button>

    <div id="userDropdown" style="display: none; position: absolute; right: 0; top: 100%; background: #fff; border: 1px solid #ddd; min-width: 190px; z-index: 999;">
        @guest
            <a href="{{ route('login') }}" style="display: block; padding: 8px 12px;">Se connecter</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" style="display: block; padding: 8px 12px;">Créer un compte</a>
            @else
                <a href="/register" style="display: block; padding: 8px 12px;">Créer un compte</a>
            @endif
        @endguest

        @auth
            <div style="padding: 8px 12px; border-bottom: 1px solid #eee;">
                <strong>{{ auth()->user()->name }}</strong><br>
                <small>{{ auth()->user()->email }}</small>
            </div>

            @can('access-admin')
                <a href="{{ route('admin.dashboard') }}" style="display: block; width: 100%; text-align: left; padding: 8px 12px; color: inherit; text-decoration: none; font: inherit; background: none; border: 0;">Dashboard</a>
            @endcan

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="display: block; width: 100%; text-align: left; padding: 8px 12px; background: none; border: 0;">
                    Se déconnecter
                </button>
            </form>
        @endauth
    </div>

</div>
<style>
    .me-cat-wrap {
        max-width: 1120px;
        margin: 36px auto 24px;
        padding: 0 16px;
    }
    .me-cat-heading {
        text-align: center;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 18px;
    }
    .me-cat-row {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }
    .me-cat-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 16px 10px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        text-decoration: none;
        color: #374151;
        font-size: 13px;
        font-weight: 500;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }
    .me-cat-box:hover {
        border-color: #9ca3af;
        transform: translateY(-2px);
    }
    .me-cat-box img {
        width: 56px !important;
        height: 56px !important;
        max-width: 56px !important;
        max-height: 56px !important;
        object-fit: contain !important;
        display: block;
    }
    @media (max-width: 900px) {
        .me-cat-row { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 520px) {
        .me-cat-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>


<script>
const userMenuBtn = document.getElementById('userMenuBtn');
const userDropdown = document.getElementById('userDropdown');

if (userMenuBtn && userDropdown) {
    userMenuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        userDropdown.style.display = userDropdown.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', function () {
        userDropdown.style.display = 'none';
    });
}
</script>
</body>
</html>