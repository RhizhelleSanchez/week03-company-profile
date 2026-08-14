@extends('layouts.app')

@section('content')

<!-- =====================================================
     SERVICES HERO
===================================================== -->

<section class="services-hero">

    <div class="services-hero-container">

        <div class="services-eyebrow">
            <span></span>
            WHAT WE OFFER
        </div>

        <h1>
            Simple things,
            <em>made beautifully.</em>
        </h1>

        <p class="services-hero-text">
            From freshly brewed coffee to comforting meals,
            everything at Bloom Café is thoughtfully prepared
            to make your day a little warmer.
        </p>

        <div class="hero-scroll">
            <span>Explore our offerings</span>
            <div class="scroll-line"></div>
        </div>

    </div>

</section>


<!-- =====================================================
     SERVICES LIST
===================================================== -->

<section class="services-list">

    <div class="services-container">

        <!-- =================================================
             SECTION HEADING
        ================================================== -->

        <div class="services-heading">

            <div>

                <div class="section-eyebrow">
                    <span></span>
                    FROM OUR KITCHEN
                </div>

                <h2>
                    Made for your
                    <em>moments.</em>
                </h2>

            </div>

            <p>
                Good food and good coffee,
                made with care and served with warmth.
            </p>

        </div>


        <!-- =================================================
             SERVICE 01 - COFFEE
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/coffee.png') }}"
                    alt="Coffee & Beverages"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    OUR SPECIALTY
                </div>

                <h2>
                    Coffee & Beverages
                </h2>

                <p>
                    Freshly brewed coffee, carefully prepared tea,
                    and refreshing drinks made for every kind of day.
                    From your first morning cup to an afternoon pause,
                    there's always something worth sipping.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>


        <!-- =================================================
             SERVICE 02 - PASTRIES
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/pastry.png') }}"
                    alt="Fresh Pastries"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    BAKED FRESH
                </div>

                <h2>
                    Fresh Pastries
                </h2>

                <p>
                    Warm, buttery pastries baked fresh for the day.
                    Perfectly paired with your favorite Bloom Café
                    drink for a simple and satisfying treat.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>


        <!-- =================================================
             SERVICE 03 - BREAKFAST
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/breakfast.png') }}"
                    alt="Breakfast Meals"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    MORNING FAVORITES
                </div>

                <h2>
                    Breakfast Meals
                </h2>

                <p>
                    Comforting breakfast favorites made for slow,
                    peaceful mornings. Start your day with something
                    warm, filling, and beautifully prepared.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>


        <!-- =================================================
             SERVICE 04 - LUNCH
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/lunch.png') }}"
                    alt="Lunch Meals"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    MIDDAY FAVORITES
                </div>

                <h2>
                    Lunch Meals
                </h2>

                <p>
                    Delicious and satisfying meals prepared for
                    your midday break. Take a moment to slow down,
                    recharge, and enjoy something comforting.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>


        <!-- =================================================
             SERVICE 05 - TAKEOUT
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/takeout.jpg') }}"
                    alt="Takeout Service"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    READY TO GO
                </div>

                <h2>
                    Takeout
                </h2>

                <p>
                    Enjoy your Bloom Café favorites wherever you go.
                    Our takeout service makes it easy to bring your
                    favorite coffee, pastries, and meals with you.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>


        <!-- =================================================
             SERVICE 06 - CATERING
        ================================================== -->

        <div class="service reveal-service">

            <div class="service-image-wrapper">
                <img
                    src="{{ asset('images/catering.png') }}"
                    alt="Catering Service"
                >
            </div>

            <div class="service-content">

                <div class="service-label">
                    FOR EVERY OCCASION
                </div>

                <h2>
                    Catering
                </h2>

                <p>
                    Make your gatherings extra special with Bloom Café
                    catering. From small meetings to celebrations,
                    we prepare delicious food and drinks for your guests.
                </p>

            </div>

            <div class="service-arrow">
                →
            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     BOTTOM CTA
===================================================== -->

