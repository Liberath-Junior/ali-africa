<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmed — Ali Africa</title>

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
            --sage: #4a6b52;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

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

        /* SUCCESS HERO */
        .success-hero {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 50px;
        }

        .success-mark {
            width: 72px;
            height: 72px;
            margin: 0 auto 26px;
            border: 1px solid var(--wine);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--wine);
            font-size: 26px;
            font-family: 'Instrument Serif', serif;
        }

        .success-hero h1 {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(42px, 5.5vw, 64px);
            font-weight: 400;
            line-height: .98;
            letter-spacing: -.8px;
            margin-bottom: 18px;
        }

        .success-hero h1 em {
            color: var(--wine);
            font-weight: 400;
            font-style: italic;
        }

        .success-hero p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.85;
            max-width: 540px;
            margin: 0 auto;
        }

        /* REFERENCE CARD */
        .reference-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 28px 34px;
            background: var(--wine-dark);
            color: white;
            margin-bottom: 32px;
            border-left: 4px solid var(--amber);
        }

        .reference-label {
            color: #d6ad7e;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .reference-number {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 400;
            letter-spacing: .5px;
            line-height: 1;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .22);
            color: #f3e4d2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .status-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--amber);
        }

        /* GRID */
        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 30px;
            align-items: start;
        }

        .stack {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* CARD */
        .card {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 32px;
        }

        .card-title {
            font-family: 'Instrument Serif', serif;
            font-size: 28px;
            font-weight: 400;
            margin-bottom: 22px;
            line-height: 1.1;
        }

        /* ITEMS */
        .order-items { border-top: 1px solid var(--line); }

        .order-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
        }

        .order-item:last-child { border-bottom: none; padding-bottom: 0; }

        .order-image {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            background: var(--stone);
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .order-image.placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 18px;
        }

        .item-details { flex: 1; min-width: 0; }

        .item-name {
            font-family: 'Instrument Serif', serif;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .item-meta { color: var(--muted); font-size: 11px; }

        .item-total {
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            text-align: right;
        }

        /* INFO */
        .info-group {
            padding: 14px 0;
            border-bottom: 1px solid var(--line);
        }

        .info-group:first-child { padding-top: 0; }
        .info-group:last-child { border-bottom: none; padding-bottom: 0; }

        .info-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-value { font-size: 13px; line-height: 1.65; }

        /* SUMMARY */
        .summary { position: sticky; top: 110px; }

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

        .next-step {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 22px;
            padding: 16px;
            background: var(--paper);
            border-left: 2px solid var(--wine);
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        .next-step-icon {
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

        .next-step strong { color: var(--ink); font-weight: 700; }

        /* ACTIONS */
        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 15px 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            transition: background .2s, color .2s, border-color .2s;
        }

        .btn-primary {
            background: var(--wine);
            color: white;
            border: 1px solid var(--wine);
        }

        .btn-primary:hover {
            background: var(--wine-dark);
            border-color: var(--wine-dark);
        }

        .btn-secondary {
            background: transparent;
            color: var(--ink);
            border: 1px solid #cfc5ba;
        }

        .btn-secondary:hover {
            background: var(--paper);
            border-color: var(--wine);
            color: var(--wine);
        }

        .thank-you {
            text-align: center;
            margin-top: 55px;
            padding-top: 30px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        /* FOOTER */
        .footer { background: #251d1d; color: #f5eee7; }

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
            .content-grid { grid-template-columns: 1fr; }
            .summary { position: static; }
        }

        @media (max-width: 760px) {
            .announcement { font-size: 8px; letter-spacing: 1.2px; }
            .header-inner { min-height: 70px; padding: 0 20px; grid-template-columns: 1fr auto; }
            .brand-name { font-size: 27px; }
            .navigation { display: none; }
            .cart-link { padding: 10px 12px; font-size: 9px; }
            .page { padding: 40px 20px 65px; }
            .success-hero h1 { font-size: 40px; }
            .reference-card { padding: 22px 24px; flex-direction: column; align-items: flex-start; }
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
        <p class="section-kicker">Order confirmed</p>
        <span class="section-number">04 / CONFIRMATION</span>
    </div>

    <section class="success-hero">
        <div class="success-mark">✓</div>
        <h1>Thank you, your order is <em>placed.</em></h1>
        <p>
            We've received your order and will review it shortly.
            Our team will confirm the details and arrange delivery
            using the phone number you provided.
        </p>
    </section>

    <section class="reference-card">
        <div>
            <p class="reference-label">Order reference</p>
            <p class="reference-number">{{ $order->order_reference }}</p>
        </div>

        <div class="status-pill">
            <span class="dot"></span>
            {{ str_replace('_', ' ', $order->status) }}
        </div>
    </section>

    <div class="content-grid">

        <!-- LEFT -->
        <div class="stack">

            <section class="card">
                <h2 class="card-title">Your order</h2>

                <div class="order-items">
                    @foreach ($order->items as $item)
                        <div class="order-item">

                            @if ($item->product)
                                <img
                                    src="{{ $item->product->imageUrl(200) }}"
                                    alt="{{ $item->product_name }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @else
                                <div class="order-image placeholder">↗</div>
                            @endif

                            <div class="item-details">
                                <p class="item-name">{{ $item->product_name }}</p>
                                <p class="item-meta">
                                    {{ $item->quantity }} ×
                                    TZS {{ number_format($item->unit_price, 2) }}
                                </p>
                            </div>

                            <div class="item-total">
                                TZS {{ number_format($item->subtotal, 2) }}
                            </div>

                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Delivery information</h2>

                <div class="info-group">
                    <p class="info-label">Customer</p>
                    <p class="info-value">{{ $order->customer_name }}</p>
                </div>

                <div class="info-group">
                    <p class="info-label">Phone</p>
                    <p class="info-value">{{ $order->customer_phone }}</p>
                </div>

                <div class="info-group">
                    <p class="info-label">Delivery address</p>
                    <p class="info-value">{{ $order->delivery_address }}</p>
                </div>

                @if ($order->additional_info)
                    <div class="info-group">
                        <p class="info-label">Additional information</p>
                        <p class="info-value">{{ $order->additional_info }}</p>
                    </div>
                @endif
            </section>

        </div>

        <!-- RIGHT -->
        <aside>
            <section class="card summary">

                <h2 class="card-title">Order summary</h2>

                <div class="summary-row">
                    <span>Products</span>
                    <strong>TZS {{ number_format($order->product_total, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <strong>TZS {{ number_format($order->delivery_fee, 2) }}</strong>
                </div>

                <div class="summary-row total-row">
                    <span>Total</span>
                    <strong>TZS {{ number_format($order->final_total, 2) }}</strong>
                </div>

                <div class="next-step">
                    <span class="next-step-icon">✓</span>
                    <div>
                        <strong>What happens next?</strong><br>
                        Your order is currently
                        <strong>{{ $order->status }}</strong>.
                        Ali Africa will review and confirm your order
                        before delivery.
                    </div>
                </div>

            </section>

            <div class="actions">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    Continue Shopping
                </a>
                <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                    View Cart
                </a>
            </div>
        </aside>

    </div>

    <p class="thank-you">Thank you for choosing Ali Africa</p>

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
