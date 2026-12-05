<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Your Cart — Ali Africa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #24211f;
            --muted: #77716c;
            --paper: #f3f0e9;
            --white: #fffefa;
            --line: #e4ded5;
            --wine: #642b35;
            --wine-dark: #411b24;
            --amber: #b47b3c;
            --stone: #ebe7df;
            --red: #a43c3c;
            --red-soft: #f3e4e2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button { font: inherit; cursor: pointer; }
        img { display: block; max-width: 100%; }

        /* ANNOUNCEMENT */
        .announcement {
            min-height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px 15px;
            background: var(--wine-dark);
            color: #f7eee8;
            text-align: center;
            font-size: 10px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        /* HEADER */
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(243, 240, 233, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }

        .header-inner {
            max-width: 1440px;
            min-height: 83px;
            margin: auto;
            padding: 0 5.5%;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
        }

        .brand {
            width: fit-content;
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-name {
            font-family: 'Instrument Serif', serif;
            font-size: 31px;
            letter-spacing: -.7px;
        }

        .brand-caption {
            margin-top: 5px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--wine);
        }

        .navigation {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 34px;
        }

        .navigation a {
            color: #514a45;
            font-size: 12px;
            font-weight: 600;
            transition: color .2s ease;
        }

        .navigation a:hover { color: var(--wine); }

        .header-actions { display: flex; justify-content: flex-end; }

        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            padding: 12px 17px;
            border: 1px solid #cfc5ba;
            color: var(--ink);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            transition: background .2s, color .2s, border-color .2s;
        }

        .cart-link:hover {
            background: var(--wine);
            border-color: var(--wine);
            color: white;
        }

        .cart-symbol { font-size: 16px; }

        /* PAGE */
        .page {
            max-width: 1440px;
            margin: auto;
            padding: 55px 5.5% 100px;
        }

        .section-topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-kicker {
            color: var(--wine);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-number {
            color: #a49b91;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .page-heading { margin-bottom: 45px; }

        .page-heading h1 {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(42px, 5vw, 62px);
            font-weight: 400;
            line-height: 1;
            letter-spacing: -.8px;
            margin-bottom: 14px;
        }

        .page-heading h1 em {
            color: var(--wine);
            font-weight: 400;
        }

        .page-heading p {
            max-width: 500px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* CART LAYOUT */
        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 30px;
            align-items: start;
        }

        /* CART ITEMS */
        .cart-items {
            display: flex;
            flex-direction: column;
            border-top: 1px solid #d9d1c7;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 130px minmax(0, 1fr) auto;
            gap: 26px;
            align-items: center;
            padding: 26px 0;
            border-bottom: 1px solid #d9d1c7;
        }

        .cart-item.unavailable { opacity: .85; }

        .product-image-wrapper {
            width: 130px;
            height: 130px;
            background: var(--stone);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .product-info { min-width: 0; }

        .product-category {
            margin-bottom: 7px;
            color: var(--wine);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .product-name {
            margin-bottom: 10px;
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
            font-weight: 400;
            line-height: 1.05;
        }

        .product-name a:hover { color: var(--wine); }

        .product-price {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
        }

        .product-size {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .unavailable-label {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 9px;
            background: var(--red-soft);
            color: var(--red);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .unavailable-message {
            margin-top: 8px;
            color: var(--red);
            font-size: 12px;
            line-height: 1.6;
            max-width: 360px;
        }

        /* ACTIONS */
        .cart-actions {
            min-width: 150px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 14px;
        }

        .quantity {
            display: inline-flex;
            align-items: center;
            border: 1px solid #cfc5ba;
            background: var(--white);
        }

        .quantity form { display: flex; }

        .quantity button {
            width: 34px;
            height: 38px;
            border: 0;
            background: transparent;
            color: var(--ink);
            font-size: 17px;
            transition: background .2s, color .2s;
        }

        .quantity button:hover {
            background: var(--wine);
            color: white;
        }

        .quantity-value {
            min-width: 38px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }

        .subtotal {
            font-size: 14px;
            font-weight: 700;
            color: var(--ink);
            text-align: right;
        }

        .remove-button {
            border: 0;
            background: transparent;
            padding: 0;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color .2s;
        }

        .remove-button:hover { color: var(--wine); }

        /* SUMMARY */
        .summary {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 30px;
            position: sticky;
            top: 110px;
        }

        .summary h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 30px;
            font-weight: 400;
            margin-bottom: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            color: var(--muted);
            font-size: 12px;
        }

        .summary-row span:last-child {
            color: var(--ink);
            font-weight: 600;
        }

        .summary-divider {
            border: 0;
            border-top: 1px solid var(--line);
            margin: 14px 0;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin: 6px 0 22px;
        }

        .summary-total span:first-child {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .summary-total span:last-child {
            font-family: 'Instrument Serif', serif;
            font-size: 28px;
            color: var(--wine);
        }

        .checkout-button {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--wine);
            color: white;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background .2s;
        }

        .checkout-button:hover { background: var(--wine-dark); }

        .checkout-disabled {
            display: block;
            width: 100%;
            padding: 15px;
            background: #e4e0da;
            color: #88817a;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: not-allowed;
        }

        /* WARNING */
        .warning {
            margin-bottom: 18px;
            padding: 15px;
            background: var(--red-soft);
            border-left: 3px solid var(--red);
            color: var(--red);
            font-size: 12px;
            line-height: 1.6;
        }

        .warning-title {
            display: block;
            margin-bottom: 5px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .warning p { margin: 0; }

        /* EMPTY */
        .empty-cart {
            max-width: 560px;
            margin: 60px auto;
            padding: 70px 30px;
            background: var(--white);
            border: 1px solid var(--line);
            text-align: center;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 22px;
            border: 1px solid var(--line);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--wine);
            font-size: 22px;
        }

        .empty-cart h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 36px;
            font-weight: 400;
            margin-bottom: 12px;
        }

        .empty-cart p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .shop-button {
            display: inline-block;
            padding: 14px 24px;
            background: var(--wine);
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            transition: background .2s;
        }

        .shop-button:hover { background: var(--wine-dark); }

        /* FOOTER */
        .footer {
            background: #251d1d;
            color: #f5eee7;
        }

        .footer-inner {
            max-width: 1440px;
            margin: auto;
            padding: 55px 5.5% 25px;
        }

        .footer-main {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            padding-bottom: 45px;
        }

        .footer-brand .brand-name { font-size: 37px; }
        .footer-brand .brand-caption { color: #c49b82; }

        .footer-description {
            max-width: 300px;
            margin-top: 17px;
            color: #b9aaa1;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer-note {
            color: #b9aaa1;
            font-size: 10px;
            line-height: 1.8;
            text-align: right;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid #4a3d3a;
            color: #aa9b91;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .cart-layout { grid-template-columns: 1fr; }
            .summary { position: static; }
        }

        @media (max-width: 760px) {
            .announcement { font-size: 8px; letter-spacing: 1.2px; }
            .header-inner {
                min-height: 70px;
                padding: 0 20px;
                grid-template-columns: 1fr auto;
            }
            .brand-name { font-size: 27px; }
            .navigation { display: none; }
            .cart-link { padding: 10px 12px; font-size: 9px; }

            .page { padding: 40px 20px 65px; }
            .page-heading h1 { font-size: 40px; }

            .cart-item {
                grid-template-columns: 90px minmax(0, 1fr);
                gap: 16px;
                padding: 20px 0;
            }

            .product-image-wrapper { width: 90px; height: 90px; }
            .product-name { font-size: 22px; }

            .cart-actions {
                grid-column: 1 / -1;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                min-width: 0;
                border-top: 1px solid var(--line);
                padding-top: 16px;
            }

            .summary { padding: 24px; }
            .footer-inner { padding: 45px 20px 22px; }
            .footer-main { flex-direction: column; }
            .footer-note { text-align: left; }
            .footer-bottom { flex-direction: column; }
        }
    </style>
</head>

<body>

<div class="announcement">
    A considered collection of spirits, wines and exceptional drinks
</div>

<header class="header">
    <div class="header-inner">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-name">Ali Africa</span>
            <span class="brand-caption">The Bottle House</span>
        </a>

        <nav class="navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('home') }}#categories">Categories</a>
            <a href="{{ route('home') }}#products">The Collection</a>
        </nav>

        <div class="header-actions">
            <a href="{{ route('home') }}" class="cart-link">
                <span class="cart-symbol">↗</span>
                Continue Shopping
            </a>
        </div>

    </div>
</header>

<main class="page">

    <div class="section-topline">
        <p class="section-kicker">Your selection</p>
        <span class="section-number">02 / CART</span>
    </div>

    <div class="page-heading">
        <h1>Your <em>shopping cart.</em></h1>
        <p>
            Review the bottles you have chosen and confirm your
            details before proceeding to checkout.
        </p>
    </div>

    @if (!$cart || $cart->items->isEmpty())

        <div class="empty-cart">
            <div class="empty-icon">↗</div>
            <h2>Your cart is empty.</h2>
            <p>
                You haven't added anything to your cart yet.
                Explore the collection and find something worth bringing home.
            </p>
            <a href="{{ route('home') }}" class="shop-button">
                Explore the collection
            </a>
        </div>

    @else

        @php
            $total = 0;
            $hasUnavailableProducts = false;
        @endphp

        <div class="cart-layout">

            <div class="cart-items">

                @foreach ($cart->items as $item)

                    @php
                        $subtotal = $item->unit_price * $item->quantity;

                        $isUnavailable = !$item->product
                            || !$item->product->is_active
                            || !$item->product->is_available;

                        if ($isUnavailable) {
                            $hasUnavailableProducts = true;
                        }

                        $total += $subtotal;
                    @endphp

                    <div class="cart-item {{ $isUnavailable ? 'unavailable' : '' }}">

                        <div class="product-image-wrapper">
                            @if ($item->product)
                                <img
                                    src="{{ $item->product->imageUrl(200) }}"
                                    alt="{{ $item->product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @else
                                <span style="color: var(--muted); font-size: 22px;">↗</span>
                            @endif
                        </div>

                        <div class="product-info">

                            @if ($item->product)

                                <p class="product-category">
                                    {{ $item->product->category->name ?? 'Product' }}
                                </p>

                                <h2 class="product-name">
                                    <a href="{{ route('product.show', $item->product) }}">
                                        {{ $item->product->name }}
                                    </a>
                                </h2>

                            @else

                                <h2 class="product-name">
                                    Product no longer exists
                                </h2>

                            @endif

                            <p class="product-price">
                                TZS {{ number_format($item->unit_price, 2) }}
                            </p>

                            @if ($item->product && $item->product->size_volume)
                                <div class="product-size">
                                    Size: {{ $item->product->size_volume }}
                                </div>
                            @endif

                            @if ($isUnavailable)
                                <span class="unavailable-label">Unavailable</span>
                                <div class="unavailable-message">
                                    This product is no longer available.
                                    Remove it before proceeding to checkout.
                                </div>
                            @endif

                        </div>

                        <div class="cart-actions">

                            <div class="quantity">
                                <form action="{{ route('cart.decrease', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" aria-label="Decrease quantity">−</button>
                                </form>

                                <span class="quantity-value">
                                    {{ $item->quantity }}
                                </span>

                                <form action="{{ route('cart.increase', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" aria-label="Increase quantity">+</button>
                                </form>
                            </div>

                            <div class="subtotal">
                                TZS {{ number_format($subtotal, 2) }}
                            </div>

                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="remove-button">
                                    Remove
                                </button>
                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            <aside class="summary">

                <h2>Order summary</h2>

                <div class="summary-row">
                    <span>Items</span>
                    <span>{{ $cart->items->sum('quantity') }}</span>
                </div>

                <div class="summary-row">
                    <span>Product subtotal</span>
                    <span>TZS {{ number_format($total, 2) }}</span>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <span>Calculated at checkout</span>
                </div>

                <hr class="summary-divider">

                <div class="summary-total">
                    <span>Estimated total</span>
                    <span>TZS {{ number_format($total, 2) }}</span>
                </div>

                @if ($hasUnavailableProducts)

                    <div class="warning">
                        <span class="warning-title">Checkout unavailable</span>
                        <p>
                            Your cart contains products that are no longer available.
                            Remove them before proceeding to checkout.
                        </p>
                    </div>

                    <span class="checkout-disabled">Checkout Unavailable</span>

                @else

                    <a href="{{ route('checkout') }}" class="checkout-button">
                        Proceed to Checkout ↗
                    </a>

                @endif

            </aside>

        </div>

    @endif

</main>

<footer class="footer">
    <div class="footer-inner">

        <div class="footer-main">

            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-name">Ali Africa</span>
                    <span class="brand-caption">The Bottle House</span>
                </a>

                <p class="footer-description">
                    A destination for discovering spirits,
                    wines and exceptional drinks.
                </p>
            </div>

            <div class="footer-note">
                Discover the collection.<br>
                Choose responsibly.
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Ali Africa. All rights reserved.</p>
            <p>Please enjoy responsibly. 18+ only.</p>
        </div>

    </div>
</footer>

</body>
</html>