<section class="services-cta">

    <div class="services-cta-circle"></div>

    <div class="services-cta-container">

        <div class="cta-symbol">
            ✦
        </div>

        <div class="cta-eyebrow">
            FRESH · WARM · SIMPLE
        </div>

        <h2>
            Something good
            <em>is waiting.</em>
        </h2>

        <p>
            Come by Bloom Café, grab your favorite cup,
            and stay for a while.
        </p>

        <a
            href="{{ route('contact') }}"
            class="cta-button"
        >
            Visit Bloom Café
            <span>→</span>
        </a>

    </div>

</section>


<style>

/* =====================================================
   GOOGLE FONTS
===================================================== */

@import url(
    'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap'
);


/* =====================================================
   GLOBAL
===================================================== */

html {
    scroll-behavior: smooth;
}

html,
body {
    margin: 0;
    padding: 0;
    background: #f5eee4;
    color: #40291f;
    overflow-x: hidden;
}


/* =====================================================
   FIXED HEADER
===================================================== */

header,
.site-header,
.main-header,
.navbar,
body > header {

    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    height: auto !important;
    z-index: 999999 !important;

    background: rgba(58, 36, 27, .97) !important;

    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;

    border-bottom: 1px solid rgba(255,255,255,.08) !important;

    box-shadow: 0 8px 30px rgba(0,0,0,.08) !important;

    transform: none !important;
    animation: none !important;

    visibility: visible !important;
    opacity: 1 !important;

    isolation: isolate;
}


/* HEADER LINKS */

header a,
.site-header a,
.main-header a,
.navbar a {

    color: #ead8c7 !important;

    text-decoration: none;

    opacity: 1 !important;
}


/* HEADER LOGO */

header .logo,
header .brand,
header .navbar-brand,
.site-header .logo,
.site-header .brand,
.site-header .navbar-brand,
.main-header .logo,
.main-header .brand {

    color: #f4e7da !important;

    opacity: 1 !important;
    visibility: visible !important;
}


header .logo span,
header .brand span,
header .navbar-brand span {

    color: #c79b79 !important;
}


/* NAVIGATION */

header nav a,
.site-header nav a,
.main-header nav a,
.navbar nav a {

    color: #ead8c7 !important;

    font-weight: 500;

    opacity: 1 !important;

    transition:
        color .3s ease,
        opacity .3s ease;
}


header nav a:hover,
.site-header nav a:hover,
.main-header nav a:hover,
.navbar nav a:hover {

    color: #ffffff !important;

    opacity: 1 !important;
}


/* ACTIVE NAV */

header nav a.active,
header nav a[aria-current="page"],
.site-header nav a.active,
.site-header nav a[aria-current="page"],
.main-header nav a.active,
.main-header nav a[aria-current="page"] {

    color: #c79b79 !important;
}


/* HEADER BUTTON */

header .visit-btn,
header .visit-us,
header .header-btn,
.site-header .visit-btn,
.site-header .visit-us,
.site-header .header-btn,
.main-header .visit-btn,
.main-header .visit-us,
.main-header .header-btn {

    background: #ead6c2 !important;

    color: #3e271d !important;

    border-radius: 30px;

    opacity: 1 !important;

    transition:
        background .3s ease,
        transform .3s ease;
}


header .visit-btn:hover,
header .visit-us:hover,
header .header-btn:hover,
.site-header .visit-btn:hover,
.site-header .visit-us:hover,
.site-header .header-btn:hover {

    background: #f5e6d6 !important;

    color: #3e271d !important;

    transform: translateY(-2px);
}


/* =====================================================
   SERVICES HERO
===================================================== */

.services-hero {

    position: relative;

    min-height: 620px;

    display: flex;

    align-items: center;

    overflow: hidden;

    padding-top: 150px !important;

    box-sizing: border-box;

    background:
        linear-gradient(
            135deg,
            #f7f0e7 0%,
            #eee0cf 52%,
            #dfc9b2 100%
        );
}


/* LARGE CIRCLE */

