{{-- home.blade.php --}}
@extends('layouts.app')

@section('content')

<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-container">

        <div class="hero-content">

            <div class="hero-eyebrow">
                <span class="eyebrow-line"></span>
                EST. 2026 · CAVITE
            </div>

            <h1>
                Your daily cup,
                <span>made beautifully.</span>
            </h1>

            <p class="hero-description">
                Carefully brewed coffee, freshly baked pastries,
                and comforting meals made for slow mornings
                and meaningful moments.
            </p>

            <div class="hero-actions">

                <a href="{{ route('services') }}" class="primary-btn">
                    Explore Our Menu
                    <span>→</span>
                </a>

                <a href="{{ route('about') }}" class="secondary-btn">
                    Discover Our Story
                    <span>↗</span>
                </a>

            </div>

            <div class="trust-row">

                <div class="trust-item">
                    <strong>Freshly</strong>
                    <span>Brewed Daily</span>
                </div>

                <div class="trust-divider"></div>

                <div class="trust-item">
                    <strong>Locally</strong>
                    <span>Loved Café</span>
                </div>

                <div class="trust-divider"></div>

                <div class="trust-item">
                    <strong>Made</strong>
                    <span>With Care</span>
                </div>

            </div>

        </div>


        <!-- HERO IMAGE -->

        <div class="hero-visual">

            <div class="image-frame">

                <img
                    src="{{ asset('images/coffee.png') }}"
                    alt="Freshly brewed coffee at Bloom Café"
                >

                <div class="image-overlay"></div>

            </div>

            <div class="quality-badge">

                <div class="badge-circle">
                    ✦
                </div>

                <div class="badge-text">
                    <strong>Freshly Brewed</strong>
                    <span>Every single day</span>
                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     BRAND INTRO
===================================================== -->

<section class="brand-section">

    <div class="brand-container">

        <div class="brand-label">
            <span></span>
            WELCOME TO BLOOM
        </div>

        <div class="brand-grid">

            <div class="brand-heading">

                <h2>
                    More than coffee.
                    <em>It's a feeling.</em>
                </h2>

            </div>

            <div class="brand-copy">

                <p>
                    Bloom Café is a cozy neighborhood café
                    where great coffee meets beautiful moments.
                    We believe that the simplest things —
                    a warm cup, a fresh pastry, and good company —
                    can make an ordinary day feel special.
                </p>

                <a href="{{ route('about') }}" class="line-link">
                    Discover Bloom
                    <span>→</span>
                </a>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     FEATURED
===================================================== -->

<section class="featured-section">

    <div class="featured-container">

        <!-- FEATURED HEADER -->

        <div class="featured-header">

            <div>

                <div class="section-label">
                    FROM OUR KITCHEN
                </div>

                <h2>
                    Made for your
                    <em>moments.</em>
                </h2>

            </div>

            <a
                href="{{ route('services') }}"
                class="view-link"
            >
                View all services
                <span>↗</span>
            </a>

        </div>


        <!-- =================================================
             FEATURED CARDS
        ================================================== -->

        <div class="featured-grid">


            <!-- =================================================
                 CARD 01 - SIGNATURE COFFEE
            ================================================== -->

            <div class="featured-card coffee-card">

                <div class="card-top">

                    <span class="card-index">
                        01
                    </span>

                </div>


                <!-- COFFEE IMAGE -->

                <div class="card-image coffee-image">

                    <img
                        src="{{ asset('images/Signature Coffee.png') }}"
                        alt="Signature Coffee"
                    >

                </div>


                <!-- CONTENT -->

                <div class="card-content">

                    <h3>
                        Signature Coffee
                    </h3>

                    <p>
                        Rich, smooth, and freshly brewed
                        to brighten your day.
                    </p>

                </div>


                <!-- ARROW -->

                <div class="card-arrow">
                    →
                </div>

            </div>



            <!-- =================================================
                 CARD 02 - FRESH PASTRIES
            ================================================== -->

            <div class="featured-card pastry-card">

                <div class="card-top">

                    <span class="card-index">
                        02
                    </span>

                </div>


                <!-- PASTRY IMAGE -->

                <div class="card-image pastry-image">

                    <img
                        src="{{ asset('images/pastry.png') }}"
                        alt="Fresh Pastries"
                    >

                </div>


                <!-- CONTENT -->

                <div class="card-content">

                    <h3>
                        Fresh Pastries
                    </h3>

                    <p>
                        Warm, buttery favorites baked
                        fresh for every morning.
                    </p>

                </div>


                <!-- ARROW -->

                <div class="card-arrow">
                    →
                </div>

            </div>



            <!-- =================================================
                 CARD 03 - BREAKFAST MEALS
            ================================================== -->

            <div class="featured-card breakfast-card">

                <div class="card-top">

                    <span class="card-index">
                        03
                    </span>

                </div>


                <!-- BREAKFAST IMAGE -->

                <div class="card-image breakfast-image">

                    <img
                        src="{{ asset('images/breakfast.png') }}"
                        alt="Breakfast Meals"
                    >

                </div>


                <!-- CONTENT -->

                <div class="card-content">

                    <h3>
                        Breakfast Meals
                    </h3>

                    <p>
                        Comforting meals made for
                        slow and satisfying mornings.
                    </p>

                </div>


                <!-- ARROW -->

                <div class="card-arrow">
                    →
                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="cta-section">

    <div class="cta-container">

        <div class="cta-small">
            COME BY & STAY A WHILE
        </div>

        <h2>
            Slow down.
            <span>Have a cup.</span>
        </h2>

        <p>
            Good coffee, warm spaces, and moments
            worth remembering.
        </p>

        <a
            href="{{ route('contact') }}"
            class="cta-btn"
        >
            Visit Bloom Café
            <span>→</span>
        </a>

    </div>

