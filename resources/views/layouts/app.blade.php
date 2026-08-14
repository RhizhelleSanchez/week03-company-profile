<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bloom Café</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap');

        :root {
            --espresso: #1c0f0a;
            --coffee: #3d2418;
            --brown: #684838;
            --mocha: #876451;
            --caramel: #b28b70;
            --beige: #d9c4ad;
            --cream: #f7f0e6;
            --white: #fffaf4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--cream);
            color: var(--espresso);
            font-family: 'DM Sans', sans-serif;
            /* 👇 IMPORTANTE: Ilayo ang content sa fixed header */
            padding-top: 90px; 
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(1180px, 90%);
            margin: auto;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--espresso);
            color: var(--cream);
            padding: 15px 25px;
            border-radius: 30px;
            font-size: 13px;
            transition: .25s;
        }

        .btn:hover {
            background: var(--brown);
            transform: translateY(-2px);
        }

        /* GENERAL */
        .section {
            padding: 110px 0;
        }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 11px;
            color: var(--mocha);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }

        /* FOOTER */
        footer {
            background: var(--espresso);
            color: var(--cream);
            padding: 70px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
            padding-bottom: 60px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
        }

        .footer-text {
            max-width: 350px;
            color: #cdbbaa;
            line-height: 1.8;
            margin-top: 15px;
        }

        .footer-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            color: #cdbbaa;
            line-height: 2.2;
            font-size: 14px;
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 25px;
            color: #9e8977;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .nav-links {
                display: none;
            }
            .nav-button {
                display: none;
            }
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>