.services-hero::before {

    content: "";

    position: absolute;

    width: 520px;
    height: 520px;

    right: -190px;
    top: -190px;

    border-radius: 50%;

    background: #4a2f22;

    opacity: .95;

    animation:
        floatingCircle
        8s ease-in-out infinite;

    pointer-events: none;
}


/* SMALL CIRCLE */

.services-hero::after {

    content: "";

    position: absolute;

    width: 180px;
    height: 180px;

    right: 150px;
    bottom: -100px;

    border-radius: 50%;

    background: #c9a987;

    animation:
        floatingSmall
        6s ease-in-out infinite;

    pointer-events: none;
}


/* HERO CONTAINER */

.services-hero-container {

    position: relative;

    z-index: 2;

    width: min(1150px, 90%);

    margin: 0 auto;

    padding: 80px 0;
}


/* EYEBROW */

.services-eyebrow {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 30px;

    color: #76523e;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 3px;

    animation:
        fadeUp
        .8s ease both;
}


.services-eyebrow span {

    width: 35px;

    height: 1px;

    background: #76523e;
}


/* HERO TITLE */

.services-hero h1 {

    margin: 0;

    max-width: 900px;

    color: #392219;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(
            55px,
            8vw,
            105px
        );

    line-height: .92;

    letter-spacing: -5px;

    font-weight: 500;

    animation:
        fadeUp
        .9s ease .1s both;
}


.services-hero h1 em {

    display: block;

    color: #8c6248;

    font-style: italic;

    font-weight: 400;
}


/* HERO DESCRIPTION */

.services-hero-text {

    max-width: 520px;

    margin-top: 30px;

    color: #715d4e;

    font-size: 15px;

    line-height: 1.9;

    animation:
        fadeUp
        .9s ease .2s both;
}


/* HERO SCROLL */

.hero-scroll {

    display: flex;

    align-items: center;

    gap: 14px;

    margin-top: 45px;

    color: #806654;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 2px;

    animation:
        fadeUp
        .9s ease .3s both;
}


.scroll-line {

    width: 45px;

    height: 1px;

    background: #967761;

    animation:
        scrollLine
        2s ease-in-out infinite;
}


/* =====================================================
   SERVICES LIST
===================================================== */

.services-list {

    padding: 120px 0;

    background: #f5eee4;
}


.services-container {

    width: min(1100px, 88%);

    margin: 0 auto;
}


/* =====================================================
   SECTION HEADING
===================================================== */

.services-heading {

    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    gap: 70px;

    margin-bottom: 65px;
}


.section-eyebrow {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #9a755b;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 2.5px;
}


.section-eyebrow span {

    width: 28px;

    height: 1px;

    background: #9a755b;
}


.services-heading h2 {

    margin: 15px 0 0;

    color: #40291f;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(
            45px,
            5.5vw,
            70px
        );

    line-height: .95;

    letter-spacing: -3px;

    font-weight: 500;
}


.services-heading h2 em {

    color: #8c634a;

    font-weight: 400;
}


.services-heading > p {

    max-width: 320px;

    margin: 0;

    color: #786455;

    font-size: 13px;

    line-height: 1.8;
}


/* =====================================================
   SERVICE CARD
===================================================== */

.service {

    position: relative;

    display: flex;

    align-items: center;

    gap: 40px;

    padding: 30px 35px;

    margin-bottom: 25px;

    background: #fcf8f3;

    border-radius: 18px;

    box-shadow:
        0 4px 20px
        rgba(60, 35, 20, 0.06);

    border:
        1px solid #ede3d7;

    transition:
        all .4s ease;
}


.service:last-child {

    margin-bottom: 0;
}


.service:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 20px 45px
        rgba(60, 35, 20, 0.12);

    border-color:
        #dcc9b6;

    background: #ffffff;
}


/* =====================================================
   CIRCULAR SERVICE IMAGE
===================================================== */