</section>



<style>
/* =====================================================
   FONT
===================================================== */

@import url(
    'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap'
);


/* =====================================================
   RESET & BODY OFFSET FOR FIXED HEADER
===================================================== */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    background: #f4eadf;
    font-family: 'DM Sans', sans-serif;
    /* 👇 critical: push content down so fixed header doesn't overlap */
    padding-top: 78px;
}


/* =====================================================
   FIXED HEADER (UPDATED TO PUT LOGO ON LEFT)
===================================================== */

header,
.site-header,
.main-header,
.navbar {
    position: fixed !important;      /* 👈 fixed at top */
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    min-height: 78px !important;
    height: 78px !important;
    padding: 0 5% !important;
    display: flex !important;
    align-items: center !important;
    background: #3b241b !important;
    border-bottom: 1px solid rgba(255,255,255,.08) !important;
    box-shadow: none !important;
    z-index: 9999 !important;
    
    /* 👇 NEW: This pushes the logo to the FAR LEFT */
    justify-content: flex-start !important; 
}


/* LOGO */

header .logo,
header .brand,
header .navbar-brand,
.site-header .logo,
.site-header .brand,
.site-header .navbar-brand,
.main-header .logo,
.main-header .brand,
.navbar .navbar-brand {
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: 29px !important;
    line-height: 1 !important;
    color: #f3e5d7 !important;
    text-decoration: none !important;
    white-space: nowrap;
    /* 👇 This keeps it on the left */
    margin-right: auto !important; 
}


/* NAVIGATION */

header nav,
.site-header nav,
.main-header nav,
.navbar nav {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 42px !important;
    margin: 0 !important;
}


/* NAV LINKS */

header nav a,
.site-header nav a,
.main-header nav a,
.navbar nav a {
    color: #ead8c9 !important;
    font-family: 'DM Sans', sans-serif !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1 !important;
    text-decoration: none !important;
    padding: 8px 0 !important;
    margin: 0 !important;
    transition: color .25s ease;
}

header nav a:hover,
.site-header nav a:hover,
.main-header nav a:hover,
.navbar nav a:hover {
    color: #ffffff !important;
}


/* VISIT BUTTON */

header .visit-btn,
.site-header .visit-btn,
.main-header .visit-btn,
.navbar .visit-btn {
    padding: 13px 24px !important;
    border-radius: 30px !important;
    background: #1f120d !important;
    color: #f8eee4 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    white-space: nowrap;
    transition: .25s ease;
}

header .visit-btn:hover,
.site-header .visit-btn:hover,
.main-header .visit-btn:hover,
.navbar .visit-btn:hover {
    background: #120a07 !important;
    transform: translateY(-2px);
}



/* =====================================================
   HERO
===================================================== */

.hero {
    position: relative;
    min-height: 760px;
    padding: 100px 0;
    overflow: hidden;
    background:
        radial-gradient(
            circle at 75% 30%,
            rgba(145,99,67,.35),
            transparent 35%
        ),
        linear-gradient(
            135deg,
            #3b241b 0%,
            #4d3023 45%,
            #2d1a13 100%
        );
    color: #f8eee3;
}

.hero::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    border-radius: 50%;
    right: -250px;
    top: 50px;
    background: rgba(186,141,105,.08);
    filter: blur(10px);
    pointer-events: none;
}

