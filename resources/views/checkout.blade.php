<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout — Ali Africa</title>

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
        button, input, textarea { font: inherit; }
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color .2s;
        }

        .back-link:hover { color: var(--wine); }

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
            max-width: 520px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* CHECKOUT LAYOUT */
        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 400px;
            gap: 30px;
            align-items: start;
        }

        .checkout-col {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* CARDS */
        .card {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 32px;
        }

        .card-title {
            font-family: 'Instrument Serif', serif;
            font-size: 28px;
            font-weight: 400;
            margin-bottom: 8px;
            line-height: 1.1;
        }

        .card-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 26px;
            max-width: 480px;
        }

        /* ERROR SUMMARY */
        .error-summary {
            margin-bottom: 30px;
            padding: 18px 20px;
            background: var(--red-soft);
            border-left: 3px solid var(--red);
            color: var(--red);
            font-size: 12px;
            line-height: 1.7;
        }

        .error-summary strong {
            display: block;
            margin-bottom: 8px;
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .error-summary ul {
            padding-left: 18px;
            margin: 0;
        }

        /* FIELDS */
        .field { margin-bottom: 22px; }

        .field:last-child { margin-bottom: 0; }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .required { color: var(--wine); }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            background: var(--paper);
            border: 1px solid #d9d1c7;
            color: var(--ink);
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input { height: 48px; }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }

        input::placeholder,
        textarea::placeholder {
            color: #a49b91;
        }

        input:focus,
        textarea:focus {
            background: var(--white);
            border-color: var(--wine);
            box-shadow: 0 0 0 3px rgba(100, 43, 53, .08);
        }

        .field-hint {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .field-error {
            margin-top: 7px;
            color: var(--red);
            font-size: 11px;
            font-weight: 600;
        }

        /* ORDER ITEMS */
        .order-items {
            border-top: 1px solid var(--line);
            margin-top: 10px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
        }

        .order-item:last-child { border-bottom: none; }

        .order-image {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            background: var(--stone);
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .item-details { flex: 1; min-width: 0; }

        .item-name {
            margin-bottom: 5px;
            font-family: 'Instrument Serif', serif;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.15;
        }

        .item-meta {
            color: var(--muted);
            font-size: 11px;
        }

        .item-price {
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            text-align: right;
        }

        /* SUMMARY */
        .summary {
            position: sticky;
            top: 110px;
        }

        .summary h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 28px;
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

        .summary-row strong {
            color: var(--ink);
            font-weight: 600;
        }

        .summary-row.total-row {
            border-top: 1px solid var(--line);
            margin-top: 6px;
            padding-top: 18px;
            align-items: baseline;
        }

        .summary-row.total-row span:first-child {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--ink);
        }

        .summary-row.total-row strong {
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
            color: var(--wine);
            font-weight: 400;
        }

        .delivery-note {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin: 22px 0;
            padding: 16px;
            background: var(--paper);
            border-left: 2px solid var(--amber);
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .delivery-note-icon {
            flex: 0 0 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wine);
            color: white;
            font-size: 11px;
            border-radius: 50%;
        }

        .place-order-button {
            width: 100%;
            padding: 15px;
            border: 0;
            background: var(--wine);
            color: white;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .place-order-button:hover {
            background: var(--wine-dark);
            transform: translateY(-1px);
        }

        .checkout-note {
            margin-top: 14px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* FOOTER */
        .footer {
            background: #251d1d;
            color: #f5eee7;
        }

        .footer-inner {
            max-width: 1440px;
            margin: auto;
            padding: 40px 5.5% 25px;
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
            .checkout-layout { grid-template-columns: 1fr; }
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

            .card { padding: 24px; }
            .card-title { font-size: 24px; }

            .order-item { align-items: flex-start; }
            .order-image { width: 58px; height: 58px; }

            .footer-inner { padding: 35px 20px 22px; }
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
            <a href="{{ route('cart.index') }}">Cart</a>
            <a href="{{ route('home') }}#products">The Collection</a>
        </nav>

        <div class="header-actions">
            <a href="{{ route('cart.index') }}" class="cart-link">
                <span class="cart-symbol">↗</span>
                Back to Cart
            </a>
        </div>

    </div>
</header>

<main class="page">

    <a href="{{ route('cart.index') }}" class="back-link">
        ← Back to Cart
    </a>

    <div class="section-topline">
        <p class="section-kicker">Secure checkout</p>
        <span class="section-number">03 / CHECKOUT</span>
    </div>

    <div class="page-heading">
        <h1>Complete your <em>order.</em></h1>
        <p>
            Enter your delivery details and review your order
            before placing it. Your order will be confirmed by our team.
        </p>
    </div>

    @if ($errors->any())

        <div class="error-summary">
            <strong>Please check the information below.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif

    <form action="{{ route('checkout.place') }}" method="POST">

        @csrf

        <div class="checkout-layout">

            <!-- LEFT COLUMN -->
            <div class="checkout-col">

                <!-- DELIVERY DETAILS -->
                <section class="card">

                    <h2 class="card-title">Delivery details</h2>

                    <p class="card-description">
                        Tell us where and how we can reach you.
                    </p>

                    <div class="field">
                        <label for="customer_name">
                            Full name <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >

                        @error('customer_name')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="customer_phone">
                            Phone number <span class="required">*</span>
                        </label>

                        <input
                            type="tel"
                            id="customer_phone"
                            name="customer_phone"
                            value="{{ old('customer_phone') }}"
                            placeholder="e.g. 07XX XXX XXX"
                            autocomplete="tel"
                            required
                        >

                        <div class="field-hint">
                            We may use this number to contact you about your order.
                        </div>

                        @error('customer_phone')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="delivery_address">
                            Delivery address <span class="required">*</span>
                        </label>

                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            placeholder="Enter your area, street, building, landmark or other useful directions..."
                            autocomplete="street-address"
                            required
                        >{{ old('delivery_address') }}</textarea>

                        @error('delivery_address')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="additional_info">Additional information</label>

                        <textarea
                            id="additional_info"
                            name="additional_info"
                            placeholder="Any special delivery instructions? This is optional."
                        >{{ old('additional_info') }}</textarea>

                        @error('additional_info')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </section>

                <!-- ORDER ITEMS -->
                <section class="card">

                    <h2 class="card-title">Your items</h2>

                    <p class="card-description">
                        Review the bottles you are ordering.
                    </p>

                    <div class="order-items">

                        @foreach ($cart->items as $item)

                            <div class="order-item">

                                <img
                                    src="{{ $item->product->imageUrl(200) }}"
                                    alt="{{ $item->product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                >

                                <div class="item-details">
                                    <p class="item-name">
                                        {{ $item->product->name }}
                                    </p>

                                    <p class="item-meta">
                                        {{ $item->quantity }} ×
                                        TZS {{ number_format($item->unit_price, 2) }}
                                    </p>
                                </div>

                                <div class="item-price">
                                    TZS {{ number_format($item->unit_price * $item->quantity, 2) }}
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            </div>

            <!-- RIGHT COLUMN -->
            <aside class="card summary">

                <h2>Order summary</h2>

                <div class="summary-row">
                    <span>Products</span>
                    <strong>TZS {{ number_format($total, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <strong>TZS 0.00</strong>
                </div>

                <div class="summary-row total-row">
                    <span>Total</span>
                    <strong>TZS {{ number_format($total, 2) }}</strong>
                </div>

                <div class="delivery-note">
                    <span class="delivery-note-icon">✓</span>
                    <span>
                        Your order will be reviewed and confirmed
                        by Ali Africa before delivery.
                    </span>
                </div>

                <button type="submit" class="place-order-button">
                    Place Order →
                </button>

                <p class="checkout-note">
                    By placing this order, you confirm that the
                    information provided is correct. Please enjoy responsibly. 18+ only.
                </p>

            </aside>

        </div>

    </form>

</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Ali Africa. All rights reserved.</p>
            <p>Please enjoy responsibly. 18+ only.</p>
        </div>
    </div>
</footer>

</body>
</html>
