
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ali Africa — Discover Exceptional Bottles</title>

    <meta name="description" content="Explore the Ali Africa collection of spirits, wines, champagne, beer and more.">

    <meta name="theme-color" content="#f3f0e9">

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
            --soft-wine: #eee4e2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.5;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        /* =========================================
           REUSABLE ARROW ICON
        ========================================= */

        .arrow-icon {
            position: relative;
            display: inline-block;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: currentColor;
            vertical-align: middle;
        }

        .arrow-icon::before {
            content: "";
            position: absolute;
            width: 12px;
            height: 1.5px;
            top: 8px;
            left: 1px;
            background: currentColor;
            transform: rotate(-45deg);
        }

        .arrow-icon::after {
            content: "";
            position: absolute;
            width: 6px;
            height: 6px;
            top: 2px;
            right: 2px;
            border-top: 1.5px solid currentColor;
            border-right: 1.5px solid currentColor;
        }

        /* =========================================
           ANNOUNCEMENT
        ========================================= */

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

        /* =========================================
           HEADER
        ========================================= */

        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(243, 240, 233, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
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

        .navigation a:hover {
            color: var(--wine);
        }

        .header-actions {
            display: flex;
            justify-content: flex-end;
        }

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
            transition: background .2s, color .2s;
        }

        .cart-link:hover {
            background: var(--wine);
            border-color: var(--wine);
            color: white;
        }

        /* =========================================
           HERO
        ========================================= */

        .hero {
            max-width: 1440px;
            margin: auto;
            padding: 36px 5.5% 68px;
        }

        .hero-frame {
            min-height: 590px;
            display: grid;
            grid-template-columns: .86fr 1.14fr;
            background: var(--wine-dark);
            overflow: hidden;
        }

        .hero-copy {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: 65px 9%;
            color: #fffaf3;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 27px;
            color: #d7bda7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.4px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 30px;
            height: 1px;
            background: var(--amber);
        }

        .hero h1 {
            max-width: 490px;
            font-family: 'Instrument Serif', serif;
            font-size: clamp(55px, 6.2vw, 91px);
            font-weight: 400;
            line-height: .96;
            letter-spacing: -1.5px;
        }

        .hero h1 em {
            color: #d6ad7e;
            font-weight: 400;
        }

        .hero-description {
            max-width: 365px;
            margin-top: 26px;
            color: #d9c9c1;
            font-size: 13px;
            line-height: 1.9;
        }

        .hero-link {
            display: inline-flex;
            align-items: center;
            gap: 24px;
            margin-top: 37px;
            padding: 15px 19px;
            background: #e8d9c7;
            color: var(--wine-dark);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            transition: background .2s, transform .2s;
        }

        .hero-link:hover {
            background: white;
            transform: translateY(-2px);
        }

        .hero-visual {
            min-height: 590px;
            position: relative;
            background:
                linear-gradient(90deg, rgba(34, 15, 19, .1), transparent),
                url('{{ \App\Support\CloudinaryImageUrl::transform(config('ali-africa.editorial.hero'), 1920, 1000, true) }}')
                center center / cover no-repeat;
        }

        .hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(24, 13, 14, .32), transparent 55%);
        }

        .hero-image-caption {
            position: absolute;
            z-index: 2;
            right: 28px;
            bottom: 25px;
            color: white;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* =========================================
           INTRO STRIP
        ========================================= */

        .intro-strip {
            max-width: 1440px;
            margin: auto;
            padding: 0 5.5%;
        }

        .intro-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 25px 0;
            border-bottom: 1px solid var(--line);
        }

        .intro-note {
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 1px;
        }

        .intro-note strong {
            color: var(--wine);
            font-weight: 700;
        }

        .intro-side {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* =========================================
           PAGE CONTENT
        ========================================= */

        .content {
            max-width: 1440px;
            margin: auto;
            padding: 90px 5.5%;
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

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            margin-bottom: 34px;
        }

        .section-heading h2 {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(37px, 4vw, 54px);
            font-weight: 400;
            line-height: 1;
        }

        .section-heading p {
            max-width: 300px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* =========================================
           CATEGORIES
        ========================================= */

        .categories-section {
            padding-bottom: 85px;
            border-bottom: 1px solid var(--line);
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border-top: 1px solid #d9d1c7;
        }

        .category-item {
            min-height: 83px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 18px 20px 0;
            border-bottom: 1px solid #d9d1c7;
            transition: color .2s, padding .2s;
        }

        .category-item:not(:nth-child(3n)) {
            margin-right: 25px;
        }

        .category-item:hover {
            padding-left: 9px;
            color: var(--wine);
        }

        .category-name {
            font-family: 'Instrument Serif', serif;
            font-size: 24px;
        }

        .category-arrow {
            color: #a49b91;
        }

        .category-item:hover .category-arrow {
            color: var(--wine);
        }

        /* =========================================
           PRODUCTS
        ========================================= */

        .products-section {
            padding-top: 85px;
            scroll-margin-top: 100px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 23px;
        }

        .product {
            min-width: 0;
            background: var(--white);
            border: 1px solid #e9e3db;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 35px rgba(53, 37, 29, .09);
        }

        .product-image {
            position: relative;
            height: 280px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #ebe7df;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply;
            transition: transform .35s ease;
        }

        .product:hover .product-image img {
            transform: scale(1.045);
        }

        .availability {
            position: absolute;
            top: 13px;
            left: 13px;
            padding: 6px 9px;
            background: rgba(255, 254, 250, .92);
            color: #51483f;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .availability.unavailable {
            background: #dedbd6;
            color: #77716c;
        }

        .product-content {
            padding: 19px 18px 20px;
        }

        .product-category {
            margin-bottom: 8px;
            color: var(--wine);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .product-title {
            min-height: 43px;
            margin-bottom: 8px;
            font-family: 'Instrument Serif', serif;
            font-size: 23px;
            font-weight: 400;
            line-height: 1.1;
        }

        .product-title a:hover {
            color: var(--wine);
        }

        .product-description {
            min-height: 39px;
            margin-bottom: 17px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid #eee9e2;
        }

        .price {
            color: var(--ink);
            font-size: 14px;
            font-weight: 700;
        }

        .size {
            color: var(--muted);
            font-size: 10px;
        }

        .product-actions {
            display: flex;
            align-items: stretch;
            gap: 8px;
            margin-top: 16px;
        }

        .view-button,
        .cart-action {
            min-height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px 11px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-align: center;
            text-transform: uppercase;
        }

        .view-button {
            flex: 1;
            border: 1px solid #d9d0c6;
            color: var(--ink);
            transition: background .2s, border-color .2s;
        }

        .view-button:hover {
            background: var(--paper);
            border-color: var(--wine);
        }

        .cart-action {
            flex: 1;
            width: 100%;
            border: 1px solid var(--wine);
            background: var(--wine);
            color: white;
            cursor: pointer;
            transition: background .2s;
        }

        .cart-action:hover {
            background: var(--wine-dark);
        }

        .cart-action:disabled {
            border-color: #d8d3cc;
            background: #e4e0da;
            color: #88817a;
            cursor: not-allowed;
        }

        .empty-products {
            padding: 75px 20px;
            border: 1px solid var(--line);
            background: var(--white);
            text-align: center;
        }

        .empty-products h3 {
            margin-bottom: 10px;
            font-family: 'Instrument Serif', serif;
            font-size: 32px;
            font-weight: 400;
        }

        .empty-products p {
            color: var(--muted);
            font-size: 12px;
        }

        /* =========================================
           EDITORIAL FEATURE
        ========================================= */

        .editorial-section {
            padding: 0 5.5% 100px;
            max-width: 1440px;
            margin: auto;
        }

        .editorial-frame {
            min-height: 430px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            background: #e7dfd3;
        }

        .editorial-image {
            min-height: 430px;
            background:
                url('{{ \App\Support\CloudinaryImageUrl::transform(config('ali-africa.editorial.wine'), 1200, 900, true) }}')
                center center / cover no-repeat;
        }

        .editorial-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: 55px 12%;
        }

        .editorial-copy .section-kicker {
            margin-bottom: 24px;
        }

        .editorial-copy h2 {
            max-width: 390px;
            font-family: 'Instrument Serif', serif;
            font-size: clamp(40px, 4.4vw, 61px);
            font-weight: 400;
            line-height: .99;
        }

        .editorial-copy p {
            max-width: 350px;
            margin-top: 21px;
            color: #655d54;
            font-size: 12px;
            line-height: 1.9;
        }

        .editorial-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 28px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--wine);
            color: var(--wine);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* =========================================
           CLOSING VISUAL
        ========================================= */

        .detail-strip {
            max-width: 1440px;
            margin: auto;
            padding: 0 5.5% 85px;
        }

        .detail-inner {
            min-height: 230px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            padding: 38px 7%;
            background:
                linear-gradient(90deg, rgba(39, 23, 24, .94), rgba(39, 23, 24, .52)),
                url('{{ \App\Support\CloudinaryImageUrl::transform(config('ali-africa.editorial.bottle'), 1000, 1200, true) }}')
                center / cover no-repeat;
            color: white;
        }

        .detail-inner h2 {
            max-width: 600px;
            font-family: 'Instrument Serif', serif;
            font-size: clamp(35px, 4.5vw, 57px);
            font-weight: 400;
            line-height: 1;
        }

        .detail-inner p {
            max-width: 240px;
            color: #e2d5cb;
            font-size: 11px;
            line-height: 1.8;
        }

        /* =========================================
           FOOTER
        ========================================= */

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

        .footer-brand .brand-name {
            font-size: 37px;
        }

        .footer-brand .brand-caption {
            color: #c49b82;
        }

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

        /* =========================================
           TABLET
        ========================================= */

        @media (max-width: 1050px) {
            .header-inner {
                padding-left: 4%;
                padding-right: 4%;
            }

            .navigation {
                gap: 20px;
            }

            .hero {
                padding-left: 4%;
                padding-right: 4%;
            }

            .hero-frame {
                min-height: 490px;
            }

            .hero-copy {
                padding: 45px 8%;
            }

            .hero-visual {
                min-height: 490px;
            }

            .products {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .product-image {
                height: 245px;
            }
        }

        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 760px) {

            .announcement {
                min-height: 31px;
                padding: 7px 12px;
                font-size: 8px;
                letter-spacing: 1px;
            }

            /* Header */

            .header-inner {
                min-height: 66px;
                padding: 0 17px;
                grid-template-columns: 1fr auto;
            }

            .brand-name {
                font-size: 26px;
            }

            .brand-caption {
                font-size: 7px;
                letter-spacing: 2.4px;
            }

            .navigation {
                display: none;
            }

            .cart-link {
                gap: 7px;
                padding: 9px 11px;
                font-size: 9px;
                letter-spacing: .4px;
            }

            /* Hero */

            .hero {
                padding: 14px 14px 35px;
            }

            .hero-frame {
                grid-template-columns: 1fr;
                min-height: unset;
            }

            .hero-copy {
                min-height: 350px;
                padding: 43px 26px 38px;
            }

            .eyebrow {
                margin-bottom: 22px;
                font-size: 9px;
                letter-spacing: 1.8px;
            }

            .hero h1 {
                max-width: 390px;
                font-size: clamp(51px, 12vw, 69px);
                line-height: .98;
                letter-spacing: -1px;
            }

            .hero-description {
                max-width: 330px;
                margin-top: 20px;
                font-size: 12px;
                line-height: 1.8;
            }

            .hero-link {
                margin-top: 26px;
                padding: 13px 16px;
                gap: 18px;
                font-size: 9px;
            }

            .hero-visual {
                min-height: 280px;
                background-position: center 42%;
            }

            .hero-image-caption {
                right: 16px;
                bottom: 17px;
                font-size: 8px;
                letter-spacing: 1.4px;
            }

            /* Intro */

            .intro-strip {
                padding: 0 19px;
            }

            .intro-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
                padding: 19px 0;
            }

            .intro-note {
                font-size: 10px;
            }

            .intro-side {
                font-size: 9px;
                letter-spacing: 1px;
            }

            /* Main content */

            .content {
                padding: 55px 17px;
            }

            .section-topline {
                margin-bottom: 13px;
            }

            .section-kicker {
                font-size: 9px;
                letter-spacing: 1.6px;
            }

            .section-number {
                font-size: 8px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
                margin-bottom: 25px;
            }

            .section-heading h2 {
                font-size: clamp(36px, 9vw, 45px);
                line-height: 1;
            }

            .section-heading p {
                max-width: 340px;
                font-size: 11px;
                line-height: 1.8;
            }

            /* Categories */

            .categories-section {
                padding-bottom: 55px;
            }

            .categories {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .category-item {
                min-height: 68px;
                padding: 14px 9px 14px 0;
            }

            .category-item:not(:nth-child(3n)) {
                margin-right: 0;
            }

            .category-item:nth-child(odd) {
                margin-right: 12px;
            }

            .category-item:nth-child(even) {
                margin-right: 0;
            }

            .category-name {
                font-size: 20px;
                line-height: 1.1;
            }

            /* Products */

            .products-section {
                padding-top: 55px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product {
                min-width: 0;
            }

            .product:hover {
                transform: none;
                box-shadow: none;
            }

            .product-image {
                height: auto;
                aspect-ratio: 1 / 1.05;
                padding: 12px;
            }

            .product-image img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            .availability {
                top: 8px;
                left: 8px;
                padding: 5px 6px;
                font-size: 7px;
                letter-spacing: .4px;
            }

            .product-content {
                padding: 12px 10px 13px;
            }

            .product-category {
                min-height: 12px;
                margin-bottom: 7px;
                font-size: 8px;
                letter-spacing: .8px;
            }

            .product-title {
                min-height: 39px;
                margin-bottom: 7px;
                font-size: 20px;
                line-height: 1.05;
            }

            .product-description {
                min-height: 34px;
                margin-bottom: 12px;
                font-size: 9px;
                line-height: 1.6;
            }

            .product-meta {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
                padding-top: 10px;
            }

            .price {
                font-size: 12px;
            }

            .size {
                font-size: 9px;
            }

            .product-actions {
                flex-direction: column;
                gap: 7px;
                margin-top: 12px;
            }

            .product-actions form {
                width: 100%;
            }

            .view-button,
            .cart-action {
                width: 100%;
                min-height: 37px;
                padding: 8px 5px;
                font-size: 8px;
                letter-spacing: .3px;
            }

            /* Editorial */

            .editorial-section {
                padding: 0 14px 55px;
            }

            .editorial-frame {
                grid-template-columns: 1fr;
            }

            .editorial-image {
                min-height: 270px;
                background-position: center;
            }

            .editorial-copy {
                padding: 35px 24px 39px;
            }

            .editorial-copy .section-kicker {
                margin-bottom: 17px;
            }

            .editorial-copy h2 {
                font-size: 43px;
                line-height: .98;
            }

            .editorial-copy p {
                margin-top: 16px;
                font-size: 11px;
            }

            /* Closing visual */

            .detail-strip {
                padding: 0 14px 55px;
            }

            .detail-inner {
                min-height: 220px;
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
                gap: 15px;
                padding: 32px 23px;
            }

            .detail-inner h2 {
                font-size: 42px;
                line-height: .98;
            }

            .detail-inner p {
                max-width: 270px;
                font-size: 10px;
            }

            /* Footer */

            .footer-inner {
                padding: 40px 19px 20px;
            }

            .footer-main {
                flex-direction: column;
                gap: 25px;
                padding-bottom: 30px;
            }

            .footer-brand .brand-name {
                font-size: 34px;
            }

            .footer-description {
                max-width: 270px;
                font-size: 10px;
            }

            .footer-note {
                font-size: 9px;
                text-align: left;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 9px;
                font-size: 9px;
                line-height: 1.7;
            }
        }

        /* =========================================
           SMALL PHONES
        ========================================= */

        @media (max-width: 390px) {

            .products {
                gap: 9px;
            }

            .product-content {
                padding-left: 8px;
                padding-right: 8px;
            }

            .product-title {
                font-size: 18px;
            }

            .product-description {
                font-size: 8px;
            }

            .view-button,
            .cart-action {
                font-size: 7px;
            }
        }

        @media (max-width: 360px) {

            .header-inner {
                padding: 0 12px;
            }

            .brand-name {
                font-size: 23px;
            }

            .cart-link {
                padding: 8px 9px;
                font-size: 8px;
            }

            .hero-copy {
                padding-left: 21px;
                padding-right: 21px;
            }

            .hero h1 {
                font-size: 49px;
            }

            .content {
                padding-left: 12px;
                padding-right: 12px;
            }

            .product-title {
                font-size: 17px;
            }
        }

        /* Reduced motion accessibility */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>

<!-- ANNOUNCEMENT -->

<div class="announcement">
    A considered collection of spirits, wines and exceptional drinks
</div>

<!-- HEADER -->

<header class="header">

    <div class="header-inner">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-name">Ali Africa</span>
            <span class="brand-caption">The Bottle House</span>
        </a>

        <nav class="navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="#categories">Categories</a>
            <a href="#products">The Collection</a>
        </nav>

        <div class="header-actions">

            <a href="{{ route('cart.index') }}" class="cart-link">
                <span class="arrow-icon"></span>
                Your Cart
            </a>

        </div>

    </div>

</header>

<main>

    <!-- HERO -->

    <section class="hero">

        <div class="hero-frame">

            <div class="hero-copy">

                <p class="eyebrow">
                    The Ali Africa selection
                </p>

                <h1>
                    Discover the
                    <em>art of a good bottle.</em>
                </h1>

                <p class="hero-description">
                    Explore a considered selection of spirits,
                    wines and drinks. Find the bottle for your
                    next occasion.
                </p>

                <a href="#products" class="hero-link">
                    Explore the collection
                    <span class="arrow-icon"></span>
                </a>

            </div>

            <div class="hero-visual">

                    <span class="hero-image-caption">
                        A world of exceptional bottles
                    </span>

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="intro-strip">

        <div class="intro-inner">

            <p class="intro-note">
                <strong>ALI AFRICA</strong>
                &nbsp; — &nbsp; A destination for good bottles.
            </p>

            <p class="intro-side">
                Discover · Select · Enjoy responsibly
            </p>

        </div>

    </section>

    <div class="content">

        <!-- CATEGORIES -->

        <section class="categories-section" id="categories">

            <div class="section-topline">

                <p class="section-kicker">
                    Explore the store
                </p>

                <span class="section-number">
                        01 / CATEGORIES
                    </span>

            </div>

            <div class="section-heading">

                <h2>Find your kind of bottle.</h2>

                <p>
                    Explore the collection by category and
                    discover something worth bringing home.
                </p>

            </div>

            <div class="categories">

                @foreach ($categories as $category)

                    <a
                        href="{{ route('category', $category) }}"
                        class="category-item"
                    >

                            <span class="category-name">
                                {{ $category->name }}
                            </span>

                        <span class="category-arrow arrow-icon"></span>

                    </a>

                @endforeach

            </div>

        </section>

        <!-- PRODUCT COLLECTION -->

        <section class="products-section" id="products">

            <div class="section-topline">

                <p class="section-kicker">
                    The bottle selection
                </p>

                <span class="section-number">
                        02 / THE COLLECTION
                    </span>

            </div>

            <div class="section-heading">

                <h2>Selected for discovery.</h2>

                <p>
                    Browse the available collection and find
                    your next purchase.
                </p>

            </div>

            @if ($products->count())

                <div class="products">

                    @foreach ($products as $product)

                        <article class="product">

                            <a
                                href="{{ route('product.show', $product) }}"
                                class="product-image"
                                aria-label="View {{ $product->name }}"
                            >

                                <img
                                    src="{{ $product->imageUrl(500) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                >

                                @if ($product->is_available)

                                    <span class="availability">
                                            Available
                                        </span>

                                @else

                                    <span class="availability unavailable">
                                            Unavailable
                                        </span>

                                @endif

                            </a>

                            <div class="product-content">

                                <p class="product-category">
                                    {{ $product->category?->name ?? 'Our Selection' }}
                                </p>

                                <h3 class="product-title">

                                    <a href="{{ route('product.show', $product) }}">
                                        {{ $product->name }}
                                    </a>

                                </h3>

                                <p class="product-description">
                                    {{ $product->description }}
                                </p>

                                <div class="product-meta">

                                        <span class="price">
                                            TZS {{ number_format($product->price, 0) }}
                                        </span>

                                    @if ($product->size_volume)

                                        <span class="size">
                                                {{ $product->size_volume }}
                                            </span>

                                    @endif

                                </div>

                                <div class="product-actions">

                                    <a
                                        href="{{ route('product.show', $product) }}"
                                        class="view-button"
                                    >
                                        View bottle
                                    </a>

                                    @if ($product->is_available)

                                        <form
                                            action="{{ route('cart.add', $product) }}"
                                            method="POST"
                                            style="flex: 1;"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="cart-action"
                                            >
                                                Add to cart
                                            </button>

                                        </form>

                                    @else

                                        <button
                                            type="button"
                                            class="cart-action"
                                            disabled
                                        >
                                            Unavailable
                                        </button>

                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="empty-products">

                    <h3>The collection is being prepared.</h3>

                    <p>
                        There are currently no products available.
                        Please check back later.
                    </p>

                </div>

            @endif

        </section>

    </div>

    <!-- EDITORIAL FEATURE -->

    <section class="editorial-section">

        <div class="editorial-frame">

            <div class="editorial-image"></div>

            <div class="editorial-copy">

                <p class="section-kicker">
                    Beyond the ordinary
                </p>

                <h2>
                    Some bottles make the occasion.
                </h2>

                <p>
                    From a dinner shared with friends to a
                    celebration worth remembering, discover
                    bottles for different moments.
                </p>

                <a href="#products" class="editorial-link">
                    Discover the collection
                    <span class="arrow-icon"></span>
                </a>

            </div>

        </div>

    </section>

    <!-- CLOSING VISUAL -->

    <section class="detail-strip">

        <div class="detail-inner">

            <h2>
                Good bottles.
                Better moments.
            </h2>

            <p>
                Discover the Ali Africa collection and
                find something worth sharing.
            </p>

        </div>

    </section>

</main>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-inner">

        <div class="footer-main">

            <div class="footer-brand">

                <a href="{{ route('home') }}" class="brand">

                        <span class="brand-name">
                            Ali Africa
                        </span>

                    <span class="brand-caption">
                            The Bottle House
                        </span>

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

            <p>
                © {{ date('Y') }} Ali Africa. All rights reserved.
            </p>

            <p>
                Please enjoy responsibly. 18+ only.
            </p>

        </div>

    </div>

</footer>

</body>
</html>
