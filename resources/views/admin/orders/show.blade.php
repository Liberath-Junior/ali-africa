<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order {{ $order->order_reference }} — Ali Africa</title>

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
        button, input, textarea { font-family: inherit; }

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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 28px;
            transition: color .2s;
        }

        .back-link:hover { color: var(--wine); }

        /* ALERTS */
        .alert {
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.7;
            border-left: 3px solid;
        }

        .alert-success {
            background: var(--soft-sage);
            border-color: var(--sage);
            color: var(--sage);
        }

        .alert-error, .alert-validation {
            background: var(--soft-red);
            border-color: var(--red);
            color: var(--red);
        }

        .alert-validation p + p { margin-top: 6px; }

        /* HEADER CARD */
        .order-header-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            padding: 28px 34px;
            background: var(--wine-dark);
            color: white;
            border-left: 4px solid var(--amber);
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .order-kicker {
            color: #d6ad7e;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .order-header-card h1 {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 400;
            letter-spacing: .5px;
            line-height: 1;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            white-space: nowrap;
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .10);
            color: #f3e4d2;
        }

        .status .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--amber);
        }

        /* LAYOUT */
        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 400px;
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
            font-size: 26px;
            font-weight: 400;
            margin-bottom: 22px;
            line-height: 1.1;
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

        /* ITEMS */
        .order-items { border-top: 1px solid var(--line); }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
        }

        .item-row:last-child { border-bottom: none; padding-bottom: 0; }

        .item-name {
            font-family: 'Instrument Serif', serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .item-meta { color: var(--muted); font-size: 11px; }

        .item-subtotal {
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            text-align: right;
        }

        .totals {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 7px 0;
            color: var(--muted);
            font-size: 12px;
        }

        .totals-row span:last-child {
            color: var(--ink);
            font-weight: 600;
        }

        .totals-row.grand {
            margin-top: 10px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            align-items: baseline;
        }

        .totals-row.grand span:first-child {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--ink);
        }

        .totals-row.grand span:last-child {
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
            color: var(--wine);
            font-weight: 400;
        }

        /* ACTIONS */
        .action-form + .action-form { margin-top: 12px; }

        .action-btn {
            width: 100%;
            padding: 14px;
            border: 0;
            background: var(--wine);
            color: white;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }

        .action-btn:hover { background: var(--wine-dark); }

        .action-btn.sage { background: var(--sage); }
        .action-btn.sage:hover { background: #3a5641; }

        .action-btn.cancel {
            background: transparent;
            color: var(--red);
            border: 1px solid #e0c4c4;
        }

        .action-btn.cancel:hover {
            background: var(--soft-red);
            border-color: var(--red);
        }

        textarea {
            width: 100%;
            min-height: 76px;
            padding: 11px 13px;
            margin-bottom: 10px;
            background: var(--paper);
            border: 1px solid var(--rule);
            color: var(--ink);
            font-size: 12px;
            line-height: 1.6;
            resize: vertical;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        textarea:focus {
            border-color: var(--wine);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(100, 43, 53, .08);
        }

        .action-note {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* ACTIVITY */
        .activity {
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
        }

        .activity:first-child { padding-top: 0; }
        .activity:last-child { border-bottom: none; padding-bottom: 0; }

        .activity-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 9px;
            background: var(--soft-wine);
            color: var(--wine);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .activity-description {
            color: var(--ink);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 8px;
        }

        .activity-meta {
            color: var(--muted);
            font-size: 11px;
        }

        .empty-text {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .detail-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 760px) {
            .admin-header-inner { min-height: 70px; padding: 0 20px; }
            .admin-brand-name { font-size: 19px; }
            .admin-brand-caption { font-size: 7px; letter-spacing: 2px; }
            .brand-mark { width: 36px; height: 36px; font-size: 18px; }
            .admin-container { padding: 40px 20px 65px; }
            .order-header-card { padding: 22px 24px; flex-direction: column; align-items: flex-start; }
            .card { padding: 24px; }
            .card-title { font-size: 22px; }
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

    <a href="{{ route('admin.orders.index') }}" class="back-link">
        ← Back to Orders
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            <strong>✓</strong> &nbsp;{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <strong>!</strong> &nbsp;{{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-validation">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $statusClass = match ($order->status) {
            'PENDING' => 'pending',
            'CONFIRMED' => 'confirmed',
            'OUT_FOR_DELIVERY' => 'out',
            'DELIVERED' => 'delivered',
            default => 'cancelled',
        };
    @endphp

    <section class="order-header-card">
        <div>
            <p class="order-kicker">Order</p>
            <h1>{{ $order->order_reference }}</h1>
        </div>

        <div class="status status-{{ $statusClass }}">
            <span class="dot"></span>
            {{ str_replace('_', ' ', $order->status) }}
        </div>
    </section>

    <div class="detail-grid">

        <!-- LEFT -->
        <div class="stack">

            <section class="card">
                <h2 class="card-title">Customer</h2>

                <div class="info-group">
                    <p class="info-label">Name</p>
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

                @if($order->additional_info)
                    <div class="info-group">
                        <p class="info-label">Additional information</p>
                        <p class="info-value">{{ $order->additional_info }}</p>
                    </div>
                @endif
            </section>

            <section class="card">
                <h2 class="card-title">Order items</h2>

                <div class="order-items">
                    @foreach($order->items as $item)
                        <div class="item-row">
                            <div>
                                <p class="item-name">{{ $item->product_name }}</p>
                                <p class="item-meta">
                                    {{ $item->quantity }} ×
                                    TZS {{ number_format($item->unit_price, 2) }}
                                </p>
                            </div>
                            <div class="item-subtotal">
                                TZS {{ number_format($item->subtotal, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="totals">
                    <div class="totals-row">
                        <span>Product total</span>
                        <span>TZS {{ number_format($order->product_total, 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span>Delivery</span>
                        <span>TZS {{ number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    <div class="totals-row grand">
                        <span>Final total</span>
                        <span>TZS {{ number_format($order->final_total, 2) }}</span>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Order activity</h2>

                @forelse($order->activities as $activity)
                    <div class="activity">
                        <div class="activity-action">
                            {{ str_replace('_', ' ', $activity->action) }}
                        </div>

                        @if($activity->description)
                            <div class="activity-description">
                                {{ $activity->description }}
                            </div>
                        @endif

                        <div class="activity-meta">
                            @if($activity->admin)
                                By {{ $activity->admin->full_name }}
                            @else
                                System
                            @endif
                            · {{ $activity->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                @empty
                    <p class="empty-text">
                        No activity has been recorded for this order yet.
                    </p>
                @endforelse
            </section>

        </div>

        <!-- RIGHT -->
        <aside>
            <section class="card">
                <h2 class="card-title">Actions</h2>

                @if($order->status === 'PENDING')

                    <form
                        action="{{ route('admin.orders.confirm', $order) }}"
                        method="POST"
                        class="action-form"
                    >
                        @csrf
                        <button type="submit" class="action-btn">
                            Confirm Order
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.orders.cancel', $order) }}"
                        method="POST"
                        class="action-form"
                    >
                        @csrf
                        <textarea
                            name="cancel_reason"
                            placeholder="Reason for cancellation"
                            required
                        ></textarea>
                        <button type="submit" class="action-btn cancel">
                            Cancel Order
                        </button>
                    </form>

                @elseif($order->status === 'CONFIRMED')

                    <form
                        action="{{ route('admin.orders.out-for-delivery', $order) }}"
                        method="POST"
                        class="action-form"
                    >
                        @csrf
                        <button type="submit" class="action-btn sage">
                            Out for Delivery
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.orders.cancel', $order) }}"
                        method="POST"
                        class="action-form"
                    >
                        @csrf
                        <textarea
                            name="cancel_reason"
                            placeholder="Reason for cancellation"
                            required
                        ></textarea>
                        <button type="submit" class="action-btn cancel">
                            Cancel Order
                        </button>
                    </form>

                @elseif($order->status === 'OUT_FOR_DELIVERY')

                    <form
                        action="{{ route('admin.orders.delivered', $order) }}"
                        method="POST"
                        class="action-form"
                    >
                        @csrf
                        <button type="submit" class="action-btn sage">
                            Mark as Delivered
                        </button>
                    </form>

                @else

                    <p class="action-note">
                        No actions are available for this order.
                    </p>

                @endif
            </section>
        </aside>

    </div>

</main>

</body>
</html>