.hero-container {
    position: relative;
    width: min(1200px, 90%);
    margin: auto;
    display: grid;
    grid-template-columns: .9fr 1.1fr;
    align-items: center;
    gap: 75px;
    z-index: 2;
}



/* =====================================================
   HERO CONTENT
===================================================== */

.hero-content {
    padding-left: 5px;
    animation: heroTextIn .9s ease both;
}

@keyframes heroTextIn {
    from {
        opacity: 0;
        transform: translateY(35px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #d1ae92;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 3px;
    margin-bottom: 30px;
}

.eyebrow-line {
    width: 35px;
    height: 1px;
    background: #c79b79;
}

.hero-content h1 {
    margin: 0;
    max-width: 620px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(55px, 6.5vw, 88px);
    line-height: .96;
    letter-spacing: -4px;
    font-weight: 500;
    color: #fff5eb;
}

.hero-content h1 span {
    display: block;
    color: #c79b79;
    font-style: italic;
    font-weight: 400;
}

.hero-description {
    max-width: 460px;
    margin-top: 30px;
    color: #d7c3b3;
    font-size: 14px;
    line-height: 1.9;
}



/* =====================================================
   HERO BUTTONS
===================================================== */

.hero-actions {
    display: flex;
    align-items: center;
    gap: 28px;
    margin-top: 35px;
}

.primary-btn {
    display: inline-flex;
    align-items: center;
    gap: 22px;
    padding: 16px 22px;
    background: #ead6c2;
    color: #3e271d;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .6px;
    text-decoration: none;
    border-radius: 3px;
    transition: .3s;
}

.primary-btn:hover {
    background: #f5e6d6;
    transform: translateY(-3px);
}

.primary-btn span {
    font-size: 17px;
}

.secondary-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #ead8c7;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 1px solid #a98770;
    padding-bottom: 6px;
}

.secondary-btn:hover {
    color: #fff;
    border-color: #fff;
}



/* =====================================================
   TRUST
===================================================== */

.trust-row {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-top: 55px;
}

.trust-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.trust-item strong {
    color: #f6e8da;
    font-family: 'Playfair Display', serif;
    font-size: 14px;
    font-weight: 500;
}

.trust-item span {
    color: #a98c79;
    font-size: 8px;
    text-transform: uppercase;
    letter-spacing: 1.3px;
}

.trust-divider {
    width: 1px;
    height: 28px;
    background: rgba(255,255,255,.15);
}



/* =====================================================
   HERO IMAGE
===================================================== */

.hero-visual {
    position: relative;
    padding: 15px 20px 25px 0;
}

.image-frame {
    position: relative;
    width: 100%;
    height: 620px;
    overflow: hidden;
    border-radius: 250px 250px 35px 35px;
    background: #ddd2c5;
    box-shadow: 0 35px 80px rgba(0,0,0,.28);
}

.image-frame img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(255,255,255,.03),
        rgba(65,38,25,.07)
    );
    pointer-events: none;
}



/* =====================================================
   BADGE
===================================================== */

.quality-badge {
    position: absolute;
    left: -35px;
    bottom: 45px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px 12px 12px;
    background: #f4e8da;
    box-shadow: 0 20px 45px rgba(0,0,0,.22);
    border-radius: 50px;
    z-index: 5;
}

.badge-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #684635;
    color: #f5dfcb;
    font-size: 15px;
}

.badge-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.badge-text strong {
    color: #4a2e21;
    font-size: 10px;
    font-weight: 700;
}

.badge-text span {
    color: #8e725f;
    font-size: 8px;
    letter-spacing: .7px;
}



/* =====================================================
   BRAND
===================================================== */

.brand-section {
    background: linear-gradient(
        135deg,
        #321e17,
        #4a2c20
    );
    color: #f8efe5;
    padding: 125px 0;
}

.brand-container {
    width: min(1100px, 88%);
    margin: auto;
}

.brand-label {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 45px;
    color: #c9a384;
    font-size: 10px;
    letter-spacing: 2.5px;
    font-weight: 600;
}

.brand-label span {
    width: 30px;
    height: 1px;
    background: #b98c6d;
}

.brand-grid {
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    gap: 100px;
    align-items: center;
}

.brand-heading h2 {
    margin: 0;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(48px, 5.5vw, 72px);
    line-height: 1;
    letter-spacing: -3px;
    font-weight: 400;
}

.brand-heading em {
    display: block;
    color: #cba88b;
}

.brand-copy p {
    color: #c9b6a6;
    font-size: 14px;
    line-height: 2;
    margin: 0 0 30px;
}

