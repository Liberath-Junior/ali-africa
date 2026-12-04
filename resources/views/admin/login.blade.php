<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login — Ali Africa</title>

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
            --red: #a43c3c;
            --soft-red: #f3e4e2;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font-family: inherit; }

        /* TOP MARK */
        .top-mark {
            padding: 26px 5.5% 0;
            max-width: 1440px;
            margin: 0 auto;
            width: 100%;
        }

        .top-mark-inner {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wine);
            color: white;
            font-family: 'Instrument Serif', serif;
            font-size: 21px;
        }

        .brand-name {
            font-family: 'Instrument Serif', serif;
            font-size: 20px;
            line-height: 1;
            letter-spacing: -.3px;
        }

        .brand-caption {
            color: var(--wine);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* MAIN */
        .login-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px 60px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--white);
            border: 1px solid var(--line);
            padding: 48px 44px 44px;
            position: relative;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 44px;
            right: 44px;
            height: 2px;
            background: var(--wine);
        }

        .section-kicker {
            color: var(--wine);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .login-card h1 {
            font-family: 'Instrument Serif', serif;
            font-size: 42px;
            font-weight: 400;
            line-height: 1;
            letter-spacing: -.6px;
            margin-bottom: 16px;
        }

        .login-card h1 em {
            color: var(--wine);
            font-weight: 400;
            font-style: italic;
        }

        .login-lead {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.75;
            margin-bottom: 30px;
        }

        /* ERRORS */
        .error-box {
            padding: 14px 16px;
            margin-bottom: 22px;
            background: var(--soft-red);
            border-left: 3px solid var(--red);
            color: var(--red);
            font-size: 12px;
            line-height: 1.6;
        }

        .error-box p + p { margin-top: 5px; }

        /* FIELDS */
        .field { margin-bottom: 20px; }

        .field:last-of-type { margin-bottom: 24px; }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 12px 14px;
            background: var(--paper);
            border: 1px solid var(--rule);
            color: var(--ink);
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input::placeholder { color: #a49b91; }

        input:focus {
            border-color: var(--wine);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(100, 43, 53, .08);
        }

        /* SUBMIT */
        button[type="submit"] {
            width: 100%;
            padding: 15px;
            border: 0;
            background: var(--wine);
            color: white;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }

        button[type="submit"]:hover { background: var(--wine-dark); }

        /* FOOTER */
        .login-foot {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .login-foot a {
            color: var(--wine);
            font-weight: 700;
            transition: color .2s;
        }

        .login-foot a:hover { color: var(--wine-dark); }

        /* RESPONSIVE */
        @media (max-width: 500px) {
            .top-mark { padding: 22px 20px 0; }
            .login-card { padding: 40px 26px 32px; }
            .login-card h1 { font-size: 34px; }
            .login-card::before { left: 26px; right: 26px; }
        }
    </style>
</head>

<body>

<div class="top-mark">
    <div class="top-mark-inner">
        <div class="brand-mark">A</div>
        <div>
            <p class="brand-name">Ali Africa</p>
            <p class="brand-caption">Admin Access</p>
        </div>
    </div>
</div>

<div class="login-wrap">
    <div class="login-card">

        <p class="section-kicker">Sign in</p>

        <h1>Welcome back to <em>the back office.</em></h1>

        <p class="login-lead">
            Sign in to manage orders, products and the Ali Africa
            collection from one place.
        </p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@aliafrica.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">
                Sign In →
            </button>
        </form>

        <div class="login-foot">
            <a href="{{ route('home') }}">← Return to storefront</a>
        </div>

    </div>
</div>

</body>
</html>
