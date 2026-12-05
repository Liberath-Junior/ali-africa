<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} — Ali Africa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <style>
        :root {
            --oxblood: #642b35;
            --oxblood-dark: #492029;
            --ink: #282523;
            --muted: #827b75;
            --stone: #f4f0e9;
            --paper: #faf8f4;
            --line: #e7e0d7;
            --white: #fff;
            --green: #466b4c;
            --red: #a43c3c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        /* HEADER */

        .header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(250, 248, 244, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            max-width: 1400px;
            margin: auto;
            padding: 20px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--oxblood);
        }

        .logo-caption {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 2.4px;
            text-transform: uppercase;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .back-home {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .back-home:hover {
            color: var(--oxblood);
        }

        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 19px;
            background: var(--oxblood);
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease;
        }

        .cart-link:hover {
            background: var(--oxblood-dark);
        }

        /* PAGE */

        .page {
            max-width: 1400px;
            margin: auto;
            padding: 35px 6% 90px;
        }

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 11px;
            margin-bottom: 32px;
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb a:hover {
            color: var(--oxblood);
        }

        .breadcrumb .separator {
            color: #b8afa5;
        }

        .breadcrumb .current {
            color: var(--ink);
            font-weight: 600;
        }

        /* PRODUCT LAYOUT */

        .product-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
            gap: clamp(45px, 7vw, 105px);
            align-items: start;
        }

        /* IMAGE */

        .image-column {
            position: sticky;
            top: 110px;
        }

        .image-stage {
            min-height: 620px;
            padding: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--stone);
            position: relative;
            overflow: hidden;
        }

        .image-stage::before {
            content: "";
            position: absolute;
            width: 65%;
            height: 65%;
            border: 1px solid rgba(100, 43, 53, .10);
            border-radius: 50%;
        }

        .image-stage img {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            height: 520px;
            object-fit: contain;
        }

        .image-caption {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-top: 15px;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        /* DETAILS */

        .details {
            padding-top: 22px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            color: var(--oxblood);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 27px;
            height: 1px;
            background: var(--oxblood);
        }

        .product-name {
            margin: 0;
            max-width: 600px;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(46px, 5.3vw, 72px);
            font-weight: 400;
            line-height: .98;
            letter-spacing: -.8px;
        }

        .description {
            max-width: 510px;
            margin: 24px 0 32px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* PRICE */

        .price-section {
            padding: 25px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .price-label {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .price {
            color: var(--oxblood);
            font-size: 31px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .currency {
            margin-right: 5px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* PRODUCT INFORMATION */

        .product-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            padding: 25px 0;
            border-bottom: 1px solid var(--line);
        }

        .meta-label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .meta-value {
            color: var(--ink);
            font-size: 14px;
            font-weight: 600;
        }

        /* AVAILABILITY */

        .availability {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 25px 0;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        .availability-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--green);
        }

        .availability.unavailable {
            color: var(--red);
        }

        .availability.unavailable .availability-dot {
            background: var(--red);
        }

        /* CART */

        .cart-form {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .quantity-heading {
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
        }

        .purchase-controls {
            display: flex;
            gap: 12px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            height: 54px;
            border: 1px solid var(--line);
            background: white;
        }

        .quantity-control button {
            width: 42px;
            height: 100%;
            border: 0;
            background: transparent;
            color: var(--ink);
            font-size: 19px;
            cursor: pointer;
        }

        .quantity-control button:hover {
            background: var(--stone);
        }

        .quantity-control input {
            width: 35px;
            height: 100%;
            padding: 0;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--ink);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .add-button {
            flex: 1;
            min-height: 54px;
            padding: 14px 20px;
            border: 0;
            background: var(--oxblood);
            color: white;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease;
        }

        .add-button:hover {
            background: var(--oxblood-dark);
        }

        .unavailable-box {
            padding: 18px;
            border: 1px solid #ead1d1;
            background: #f9eeee;
            color: var(--red);
            font-size: 13px;
            line-height: 1.7;
        }

        /* SERVICE NOTE */

        .service-note {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .service-mark {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 30px;
            height: 30px;
            border: 1px solid var(--line);
            color: var(--oxblood);
            font-size: 13px;
        }

        .service-note strong {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .service-note p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* BOTTOM */

        .bottom-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 45px;
            color: var(--oxblood);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .bottom-link:hover {
            gap: 15px;
        }

        .responsible-note {
            margin-top: 75px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .product-layout {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .image-column {
                position: static;
            }

            .image-stage {
                min-height: 480px;
            }

            .image-stage img {
                height: 410px;
            }

            .details {
                padding-top: 5px;
            }

            .product-name {
                max-width: 700px;
            }
        }

        @media (max-width: 600px) {
            .header-inner {
                padding: 16px 5%;
            }

            .header-right {
                gap: 14px;
            }

            .back-home {
                display: none;
            }

            .logo {
                font-size: 21px;
            }

            .cart-link {
                padding: 11px 14px;
                font-size: 12px;
            }

            .page {
                padding: 23px 5% 55px;
            }

            .breadcrumb {
                margin-bottom: 22px;
                font-size: 10px;
                gap: 7px;
            }

            .image-stage {
                min-height: 350px;
                padding: 25px;
            }

            .image-stage img {
                height: 300px;
            }

            .image-caption {
                font-size: 8px;
            }

            .product-name {
                font-size: 49px;
            }

            .description {
                margin: 18px 0 25px;
                font-size: 13px;
            }

            .price {
                font-size: 28px;
            }

            .product-meta {
                gap: 15px;
            }

            .purchase-controls {
                gap: 8px;
            }

            .quantity-control button {
                width: 36px;
            }

            .quantity-control input {
                width: 28px;
            }

            .add-button {
                padding: 12px 8px;
                font-size: 10px;
            }

            .responsible-note {
                margin-top: 50px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="header-inner">

        <a href="{{ route('home') }}" class="logo">
            Ali <span>Africa</span>
            <span class="logo-caption">The Bottle House</span>
        </a>

        <div class="header-right">
            <a href="{{ route('home') }}" class="back-home">
                Continue exploring
            </a>

            <a href="{{ route('cart.index') }}" class="cart-link">
                Cart <span>→</span>
            </a>
        </div>

    </div>
</header>

<main class="page">

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>

        <span class="separator">/</span>

        @if ($product->category)
            <a href="{{ route('category', $product->category) }}">
                {{ $product->category->name }}
            </a>

            <span class="separator">/</span>
        @endif

        <span class="current">{{ $product->name }}</span>
    </nav>

    <section class="product-layout">

        <!-- PRODUCT IMAGE -->

        <div class="image-column">

            <div class="image-stage">
                @if ($product->image)
                    <img
                        src="{{ $product->imageUrl(1200) }}"
                        alt="{{ $product->name }}"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                @else
                    <div style="position:relative; z-index:1; color:#827b75; text-align:center;">
                        <p style="font-family:'Instrument Serif',serif; font-size:30px;">
                            {{ $product->name }}
                        </p>
                        <p style="font-size:11px;">Product image unavailable</p>
                    </div>
                @endif
            </div>

            <div class="image-caption">
                <span>Ali Africa Selection</span>
                <span>01 / Product Detail</span>
            </div>

        </div>

        <!-- PRODUCT DETAILS -->

        <div class="details">

            <div class="eyebrow">
                {{ $product->category?->name ?? 'Our Selection' }}
            </div>

            <h1 class="product-name">
                {{ $product->name }}
            </h1>

            @if ($product->description)
                <p class="description">
                    {{ $product->description }}
                </p>
            @endif

            <!-- PRICE -->

            <div class="price-section">
                <div class="price-label">Our Price</div>

                <div class="price">
                    <span class="currency">TZS</span>{{ number_format($product->price, 2) }}
                </div>
            </div>

            <!-- PRODUCT INFORMATION -->

            <div class="product-meta">

                <div>
                    <span class="meta-label">Size / Volume</span>

                    <span class="meta-value">
                        {{ $product->size_volume ?: 'Not specified' }}
                    </span>
                </div>

                <div>
                    <span class="meta-label">Collection</span>

                    <span class="meta-value">
                        {{ $product->category?->name ?? 'Ali Africa' }}
                    </span>
                </div>

            </div>

            <!-- AVAILABILITY AND CART -->

            @if ($product->is_available)

                <div class="availability">
                    <span class="availability-dot"></span>
                    <span>Available to order</span>
                </div>

                <form
                    action="{{ route('cart.add', $product) }}"
                    method="POST"
                    class="cart-form"
                >
                    @csrf

                    <label for="quantity" class="quantity-heading">
                        Select quantity
                    </label>

                    <div class="purchase-controls">

                        <div class="quantity-control">

                            <button
                                type="button"
                                onclick="changeQuantity(-1)"
                                aria-label="Decrease quantity"
                            >
                                −
                            </button>

                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="99"
                                readonly
                            >

                            <button
                                type="button"
                                onclick="changeQuantity(1)"
                                aria-label="Increase quantity"
                            >
                                +
                            </button>

                        </div>

                        <button type="submit" class="add-button">
                            Add to Cart →
                        </button>

                    </div>

                </form>

            @else

                <div class="availability unavailable">
                    <span class="availability-dot"></span>
                    <span>Currently unavailable</span>
                </div>

                <div class="unavailable-box">
                    This product is currently unavailable for purchase.
                    Please explore our other selections.
                </div>

            @endif

            <!-- SERVICE INFORMATION -->

            <div class="service-note">
                <div class="service-mark">↗</div>

                <div>
                    <strong>Delivery arranged by Ali Africa</strong>
                    <p>
                        Your order will be coordinated by our team.
                        Delivery details are provided during checkout.
                    </p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="bottom-link">
                ← Explore more selections
            </a>

        </div>

    </section>

    <div class="responsible-note">
        Please enjoy responsibly. Alcohol products are intended for adults aged 18 and above.
    </div>

</main>

<script>
    function changeQuantity(amount) {
        const input = document.getElementById('quantity');

        const current = parseInt(input.value, 10) || 1;
        const next = current + amount;

        if (next >= 1 && next <= 99) {
            input.value = next;
        }
    }
</script>

</body>
</html>