.line-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: #f7eee5;
    text-decoration: none;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-bottom: 1px solid #9c775e;
    padding-bottom: 7px;
}

.line-link span {
    transition: .3s;
}

.line-link:hover span {
    transform: translateX(5px);
}



/* =====================================================
   FEATURED SECTION
===================================================== */

.featured-section {
    background: #eadccc;
    padding: 120px 0;
    overflow: hidden;
}

.featured-container {
    width: min(1100px, 88%);
    margin: auto;
}

.featured-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 50px;
}

.section-label {
    color: #94705a;
    font-size: 10px;
    letter-spacing: 2.5px;
    font-weight: 600;
}

.featured-header h2 {
    margin: 12px 0 0;
    color: #40291f;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(45px, 5vw, 65px);
    line-height: 1;
    letter-spacing: -3px;
    font-weight: 500;
}

.featured-header h2 em {
    color: #8d634b;
    font-weight: 400;
}

.view-link {
    color: #543a2d;
    font-size: 10px;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 1px solid #987761;
    padding-bottom: 7px;
}



/* =====================================================
   FEATURED GRID
===================================================== */

.featured-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}



/* =====================================================
   FEATURED CARD
===================================================== */

.featured-card {
    position: relative;
    min-height: 525px;
    padding: 28px 30px;
    overflow: hidden;
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform .35s ease, box-shadow .35s ease;
}

.featured-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 25px 50px rgba(63,38,25,.14);
}



/* =====================================================
   CARD COLORS
===================================================== */

.coffee-card {
    background: linear-gradient(
        145deg,
        #b58b69,
        #8b634b
    );
    color: #fff8f1;
}

.pastry-card {
    background: #faf4eb;
    color: #4b3225;
}

.breakfast-card {
    background: linear-gradient(
        145deg,
        #795543,
        #543629
    );
    color: #fff8f1;
}



/* =====================================================
   CARD NUMBER
===================================================== */

.card-top {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
}

.card-index {
    font-size: 11px;
    letter-spacing: 1px;
    opacity: .75;
}



/* =====================================================
   CARD IMAGE
===================================================== */

.card-image {
    position: absolute;
    top: 55px;
    left: 50%;
    transform: translateX(-50%);
    width: 78%;
    height: 235px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
    pointer-events: none;
}

.card-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
    object-position: center;
    filter: drop-shadow(
        0 18px 20px
        rgba(40,20,10,.20)
    );
}



/* =====================================================
   COFFEE IMAGE
===================================================== */

.coffee-image {
    width: 84%;
    height: 245px;
    top: 50px;
}



/* =====================================================
   PASTRY IMAGE
===================================================== */

.pastry-image {
    width: 84%;
    height: 245px;
    top: 50px;
}

.pastry-image img {
    object-fit: contain;
}



/* =====================================================
   BREAKFAST IMAGE
===================================================== */

.breakfast-image {
    width: 84%;
    height: 245px;
    top: 50px;
}

.breakfast-image img {
    object-fit: contain;
}



/* =====================================================
   CARD CONTENT
===================================================== */

.card-content {
    position: relative;
    z-index: 4;
    margin-top: auto;
    padding-top: 290px;
    padding-right: 30px;
}

.card-content h3 {
    margin: 0 0 12px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 30px;
    line-height: 1.05;
    font-weight: 500;
}

.card-content p {
    max-width: 280px;
    margin: 0;
    font-size: 13px;
    line-height: 1.7;
    opacity: .78;
}



/* =====================================================
   CARD ARROW
===================================================== */

.card-arrow {
    position: absolute;
    right: 28px;
    bottom: 28px;
    width: 58px;
    height: 58px;
    border: 1px solid currentColor;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    opacity: .8;
    z-index: 6;
    transition: transform .3s ease, background .3s ease;
}

.featured-card:hover .card-arrow {
    transform: translateX(4px);
}



/* =====================================================
   CTA
===================================================== */

.cta-section {
    background: #f4eadf;
    padding: 125px 20px;
    text-align: center;
}

.cta-container {
    max-width: 750px;
    margin: auto;
}

.cta-small {
    color: #9b765d;
    font-size: 10px;
    letter-spacing: 3px;
    font-weight: 600;
    margin-bottom: 25px;
}

.cta-container h2 {
    margin: 0;
    color: #40291f;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(50px, 6vw, 80px);
    line-height: .95;
    letter-spacing: -4px;
    font-weight: 500;
}

.cta-container h2 span {
    color: #8b6249;
    font-style: italic;
    font-weight: 400;
}

