<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product — Ali Africa Admin</title>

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
        button, input, select, textarea { font-family: inherit; }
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
            max-width: 1200px;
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

        .page-header { margin-bottom: 45px; }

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

        /* FORM LAYOUT */
        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 30px;
            align-items: start;
        }

        .form-card {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 36px;
        }

        .form-card + .form-card { margin-top: 24px; }

        .card-title {
            font-family: 'Instrument Serif', serif;
            font-size: 24px;
            font-weight: 400;
            margin-bottom: 8px;
        }

        .card-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.75;
            margin-bottom: 26px;
            max-width: 520px;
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

        input[type="text"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            background: var(--paper);
            border: 1px solid var(--rule);
            color: var(--ink);
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input[type="text"] { height: 48px; }

        select {
            height: 48px;
            appearance: none;
            background-image:
                linear-gradient(45deg, transparent 50%, var(--muted) 50%),
                linear-gradient(135deg, var(--muted) 50%, transparent 50%);
            background-position:
                calc(100% - 18px) 20px,
                calc(100% - 13px) 20px;
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
            padding-right: 36px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.65;
        }

        input::placeholder,
        textarea::placeholder { color: #a49b91; }

        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            border-color: var(--wine);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(100, 43, 53, .08);
        }

        input[type="file"] {
            padding: 11px 14px;
            font-size: 12px;
            color: var(--muted);
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            padding: 8px 14px;
            margin-right: 14px;
            border: 1px solid var(--rule);
            background: var(--white);
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s, border-color .2s, color .2s;
        }

        input[type="file"]::file-selector-button:hover {
            background: var(--wine);
            border-color: var(--wine);
            color: white;
        }

        .field-hint {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* CURRENT IMAGE */
        .current-image {
            display: flex;
            gap: 20px;
            align-items: center;
            padding: 18px;
            border: 1px solid var(--line);
            background: var(--paper);
        }

        .current-image-thumb {
            width: 96px;
            height: 96px;
            flex-shrink: 0;
            background: var(--stone);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .current-image-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .current-image-copy {
            min-width: 0;
        }

        .current-image-label {
            display: block;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .current-image-name {
            font-family: 'Instrument Serif', serif;
            font-size: 17px;
            line-height: 1.2;
        }

        /* TOGGLES */
        .toggle-field {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            border: 1px solid var(--line);
            background: var(--paper);
            cursor: pointer;
            transition: background .2s, border-color .2s;
        }

        .toggle-field + .toggle-field { margin-top: 12px; }

        .toggle-field:hover {
            background: var(--white);
            border-color: var(--rule);
        }

        .toggle-field input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 1px;
            flex-shrink: 0;
            accent-color: var(--wine);
            cursor: pointer;
        }

        .toggle-copy { min-width: 0; }

        .toggle-title {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .toggle-description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* SUBMIT */
        .submit-btn {
            display: block;
            width: 100%;
            padding: 16px;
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

        .submit-btn:hover { background: var(--wine-dark); }

        .submit-note {
            margin-top: 14px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* SIDEBAR SUMMARY */
        .side-card {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 28px;
            position: sticky;
            top: 110px;
        }

        .side-title {
            font-family: 'Instrument Serif', serif;
            font-size: 22px;
            font-weight: 400;
            margin-bottom: 16px;
        }

        .side-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .side-list li {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
            font-size: 12px;
            line-height: 1.6;
            color: var(--muted);
        }

        .side-list li:last-child { border-bottom: none; }

        .side-list .marker {
            flex: 0 0 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--wine);
            color: white;
            font-size: 10px;
            font-family: 'Instrument Serif', serif;
            border-radius: 50%;
        }

        .side-list strong { color: var(--ink); }

        /* ERRORS */
        .error-box {
            padding: 16px 18px;
            margin-bottom: 26px;
            background: var(--soft-red);
            border-left: 3px solid var(--red);
            color: var(--red);
            font-size: 12px;
            line-height: 1.7;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .error-box ul { padding-left: 18px; margin: 0; }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .form-layout { grid-template-columns: 1fr; }
            .side-card { position: static; }
        }

        @media (max-width: 760px) {
            .admin-header-inner { min-height: 70px; padding: 0 20px; }
            .admin-brand-name { font-size: 19px; }
            .admin-brand-caption { font-size: 7px; letter-spacing: 2px; }
            .brand-mark { width: 36px; height: 36px; font-size: 18px; }
            .admin-container { padding: 40px 20px 65px; }
            .page-header h1 { font-size: 40px; }
            .form-card { padding: 26px; }
            .side-card { padding: 24px; }
            .current-image { flex-direction: column; align-items: flex-start; }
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

    <a href="{{ route('admin.products.index') }}" class="back-link">
        ← Back to Products
    </a>

    <div class="section-topline">
        <p class="section-kicker">Inventory</p>
        <span class="section-number">04 / EDIT PRODUCT</span>
    </div>

    <div class="page-header">
        <h1>Edit <em>{{ $product->name }}.</em></h1>
        <p>
            Update product details, pricing, image or visibility.
            Changes go live on the storefront as soon as you save.
        </p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Please check the information below.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-layout">

            <!-- LEFT -->
            <div>

                <section class="form-card">

                    <h2 class="card-title">Product details</h2>
                    <p class="card-description">
                        The essential information customers see on
                        the collection.
                    </p>

                    <div class="field">
                        <label for="name">
                            Product name <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            placeholder="e.g. Kilimanjaro Reserve 2019"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="category_id">
                            Category <span class="required">*</span>
                        </label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="description">
                            Description <span class="required">*</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Describe the bottle — origin, flavour, occasion..."
                            required
                        >{{ old('description', $product->description) }}</textarea>
                    </div>

                </section>

                <section class="form-card">

                    <h2 class="card-title">Pricing &amp; size</h2>
                    <p class="card-description">
                        Adjust the price and volume for this product.
                    </p>

                    <div class="field">
                        <label for="price">
                            Price <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            inputmode="decimal"
                            placeholder="Enter price in TZS"
                            required
                        >
                        <div class="field-hint">
                            Displayed in Tanzanian shillings (TZS).
                        </div>
                    </div>

                    <div class="field">
                        <label for="size_volume">Size / volume</label>
                        <input
                            type="text"
                            id="size_volume"
                            name="size_volume"
                            value="{{ old('size_volume', $product->size_volume) }}"
                            placeholder="e.g. 500ml, 1kg, 2L"
                        >
                    </div>

                </section>

                <section class="form-card">

                    <h2 class="card-title">Product image</h2>
                    <p class="card-description">
                        The current bottle image is shown below. Upload
                        a new file only if you want to replace it.
                    </p>

                    <div class="current-image">
                        <div class="current-image-thumb">
                            <img
                                src="{{ $product->imageUrl(600) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <div class="current-image-copy">
                            <span class="current-image-label">Current image</span>
                            <span class="current-image-name">{{ $product->name }}</span>
                        </div>
                    </div>

                    <div class="field" style="margin-top:20px;">
                        <label for="image">Replace image</label>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/*"
                        >
                        <div class="field-hint">
                            Leave this empty if you want to keep the current image.
                        </div>
                    </div>

                </section>

                <section class="form-card">

                    <h2 class="card-title">Visibility</h2>
                    <p class="card-description">
                        Control whether customers can see and purchase
                        this bottle.
                    </p>

                    <label class="toggle-field">
                        <input
                            type="checkbox"
                            name="is_available"
                            value="1"
                            {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                        >
                        <div class="toggle-copy">
                            <span class="toggle-title">Available for purchase</span>
                            <span class="toggle-description">
                                Customers can add this bottle to their cart.
                            </span>
                        </div>
                    </label>

                    <label class="toggle-field">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                        >
                        <div class="toggle-copy">
                            <span class="toggle-title">Active product</span>
                            <span class="toggle-description">
                                The product appears in the storefront collection.
                            </span>
                        </div>
                    </label>

                </section>

            </div>

            <!-- SIDEBAR -->
            <aside>
                <div class="side-card">

                    <h2 class="side-title">Editing checklist</h2>

                    <ul class="side-list">
                        <li>
                            <span class="marker">1</span>
                            <div>
                                <strong>Name &amp; category</strong> help
                                customers find the bottle quickly.
                            </div>
                        </li>
                        <li>
                            <span class="marker">2</span>
                            <div>
                                <strong>Description</strong> appears under
                                the title — keep it short and evocative.
                            </div>
                        </li>
                        <li>
                            <span class="marker">3</span>
                            <div>
                                <strong>Price</strong> is entered in TZS
                                and shown with two decimal places.
                            </div>
                        </li>
                        <li>
                            <span class="marker">4</span>
                            <div>
                                <strong>Image</strong> is optional here —
                                leave it blank to keep the current one.
                            </div>
                        </li>
                    </ul>

                    <button type="submit" class="submit-btn" style="margin-top:24px;">
                        Save Changes →
                    </button>

                    <p class="submit-note">
                        Changes take effect on the storefront immediately.
                    </p>

                </div>
            </aside>

        </div>

    </form>

</main>

</body>
</html>