.service-image-wrapper {

    flex-shrink: 0;

    width: 130px;

    height: 130px;

    border-radius: 50%;

    overflow: hidden;

    background: #e8dacb;

    border:
        3px solid #f5eee4;

    box-shadow:
        0 8px 25px
        rgba(60, 35, 20, 0.10);

    transition:
        transform .4s ease,
        box-shadow .4s ease;

    display: flex;

    align-items: center;

    justify-content: center;
}


.service:hover
.service-image-wrapper {

    transform:
        scale(1.05)
        rotate(-3deg);

    box-shadow:
        0 12px 35px
        rgba(60, 35, 20, 0.18);
}


.service-image-wrapper img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;
}


/* =====================================================
   SERVICE CONTENT
===================================================== */

.service-content {

    flex: 1;

    min-width: 0;
}


.service-label {

    margin-bottom: 8px;

    color: #a27d63;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 2.5px;
}


.service h2 {

    margin: 0 0 12px;

    color: #40291f;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 32px;

    line-height: 1.1;

    font-weight: 500;

    transition:
        color .3s ease;
}


.service:hover h2 {

    color: #76503b;
}


.service p {

    max-width: 570px;

    margin: 0;

    color: #786455;

    font-size: 14px;

    line-height: 1.8;
}


/* =====================================================
   SERVICE ARROW
===================================================== */

.service-arrow {

    flex-shrink: 0;

    width: 44px;

    height: 44px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid #d1bba9;

    border-radius: 50%;

    color: #654635;

    font-size: 18px;

    opacity: .5;

    transition:
        all .35s ease;
}


.service:hover .service-arrow {

    transform:
        translateX(6px)
        scale(1.05);

    background: #4c3023;

    color: #fff8f1;

    opacity: 1;

    border-color: #4c3023;
}


/* =====================================================
   CTA SECTION
===================================================== */

.services-cta {

    position: relative;

    overflow: hidden;

    padding: 120px 20px;

    text-align: center;

    background:
        linear-gradient(
            135deg,
            #6f4b38,
            #432b20
        );

    color: #fff8f0;
}


.services-cta::before {

    content: "";

    position: absolute;

    width: 500px;

    height: 500px;

    left: -230px;

    top: -270px;

    border-radius: 50%;

    border:
        1px solid
        rgba(220,193,166,.14);
}


.services-cta::after {

    content: "";

    position: absolute;

    width: 350px;

    height: 350px;

    right: -160px;

    bottom: -210px;

    border-radius: 50%;

    border:
        1px solid
        rgba(220,193,166,.12);
}


.services-cta-container {

    position: relative;

    z-index: 2;
}


/* CTA SYMBOL */

.cta-symbol {

    width: 50px;

    height: 50px;

    margin:
        0 auto 25px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid #b99577;

    border-radius: 50%;

    color: #d4b394;

    animation:
        rotateStar
        8s linear infinite;
}


.cta-eyebrow {

    margin-bottom: 25px;

    color: #c6a487;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 3px;
}


.services-cta h2 {

    margin: 0;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(
            50px,
            7vw,
            85px
        );

    line-height: .95;

    letter-spacing: -4px;

    font-weight: 400;
}


.services-cta h2 em {

    color: #cba98a;

    font-style: italic;
}


.services-cta p {

    max-width: 430px;

    margin:
        25px auto 35px;

    color: #cdb9a7;

    font-size: 13px;

    line-height: 1.8;
}


/* CTA BUTTON */

.cta-button {

    display: inline-flex;

    align-items: center;

    gap: 25px;

    padding: 16px 22px;

    background: #f0dfcd;

    color: #4b3022;

    text-decoration: none;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 1px;

    transition:
        transform .3s ease,
        background .3s ease,
        gap .3s ease;
}


.cta-button:hover {

    transform:
        translateY(-4px);

    background: #fff5e9;

    gap: 35px;
}


.cta-button span {

    font-size: 17px;
}


/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes fadeUp {

    from {

        opacity: 0;

        transform:
            translateY(30px);
    }

    to {

        opacity: 1;

        transform:
            translateY(0);
    }
}


