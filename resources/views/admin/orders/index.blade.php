<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders — Ali Africa Admin</title>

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
            --amber-ink: #8a5a26;
            --sage: #4a6b52;
            --red: #a43c3c;
            --soft-amber: #f3ead9;
            --soft-wine: #eee4e2;
            --soft-sage: #e8ede4;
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
        button, input { font-family: inherit; }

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

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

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
            letter-spacing: -.5px;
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

        .logout-btn {
            border: 1px solid var(--rule);
            background: transparent;
            color: var(--ink);
            padding: 11px 16px;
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

        .date-label {
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            white-space: nowrap;
            padding-bottom: 4px;
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            border-top: 1px solid var(--rule);
            margin-bottom: 50px;
        }

        .stat-card {
            padding: 26px 24px 24px;
            border-right: 1px solid var(--rule);
            border-bottom: 1px solid var(--rule);
        }

        .stat-card:last-child { border-right: none; }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .stat-value {
            font-family: 'Instrument Serif', serif;
            font-size: 46px;
            line-height: 1;
            margin: 14px 0 8px;
            color: var(--ink);
            letter-spacing: -1px;
        }

        .stat-description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .stat-orange .stat-value { color: var(--amber-ink); }
        .stat-wine .stat-value { color: var(--wine); }
        .stat-sage .stat-value { color: var(--sage); }

        /* ALERTS */
        .alert {
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.6;
            border-left: 3px solid;
        }

        .alert strong { font-weight: 700; }

        .alert-success {
            background: var(--soft-sage);
            border-color: var(--sage);
            color: var(--sage);
        }

        .alert-error {
            background: var(--soft-red);
            border-color: var(--red);
            color: var(--red);
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .toolbar-title {
            font-family: 'Instrument Serif', serif;
            font-size: 24px;
            font-weight: 400;
        }

        .toolbar-count {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            margin-left: 8px;
            background: var(--soft-wine);
            color: var(--wine);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            vertical-align: middle;
            font-family: 'DM Sans', sans-serif;
        }

        .search {
            width: 260px;
            padding: 11px 14px;
            background: var(--white);
            border: 1px solid var(--rule);
            color: var(--ink);
            font-size: 12px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .search:focus {
            border-color: var(--wine);
            box-shadow: 0 0 0 3px rgba(100, 43, 53, .08);
        }

        /* ORDER LIST */
        .orders {
            display: flex;
            flex-direction: column;
            border-top: 1px solid var(--rule);
        }

        .order-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.1fr 1.1fr auto;
            gap: 22px;
            align-items: center;
            padding: 22px 8px;
            border-bottom: 1px solid var(--rule);
            transition: background .2s, padding .2s;
        }

        .order-row:hover {
            background: rgba(255, 254, 250, .55);
            padding-left: 16px;
        }

        .order-ref {
            font-family: 'Instrument Serif', serif;
            font-size: 21px;
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .order-customer {
            color: var(--muted);
            font-size: 12px;
        }

        .order-customer strong {
            color: var(--ink);
            font-weight: 600;
        }

        .info-label {
            display: block;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-value {
            color: var(--ink);
            font-size: 12px;
            line-height: 1.4;
        }

        .total-amount {
            font-family: 'Instrument Serif', serif;
            font-size: 18px;
            color: var(--wine);
            line-height: 1;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .status .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-pending { background: var(--soft-amber); color: var(--amber-ink); }
        .status-pending .dot { background: var(--amber); }

        .status-confirmed { background: var(--soft-wine); color: var(--wine); }
        .status-confirmed .dot { background: var(--wine); }

        .status-out { background: var(--paper); color: var(--ink); border: 1px solid var(--rule); }
        .status-out .dot { background: var(--wine); }

        .status-delivered { background: var(--soft-sage); color: var(--sage); }
        .status-delivered .dot { background: var(--sage); }

        .status-cancelled, .status-failed { background: var(--soft-red); color: var(--red); }
        .status-cancelled .dot, .status-failed .dot { background: var(--red); }

        /* VIEW BUTTON */
        .view-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: var(--wine);
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            white-space: nowrap;
            transition: background .2s;
        }

        .view-button:hover { background: var(--wine-dark); }

        .order-meta {
            grid-column: 1 / -1;
            padding-top: 14px;
            margin-top: 8px;
            border-top: 1px dashed var(--line);
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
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
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .order-row {
                grid-template-columns: 1.8fr 1fr 1fr auto;
            }
            .order-status-cell { grid-column: 4; grid-row: 1; justify-self: end; }
        }

        @media (max-width: 900px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stat-card:nth-child(2) { border-right: none; }
        }

        @media (max-width: 760px) {
            .admin-header-inner { min-height: 70px; padding: 0 20px; }
            .admin-brand-name { font-size: 19px; }
            .admin-brand-caption { font-size: 7px; letter-spacing: 2px; }
            .brand-mark { width: 36px; height: 36px; font-size: 18px; }

            .admin-container { padding: 40px 20px 65px; }

            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
            .page-header h1 { font-size: 40px; }

            .order-row {
                grid-template-columns: 1fr auto;
                gap: 14px;
                padding: 20px 4px;
            }
            .order-row:hover { padding-left: 4px; }

            .order-row > .order-total-cell,
            .order-row > .order-status-cell,
            .order-row > .order-action-cell { grid-column: auto; grid-row: auto; justify-self: start; }

            .view-button { width: 100%; justify-content: center; }

            .toolbar { flex-direction: column; align-items: stretch; gap: 12px; }
            .search { width: 100%; }
        }

        @media (max-width: 500px) {
            .stats { grid-template-columns: 1fr; }
            .stat-card { border-right: none; }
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

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Sign out</button>
        </form>

    </div>
</header>

<main class="admin-container">

    <div class="section-topline">
        <p class="section-kicker">Overview</p>
        <span class="section-number">01 / ORDERS</span>
    </div>

    <div class="page-header">
        <div>
            <h1>Orders <em>overview.</em></h1>
            <p>Track, review and manage customer orders.</p>
        </div>
        <div class="date-label">{{ now()->format('l, d F Y') }}</div>
    </div>

    @php
        $totalOrders = $orders->count();
        $pendingOrders = $orders->where('status', 'PENDING')->count();
        $confirmedOrders = $orders->where('status', 'CONFIRMED')->count();
        $deliveredOrders = $orders->where('status', 'DELIVERED')->count();
    @endphp

    <section class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-description">All customer orders</div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-label">Pending</div>
            <div class="stat-value">{{ $pendingOrders }}</div>
            <div class="stat-description">Awaiting confirmation</div>
        </div>

        <div class="stat-card stat-wine">
            <div class="stat-label">Confirmed</div>
            <div class="stat-value">{{ $confirmedOrders }}</div>
            <div class="stat-description">Ready for delivery</div>
        </div>

        <div class="stat-card stat-sage">
            <div class="stat-label">Delivered</div>
            <div class="stat-value">{{ $deliveredOrders }}</div>
            <div class="stat-description">Successfully completed</div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ &nbsp;<strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ! &nbsp;<strong>{{ session('error') }}</strong>
        </div>
    @endif

    <div class="toolbar">
        <div class="toolbar-title">
            Recent Orders
            <span class="toolbar-count">{{ $totalOrders }}</span>
        </div>

        <input type="search" class="search" placeholder="Search orders...">
    </div>

    @if($orders->count())

        <div class="orders">
            @foreach($orders as $order)

                @php
                    $statusClass = match ($order->status) {
                        'PENDING' => 'pending',
                        'CONFIRMED' => 'confirmed',
                        'OUT_FOR_DELIVERY' => 'out',
                        'DELIVERED' => 'delivered',
                        'CANCELLED' => 'cancelled',
                        default => 'failed',
                    };
                @endphp

                <article class="order-row">

                    <div>
                        <h2 class="order-ref">{{ $order->order_reference }}</h2>
                        <div class="order-customer">
                            <strong>{{ $order->customer_name }}</strong>
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Phone</span>
                        <div class="info-value">{{ $order->customer_phone }}</div>
                    </div>

                    <div class="order-total-cell">
                        <span class="info-label">Total</span>
                        <div class="total-amount">
                            TZS {{ number_format($order->final_total, 2) }}
                        </div>
                    </div>

                    <div class="order-status-cell">
                        <span class="info-label">Status</span>
                        <span class="status status-{{ $statusClass }}">
                            <span class="dot"></span>
                            {{ str_replace('_', ' ', $order->status) }}
                        </span>
                    </div>

                    <div class="order-action-cell">
                        <a href="{{ route('admin.orders.show', $order) }}" class="view-button">
                            View <span>→</span>
                        </a>
                    </div>

                    <div class="order-meta">
                        Placed {{ $order->created_at->format('d M Y, H:i') }}
                        · {{ $order->items->sum('quantity') }} item(s)
                    </div>

                </article>

            @endforeach
        </div>

    @else

        <div class="empty">
            <div class="empty-icon">↗</div>
            <h2>No orders yet.</h2>
            <p>
                Customer orders will appear here once customers
                place their first order.
            </p>
        </div>

    @endif

</main>

</body>
</html>
