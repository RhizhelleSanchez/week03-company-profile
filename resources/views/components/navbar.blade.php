<nav class="navbar">
    <div class="container nav-inner">

        <!-- LOGO SA KALIWA (IMAGE + TEXT SIDE BY SIDE) -->
        <a href="{{ route('home') }}" class="logo">
            <!-- Eto ang image mo -->
            <img src="{{ asset('images/bloomlogo.png') }}" alt="Bloom Café">
            
            <!-- Eto ang text sa KATABI ng image -->
            <span class="logo-text">Bloom Café.</span>
        </a>

        <!-- NAVIGATION SA KANAN -->
        <ul class="nav-links">
            <li>
                <a href="{{ route('home') }}">Home</a>
            </li>
            <li>
                <a href="{{ route('about') }}">About</a>
            </li>
            <li>
                <a href="{{ route('services') }}">Services</a>
            </li>
            <li>
                <a href="{{ route('contact') }}">Contact</a>
            </li>
        </ul>

        <a href="{{ route('contact') }}" class="nav-button">
            Visit Us
        </a>

    </div>
</nav>

<style>
    /* =====================================================
       FIXED HEADER CSS
    ===================================================== */
    .navbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        background: #3b241b !important;
        padding: 18px 5% !important;
        z-index: 9999 !important;
        border-bottom: 1px solid rgba(255,255,255,.08) !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2) !important;
    }

    .nav-inner {
        display: flex !important;
        justify-content: space-between !important; /* Logo Left, Menu Right */
        align-items: center !important;
        max-width: 1200px !important;
        margin: 0 auto !important;
        width: 100% !important;
    }

    /* =====================================================
       LOGO (SIDE BY SIDE PERFECTLY ALIGNED)
    ===================================================== */
    .logo {
        display: flex !important;
        align-items: center !important;  
        text-decoration: none !important;
        gap: 15px !important;           
    }

    /* Yung Image Logo (PINALAKI KO NA!) */
    .logo img {
        height: 65px !important;         
        width: auto !important;
        display: block !important;
    }

    /* Yung Text na "Bloom Café." sa katabi */
    .logo-text {
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 28px !important;     
        font-weight: 700 !important;
        color: #f3e5d7 !important;
        letter-spacing: -0.5px !important;
        line-height: 1 !important;     
    }

    /* =====================================================
       NAVIGATION LINKS
    ===================================================== */
    .nav-links {
        display: flex !important;
        gap: 38px !important;
        list-style: none !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .nav-links a {
        color: #ead8c9 !important;
        text-decoration: none !important;
        transition: color .25s ease !important;
    }

    .nav-links a:hover {
        color: #ffffff !important;
    }

    /* =====================================================
       VISIT BUTTON
    ===================================================== */
    .nav-button {
        background: #1f120d !important;
        color: #f8eee4 !important;
        padding: 12px 24px !important;
        border-radius: 30px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: background .25s ease, transform .25s ease !important;
    }

    .nav-button:hover {
        background: #120a07 !important;
        transform: translateY(-2px) !important;
    }

    /* =====================================================
       MOBILE RESPONSIVE
    ===================================================== */
    @media (max-width: 750px) {
        .nav-links {
            display: none !important;
        }
        .nav-button {
            display: none !important;
        }
        
        /* Mas maliit sa mobile */
        .logo img {
            height: 50px !important;
        }
        .logo-text {
            font-size: 22px !important;
        }
    }
</style>