@keyframes floatingCircle {

    0%, 100% {

        transform:
            translateY(0)
            rotate(0deg);
    }

    50% {

        transform:
            translateY(20px)
            rotate(5deg);
    }
}


@keyframes floatingSmall {

    0%, 100% {

        transform:
            translateY(0);
    }

    50% {

        transform:
            translateY(-18px);
    }
}


@keyframes scrollLine {

    0% {

        width: 20px;

        opacity: .4;
    }

    50% {

        width: 50px;

        opacity: 1;
    }

    100% {

        width: 20px;

        opacity: .4;
    }
}


@keyframes rotateStar {

    from {

        transform:
            rotate(0deg);
    }

    to {

        transform:
            rotate(360deg);
    }
}


@keyframes serviceReveal {

    from {

        opacity: 0;

        transform:
            translateY(30px);
    }

    to {

        opacity: 1;

        transform:
            translateY(0);
    }
}


/* =====================================================
   SERVICE REVEAL
===================================================== */

.reveal-service {

    opacity: 0;

    animation:
        serviceReveal
        .8s ease forwards;
}


/*
 * 6 service cards
 * Different delays for each card
 */

.service:nth-child(2) {
    animation-delay: .1s;
}

.service:nth-child(3) {
    animation-delay: .2s;
}

.service:nth-child(4) {
    animation-delay: .3s;
}

.service:nth-child(5) {
    animation-delay: .4s;
}

.service:nth-child(6) {
    animation-delay: .5s;
}

.service:nth-child(7) {
    animation-delay: .6s;
}


/* =====================================================
   RESPONSIVE - TABLET
===================================================== */

@media (max-width: 900px) {

    .services-hero {

        min-height: 550px;

        padding-top:
            135px !important;
    }


    .services-heading {

        align-items:
            flex-start;

        flex-direction:
            column;

        gap: 25px;
    }


    .services-heading > p {

        max-width: 500px;
    }


    .service {

        flex-direction:
            column;

        text-align:
            center;

        padding:
            35px 25px;

        gap: 25px;
    }


    .service-image-wrapper {

        width: 110px;

        height: 110px;
    }


    .service-arrow {

        display: none;
    }

}


/* =====================================================
   RESPONSIVE - MOBILE
===================================================== */

@media (max-width: 650px) {

    header,
    .site-header,
    .main-header,
    .navbar,
    body > header {

        position:
            fixed !important;

        top: 0 !important;

        z-index:
            999999 !important;
    }


    .services-hero {

        min-height: 540px;

        padding-top:
            125px !important;
    }


    .services-hero-container {

        width: 88%;

        padding:
            60px 0;
    }


    .services-hero h1 {

        font-size: 56px;

        letter-spacing: -3px;
    }


    .services-hero-text {

        font-size: 13px;

        line-height: 1.8;
    }


    .services-hero::before {

        width: 300px;

        height: 300px;

        right: -160px;

        top: -100px;
    }


    .services-hero::after {

        width: 120px;

        height: 120px;

        right: 50px;
    }


    .services-list {

        padding:
            80px 0;
    }


    .services-container {

        width: 88%;
    }


    .services-heading {

        margin-bottom:
            40px;
    }


    .services-heading h2 {

        font-size: 48px;

        letter-spacing: -2px;
    }


    .service {

        flex-direction:
            column;

        text-align:
            center;

        padding:
            30px 15px;

        gap: 20px;
    }


    .service-image-wrapper {

        width: 90px;

        height: 90px;
    }


    .service h2 {

        font-size: 24px;
    }


    .service p {

        font-size: 13px;

        line-height: 1.7;
    }


    .service-label {

        font-size: 8px;
    }


    .services-cta {

        padding:
            90px 20px;
    }


    .services-cta h2 {

        font-size: 55px;

        letter-spacing: -3px;
    }

}


/* =====================================================
   REDUCED MOTION
===================================================== */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {

        animation-duration:
            .01ms !important;

        animation-iteration-count:
            1 !important;

        scroll-behavior:
            auto !important;

        transition-duration:
            .01ms !important;
    }

}

</style>

@endsection