.cta-container p {
    color: #7b6657;
    font-size: 14px;
    line-height: 1.8;
    margin: 25px auto 35px;
    max-width: 430px;
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 25px;
    background: #4c3023;
    color: #fff8f1;
    padding: 16px 22px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .7px;
    transition: .3s;
}

.cta-btn:hover {
    background: #2e1b13;
    transform: translateY(-3px);
}

.cta-btn span {
    font-size: 17px;
}



/* =====================================================
   TABLET
===================================================== */

@media (max-width: 900px) {

    body {
        padding-top: 72px;  /* match header height */
    }

    header,
    .site-header,
    .main-header,
    .navbar {
        height: 72px !important;
        min-height: 72px !important;
        padding: 0 5% !important;
    }

    header nav,
    .site-header nav,
    .main-header nav,
    .navbar nav {
        gap: 25px !important;
    }

    .hero {
        padding-top: 80px;
    }

    .hero-container {
        grid-template-columns: 1fr;
        gap: 60px;
    }

    .hero-content {
        max-width: 700px;
        margin: auto;
    }

    .hero-visual {
        max-width: 700px;
        width: 100%;
        margin: auto;
    }

    .brand-grid {
        grid-template-columns: 1fr;
        gap: 45px;
    }

    .featured-grid {
        grid-template-columns: 1fr;
    }

    .featured-card {
        min-height: 500px;
        max-width: 600px;
        width: 100%;
        margin: auto;
    }

    .card-image {
        width: 70%;
        height: 240px;
    }

    .coffee-image,
    .pastry-image,
    .breakfast-image {
        width: 75%;
        height: 250px;
    }

}



/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    body {
        padding-top: 68px;  /* match header height */
    }

    header,
    .site-header,
    .main-header,
    .navbar {
        height: 68px !important;
        min-height: 68px !important;
    }

    header nav,
    .site-header nav,
    .main-header nav,
    .navbar nav {
        gap: 15px !important;
    }

    header nav a,
    .site-header nav a,
    .main-header nav a,
    .navbar nav a {
        font-size: 12px !important;
    }

    header .logo,
    .site-header .logo,
    .navbar .navbar-brand {
        font-size: 23px !important;
    }

    header .visit-btn,
    .site-header .visit-btn,
    .main-header .visit-btn {
        padding: 10px 16px !important;
        font-size: 11px !important;
    }

    /* HERO */

    .hero {
        min-height: auto;
        padding: 75px 0 80px;
    }

    .hero-container {
        width: 88%;
        gap: 45px;
    }

    .hero-content h1 {
        font-size: 53px;
        letter-spacing: -3px;
    }

    .hero-actions {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .trust-row {
        gap: 12px;
        margin-top: 40px;
    }

    .hero-visual {
        padding: 0;
    }

    .image-frame {
        height: 500px;
        border-radius: 175px 175px 25px 25px;
    }

    .quality-badge {
        left: 10px;
        bottom: 25px;
    }

    /* BRAND */

    .brand-section {
        padding: 80px 0;
    }

    .brand-heading h2 {
        font-size: 48px;
        letter-spacing: -2px;
    }

    /* FEATURED */

    .featured-section {
        padding: 80px 0;
    }

    .featured-container {
        width: 88%;
    }

    .featured-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 25px;
    }

    .featured-header h2 {
        font-size: 45px;
        letter-spacing: -2px;
    }

    .featured-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .featured-card {
        min-height: 500px;
        padding: 25px;
        border-radius: 16px;
    }

    /* CARD IMAGES */

    .card-image {
        top: 50px;
        width: 82%;
        height: 235px;
    }

    .coffee-image {
        width: 88%;
        height: 245px;
        top: 48px;
    }

    .pastry-image {
        width: 88%;
        height: 245px;
        top: 48px;
    }

    .breakfast-image {
        width: 88%;
        height: 245px;
        top: 48px;
    }

    /* CONTENT */

    .card-content {
        padding-top: 285px;
        padding-right: 20px;
    }

    .card-content h3 {
        font-size: 28px;
    }

    .card-content p {
        font-size: 13px;
        max-width: 260px;
    }

    /* ARROW */

    .card-arrow {
        width: 52px;
        height: 52px;
        right: 22px;
        bottom: 22px;
        font-size: 20px;
    }

    /* CTA */

    .cta-section {
        padding: 80px 20px;
    }

    .cta-container h2 {
        font-size: 55px;
        letter-spacing: -3px;
    }

}



/* =====================================================
   REDUCE MOTION
===================================================== */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }

}

</style>

@endsection