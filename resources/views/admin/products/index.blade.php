<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products — Ali Africa Admin</title>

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
            --rule: #d9d1c7;
            --wine: #642b35;
            --wine-dark: #411b24;
            --amber: #b47b3c;
            --sage: #4a6b52;
            --red: #a43c3c;
            --stone: #ebe7df;
            --soft-sage: #e8ede4;
            --soft-wine: #eee4e2;
            --soft-red: #f3e4e2;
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

        /* ADMIN HEADER */
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(243, 240, 233, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }

        .admin-header-inner {
            max-width: 1440px;
            min-height: 78px;
            margin: auto;
            padding: 0 5.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .admin-brand { display: flex; align-items: center; gap: 14px; }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wine);
            color: white;
            font-family: 'Instrument Serif', serif;
            font-size: 22px;
        }

        .admin-brand-name {
            font-family: 'Instrument Serif', serif;
            font-size: 21px;
            line-height: 1;
            letter-spacing: -.3px;
        }

        .admin-brand-caption {
            color: var(--wine);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ghost-link {
            padding: 10px 15px;
            border: 1px solid var(--rule);
            background: transparent;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background .2s, color .2s, border-color .2s;
        }

        .ghost-link:hover {
            background: var(--wine);
            border-color: var(--wine);
            color: white;
        }

        .logout-btn {
            border: 1px solid var(--rule);
            background: transparent;
            color: var(--ink);
            padding: 10px 15px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background .2s, color .2s, border-color .2s;
        }

        .logout-btn:hover {
            background: var(--wine);
            border-color: var(--wine);
            color: white;
        }

        /* PAGE */
        .admin-container {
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

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(42px, 5vw, 60px);
            font-weight: 400;
            line-height: 1;
            letter-spacing: -.8px;
            margin-bottom: 14px;
        }

        .page-header h1 em {
            color: var(--wine);
            font-weight: 400;
            font-style: italic;
        }

        .page-header p {
            max-width: 520px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: var(--wine);
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            white-space: nowrap;
            transition: background .2s;
        }

        .primary-btn:hover { background: var(--wine-dark); }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.6;
            border-left: 3px solid var(--sage);
            background: var(--soft-sage);
            color: var(--sage);
        }

        .alert strong { font-weight: 700; }

        /* PRODUCT LIST */
        .product-list {
            display: flex;
            flex-direction: column;
            border-top: 1px solid var(--rule);
        }

        .product-row {
            display: grid;
            grid-template-columns: 130px minmax(0, 1fr) auto;
            gap: 28px;
            align-items: flex-start;
            padding: 26px 0;
            border-bottom: 1px solid var(--rule);
        }

        .product-thumb {
            width: 130px;
            height: 130px;
            background: var(--stone);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-thumb img {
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
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
            font-weight: 400;
            line-height: 1.05;
            margin-bottom: 12px;
        }

        .product-description {
            max-width: 620px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            max-width: 640px;
        }

        .meta-label {
            display: block;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .meta-value { font-size: 12px; }

        .price-value {
            font-family: 'Instrument Serif', serif;
            font-size: 17px;
            color: var(--wine);
            line-height: 1;
        }

        /* STATUS PILLS */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .pill .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .pill-sage { background: var(--soft-sage); color: var(--sage); }
        .pill-sage .dot { background: var(--sage); }

        .pill-wine { background: var(--soft-wine); color: var(--wine); }
        .pill-wine .dot { background: var(--wine); }

        .pill-red { background: var(--soft-red); color: var(--red); }
        .pill-red .dot { background: var(--red); }

        .pill-muted {
            background: var(--paper);
            color: var(--muted);
            border: 1px solid var(--line);
        }
        .pill-muted .dot { background: var(--muted); }

        /* ROW ACTIONS */
        .row-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 160px;
        }

        .btn-edit {
            display: block;
            text-align: center;
            padding: 11px 14px;
            border: 1px solid var(--rule);
            background: transparent;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background .2s, border-color .2s, color .2s;
        }

        .btn-edit:hover {
            background: var(--paper);
            border-color: var(--wine);
            color: var(--wine);
        }

        .btn-toggle {
            padding: 11px 14px;
            border: 0;
            background: var(--wine);
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background .2s;
        }

        .btn-toggle:hover { background: var(--wine-dark); }

        .btn-toggle.activate {
            background: var(--sage);
        }

        .btn-toggle.activate:hover {
            background: #3a5641;
        }

        /* EMPTY */
        .empty {
            padding: 80px 30px;
            background: var(--white);
            border: 1px solid var(--line);
            text-align: center;
        }

        .empty-icon {
            width: 66px;
            height: 66px;
            margin: 0 auto 22px;
            border: 1px solid var(--line);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--wine);
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
        }

        .empty h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 32px;
            font-weight: 400;
            margin-bottom: 10px;
        }

        .empty p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .product-row {
                grid-template-columns: 100px minmax(0, 1fr);
                gap: 20px;
            }
            .product-thumb { width: 100px; height: 100px; }
            .row-actions { grid-column: 1 / -1; flex-direction: row; }
            .row-actions > * { flex: 1; }
        }

        @media (max-width: 760px) {
            .admin-header-inner { min-height: 70px; padding: 0 20px; }
            .admin-brand-name { font-size: 19px; }
            .admin-brand-caption { font-size: 7px; letter-spacing: 2px; }
            .brand-mark { width: 36px; height: 36px; font-size: 18px; }
            .header-actions { gap: 8px; }
            .ghost-link { display: none; }

            .admin-container { padding: 40px 20px 65px; }

            .page-header { flex-direction: column; align-items: flex-start; gap: 16px; }
            .page-header h1 { font-size: 40px; }

            .product-row { padding: 22px 0; }
            .product-name { font-size: 22px; }
            .product-meta { gap: 16px; }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <div class="admin-header-inner">

        <div class="admin-brand">
            <div class="brand-mark">A</div>
            <div>
                <p class="admin-brand-name">Ali Africa</p>
                <p class="admin-brand-caption">Admin Dashboard</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.orders.index') }}" class="ghost-link">
                Orders
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Sign out</button>
            </form>
        </div>

    </div>
</header>

<main class="admin-container">

    <div class="section-topline">
        <p class="section-kicker">Inventory</p>
        <span class="section-number">02 / PRODUCTS</span>
    </div>

    <div class="page-header">
        <div>
            <h1>The <em>collection.</em></h1>
            <p>
                Manage every bottle in the Ali Africa selection — review
                details, edit information, or update availability.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="primary-btn">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            <strong>✓</strong> &nbsp;{{ session('success') }}
        </div>
    @endif

    @forelse($products as $product)

        <div class="product-list">
            <article class="product-row">

                <div class="product-thumb">
                    <img
                        src="{{ $product->imageUrl(300) }}"
                        alt="{{ $product->name }}"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div class="product-info">

                    <p class="product-category">
                        {{ $product->category->name }}
                    </p>

                    <h2 class="product-name">
                        {{ $product->name }}
                    </h2>

                    <p class="product-description">
                        {{ $product->description }}
                    </p>

                    <div class="product-meta">

                        <div>
                            <span class="meta-label">Price</span>
                            <span class="price-value">
                                TZS {{ number_format($product->price, 2) }}
                            </span>
                        </div>

                        <div>
                            <span class="meta-label">Size</span>
                            <span class="meta-value">
                                {{ $product->size_volume ?? 'Not specified' }}
                            </span>
                        </div>

                        <div>
                            <span class="meta-label">Availability</span>
                            @if($product->is_available)
                                <span class="pill pill-sage">
                                    <span class="dot"></span> Available
                                </span>
                            @else
                                <span class="pill pill-muted">
                                    <span class="dot"></span> Unavailable
                                </span>
                            @endif
                        </div>

                        <div>
                            <span class="meta-label">Status</span>
                            @if($product->is_active)
                                <span class="pill pill-sage">
                                    <span class="dot"></span> Active
                                </span>
                            @else
                                <span class="pill pill-red">
                                    <span class="dot"></span> Inactive
                                </span>
                            @endif
                        </div>

                    </div>

                </div>

                <div class="row-actions">

                    <a
                        href="{{ route('admin.products.edit', $product) }}"
                        class="btn-edit"
                    >
                        Edit Product
                    </a>

                    <form
                        action="{{ route('admin.products.toggle-active', $product) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn-toggle {{ $product->is_active ? '' : 'activate' }}"
                        >
                            {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>

                </div>

            </article>
        </div>

    @empty

        <div class="empty">
            <div class="empty-icon">↗</div>
            <h2>No products yet.</h2>
            <p>
                Add your first bottle to begin building the collection.
            </p>
            <a href="{{ route('admin.products.create') }}" class="primary-btn">
                + Add Product
            </a>
        </div>

    @endforelse

</main>

</body>
</html>
