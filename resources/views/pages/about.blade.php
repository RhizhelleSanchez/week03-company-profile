@extends('layouts.app')

@section('content')

<style>
/* =====================================================
   GOOGLE FONTS
===================================================== */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');


/* =====================================================
   VARIABLES
===================================================== */
:root {
    --mocha: #c79b79;
    --brown: #5a3d2e;
    --espresso: #3b241b;
    --dark: #1d0f0a;
    --caramel: #c9a384;
    --cream: #f8efe5;
    --light-cream: #f4eadf;
    --soft-brown: #ead8c9;
}


/* =====================================================
   RESET
===================================================== */
* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    background: var(--light-cream);
    font-family: 'DM Sans', sans-serif;
    padding-top: 78px;
}


/* =====================================================
   FIXED HEADER
===================================================== */
header,
.site-header,
.main-header,
.navbar {
    position: fixed !important;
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

    justify-content: flex-start !important;
}


/* =====================================================
   HEADER LOGO
===================================================== */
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

    margin-right: auto !important;
}


/* =====================================================
   NAVIGATION
===================================================== */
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


/* =====================================================
   NAV LINKS
===================================================== */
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

    transition:
        color .25s ease,
        transform .25s ease !important;
}

header nav a:hover,
.site-header nav a:hover,
.main-header nav a:hover,
.navbar nav a:hover {

    color: #ffffff !important;

    transform: translateY(-2px);
}


/* =====================================================
   VISIT BUTTON
===================================================== */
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

    transition:
        background .25s ease,
        transform .25s ease,
        box-shadow .25s ease !important;
}

header .visit-btn:hover,
.site-header .visit-btn:hover,
.main-header .visit-btn:hover,
.navbar .visit-btn:hover {

    background: #120a07 !important;

    transform: translateY(-2px);

    box-shadow: 0 8px 20px rgba(0,0,0,.25);
}


/* =====================================================
   CONTAINER
===================================================== */
.container {

    max-width: 1200px;

    margin: 0 auto;

    padding: 0 20px;
}


/* =====================================================
   EYEBROW
===================================================== */
.eyebrow {

    color: #8b6a54;

    font-size: 10px;

    letter-spacing: 2.5px;

    font-weight: 600;

    margin-bottom: 20px;
}


/* =====================================================
   ABOUT HERO
===================================================== */
.about-hero {

    padding: 100px 0 130px;

    background: #e2d0bb;

    position: relative;

    overflow: hidden;
}


/* Decorative circle */
.about-hero::after {

    content: "";

    position: absolute;

    width: 500px;
    height: 500px;

    right: -180px;
    top: -150px;

    border-radius: 50%;

    background: rgba(199,155,121,.12);

    pointer-events: none;

    animation: floatingCircle 7s ease-in-out infinite;
}


@keyframes floatingCircle {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(20px);
    }
}


.about-hero h1 {

    position: relative;
    z-index: 2;

    font-family: 'Playfair Display', serif;

    font-size: clamp(55px, 8vw, 100px);

    line-height: .95;

    letter-spacing: -5px;

    max-width: 900px;

    animation: fadeUp 1s ease forwards;

    opacity: 0;
}


.about-hero h1 em {

    color: var(--mocha);

    font-style: italic;
}


.about-hero p {

    position: relative;
    z-index: 2;

    margin-top: 35px;

    max-width: 500px;

    line-height: 1.8;

    color: var(--brown);

    animation: fadeUp 1s ease .2s forwards;

    opacity: 0;
}


/* =====================================================
   ABOUT CONTENT
===================================================== */
.section {

    padding: 120px 0;
}


.about-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 100px;

    align-items: center;
}


.about-grid h2 {

    font-family: 'Playfair Display', serif;

    font-size: 50px;

    line-height: 1.05;

    margin: 0;

    animation: fadeUp 1s ease .1s forwards;

    opacity: 0;
}


.about-grid p {

    color: var(--brown);

    line-height: 1.9;

    margin-bottom: 25px;

    animation: fadeUp 1s ease .3s forwards;

    opacity: 0;
}


/* =====================================================
   VALUES
===================================================== */
.values {

    background: var(--espresso);

    color: var(--cream);

    padding: 100px 0;
}


.values .eyebrow {

    color: var(--caramel);

    margin-bottom: 20px;
}


.values-grid {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    margin-top: 45px;

    gap: 20px;
}


.values-grid div {

    border-top: 1px solid #5c4436;

    padding-top: 20px;

    animation: fadeUp 1s ease forwards;

    opacity: 0;
}


.values-grid div:nth-child(1) {
    animation-delay: .1s;
}

.values-grid div:nth-child(2) {
    animation-delay: .2s;
}

.values-grid div:nth-child(3) {
    animation-delay: .3s;
}

.values-grid div:nth-child(4) {
    animation-delay: .4s;
}


.values-grid span {

    color: var(--caramel);

    font-size: 12px;
}


.values-grid h3 {

    font-family: 'Playfair Display', serif;

    font-size: 30px;

    margin: 35px 0 15px;
}


.values-grid p {

    color: #c8b6a5;

    font-size: 14px;

    line-height: 1.7;
}


/* =====================================================
   FOOTER
===================================================== */
.bloom-footer {

    position: relative;

    background:
        radial-gradient(
            circle at 15% 20%,
            rgba(199,155,121,.08),
            transparent 30%
        ),
        radial-gradient(
            circle at 85% 70%,
            rgba(199,155,121,.06),
            transparent 30%
        ),
        #1b0d08;

    color: var(--cream);

    overflow: hidden;

    padding: 95px 0 28px;
}


/* =====================================================
   FOOTER DECORATIVE GLOW
===================================================== */
.footer-glow {

    position: absolute;

    width: 420px;
    height: 420px;

    border-radius: 50%;

    background: rgba(199,155,121,.035);

    filter: blur(2px);

    right: -160px;
    top: -180px;

    pointer-events: none;

    animation: footerFloat 9s ease-in-out infinite;
}


@keyframes footerFloat {

    0%,
    100% {
        transform: translate(0, 0);
    }

    50% {
        transform: translate(-20px, 25px);
    }
}


/* =====================================================
   FOOTER CONTAINER
===================================================== */
.footer-container {

    position: relative;

    z-index: 2;

    width: min(1200px, 90%);

    margin: auto;
}


/* =====================================================
   FOOTER TOP
===================================================== */
.footer-top {

    display: grid;

    grid-template-columns: 1.5fr .8fr 1fr;

    gap: 100px;

    padding-bottom: 75px;
}


/* =====================================================
   FOOTER BRAND
===================================================== */
.footer-brand {

    animation: footerReveal .9s ease both;
}


.footer-logo {

    display: inline-block;

    font-family: 'Playfair Display', serif;

    font-size: 55px;

    font-weight: 500;

    letter-spacing: -2px;

    color: #f7e9dc;

    text-decoration: none;

    margin-bottom: 25px;

    transition:
        color .3s ease,
        transform .3s ease;
}


.footer-logo:hover {

    color: var(--mocha);

    transform: translateY(-3px);
}


.footer-brand p {

    max-width: 470px;

    color: #c9b5a5;

    font-size: 15px;

    line-height: 1.9;

    margin: 0;
}


/* =====================================================
   FOOTER COLUMN
===================================================== */
.footer-column {

    animation: footerReveal .9s ease both;
}


.footer-column:nth-child(2) {
    animation-delay: .12s;
}


.footer-column:nth-child(3) {
    animation-delay: .24s;
}


.footer-title {

    color: var(--caramel);

    font-size: 10px;

    font-weight: 600;

    letter-spacing: 3px;

    margin-bottom: 32px;

    text-transform: uppercase;
}


/* =====================================================
   FOOTER NAV
===================================================== */
.footer-links {

    display: flex;

    flex-direction: column;

    gap: 18px;
}


.footer-links a {

    position: relative;

    width: fit-content;

    color: #ead9ca;

    font-size: 14px;

    text-decoration: none;

    transition:
        color .3s ease,
        transform .3s ease;
}


.footer-links a::after {

    content: "";

    position: absolute;

    left: 0;

    bottom: -5px;

    width: 0;

    height: 1px;

    background: var(--mocha);

    transition: width .3s ease;
}


.footer-links a:hover {

    color: #ffffff;

    transform: translateX(5px);
}


.footer-links a:hover::after {

    width: 100%;
}


/* =====================================================
   CONTACT INFO
===================================================== */
.footer-contact {

    display: flex;

    flex-direction: column;

    gap: 17px;
}


.footer-contact a,
.footer-contact span {

    color: #ead9ca;

    font-size: 14px;

    line-height: 1.5;

    text-decoration: none;

    transition: color .3s ease;
}


.footer-contact a:hover {

    color: var(--mocha);
}


/* =====================================================
   FOOTER SOCIAL
===================================================== */
.footer-social {

    display: flex;

    gap: 10px;

    margin-top: 28px;
}


.social-link {

    width: 38px;
    height: 38px;

    border: 1px solid rgba(255,255,255,.14);

    border-radius: 50%;

    display: flex;

    align-items: center;
    justify-content: center;

    color: #ead9ca;

    text-decoration: none;

    font-size: 12px;

    transition:
        background .3s ease,
        color .3s ease,
        border-color .3s ease,
        transform .3s ease;
}


.social-link:hover {

    background: var(--mocha);

    color: #24130d;

    border-color: var(--mocha);

    transform: translateY(-4px);
}


/* =====================================================
   FOOTER DIVIDER
===================================================== */
.footer-divider {

    width: 100%;

    height: 1px;

    background: rgba(255,255,255,.10);

    position: relative;

    overflow: hidden;
}


.footer-divider::after {

    content: "";

    position: absolute;

    top: 0;
    left: -20%;

    width: 20%;

    height: 1px;

    background: var(--mocha);

    animation: dividerMove 5s ease-in-out infinite;
}


@keyframes dividerMove {

    0% {
        left: -20%;
    }

    50% {
        left: 100%;
    }

    100% {
        left: 100%;
    }
}


/* =====================================================
   FOOTER BOTTOM
===================================================== */
.footer-bottom {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding-top: 25px;

    gap: 20px;
}


.footer-copyright {

    color: #9e8270;

    font-size: 12px;
}


.footer-tagline {

    display: flex;

    align-items: center;

    gap: 9px;

    color: #9e8270;

    font-size: 11px;

    letter-spacing: 1px;

    text-transform: uppercase;
}


.footer-tagline span {

    color: var(--mocha);

    font-size: 15px;

    animation: heartbeat 2s ease-in-out infinite;
}


@keyframes heartbeat {

    0%,
    100% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.25);
    }
}


/* =====================================================
   FOOTER REVEAL
===================================================== */
@keyframes footerReveal {

    from {

        opacity: 0;

        transform: translateY(25px);
    }

    to {

        opacity: 1;

        transform: translateY(0);
    }
}


/* =====================================================
   MAIN FADE ANIMATION
===================================================== */
@keyframes fadeUp {

    from {

        opacity: 0;

        transform: translateY(30px);
    }

    to {

        opacity: 1;

        transform: translateY(0);
    }
}


/* =====================================================
   TABLET
===================================================== */
@media (max-width: 900px) {

    body {
        padding-top: 72px;
    }

    header,
    .site-header,
    .main-header,
    .navbar {

        height: 72px !important;

        min-height: 72px !important;
    }

    header nav,
    .site-header nav,
    .main-header nav,
    .navbar nav {

        gap: 25px !important;
    }


    .about-grid {

        grid-template-columns: 1fr;

        gap: 50px;
    }


    .values-grid {

        grid-template-columns: 1fr 1fr;
    }


    /* FOOTER */

    .footer-top {

        grid-template-columns: 1fr 1fr;

        gap: 60px;
    }


    .footer-brand {

        grid-column: 1 / -1;
    }
}


/* =====================================================
   MOBILE
===================================================== */
@media (max-width: 600px) {

    body {
        padding-top: 68px;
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


    /* ABOUT */

    .about-hero {

        padding: 75px 0 85px;
    }


    .about-hero h1 {

        font-size: 45px;

        letter-spacing: -2px;
    }


    .about-grid h2 {

        font-size: 38px;
    }


    .section {

        padding: 80px 0;
    }


    .values {

        padding: 80px 0;
    }


    .values-grid {

        grid-template-columns: 1fr;
    }


    /* FOOTER */

    .bloom-footer {

        padding: 75px 0 25px;
    }


    .footer-top {

        grid-template-columns: 1fr;

        gap: 50px;

        padding-bottom: 55px;
    }


    .footer-brand {

        grid-column: auto;
    }


    .footer-logo {

        font-size: 45px;

        letter-spacing: -1.5px;
    }


    .footer-brand p {

        font-size: 14px;

        max-width: 360px;
    }


    .footer-title {

        margin-bottom: 24px;
    }


    .footer-bottom {

        flex-direction: column;

        align-items: flex-start;

        padding-top: 22px;
    }


    .footer-tagline {

        font-size: 10px;
    }
}


/* =====================================================
   REDUCED MOTION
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


<!-- =====================================================
     ABOUT HERO
===================================================== -->
<section class="about-hero">

    <div class="container">

        <div class="eyebrow">
            OUR STORY
        </div>

        <h1>
            A small café with
            <em>a big heart.</em>
        </h1>

        <p>
            Bloom Café was created around one simple idea:
            beautiful moments don't need to be complicated.
        </p>

    </div>

</section>


<!-- =====================================================
     ABOUT CONTENT
===================================================== -->
<section class="about-content section">

    <div class="container about-grid">

        <div>

            <div class="eyebrow">
                OUR BEGINNING
            </div>

            <h2>
                Made for slow mornings
                and good conversations.
            </h2>

        </div>


        <div>

            <p>
                Bloom Café started as a small neighborhood
                café built around the love of coffee,
                food, and community.
            </p>

            <p>
                Today, we continue to create a warm space
                where guests can pause, relax, and enjoy
                something made with care.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     VALUES
===================================================== -->
<section class="values">

    <div class="container">

        <div class="eyebrow">
            WHAT WE BELIEVE
        </div>


        <div class="values-grid">

            <div>

                <span>01</span>

                <h3>
                    Quality
                </h3>

                <p>
                    We care about every cup and every plate.
                </p>

            </div>


            <div>

                <span>02</span>

                <h3>
                    Warmth
                </h3>

                <p>
                    Everyone deserves to feel welcome.
                </p>

            </div>


            <div>

                <span>03</span>

                <h3>
                    Simplicity
                </h3>

                <p>
                    Good things don't need to be complicated.
                </p>

            </div>


            <div>

                <span>04</span>

                <h3>
                    Community
                </h3>

                <p>
                    We believe cafés bring people together.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     PROFESSIONAL FOOTER
===================================================== -->
<footer class="bloom-footer">

    <!-- Decorative background -->
    <div class="footer-glow"></div>


    <div class="footer-container">


        <!-- =================================================
             FOOTER TOP
        ================================================== -->
        <div class="footer-top">


            <!-- BRAND -->
            <div class="footer-brand">

                <a
                    href="{{ route('home') }}"
                    class="footer-logo"
                >
                    Bloom Café.
                </a>

                <p>
                    Fresh coffee, delicious food, and beautiful
                    moments shared in a warm and welcoming space.
                </p>


                <!-- SOCIALS -->

                <div class="footer-social">

                    <a
                        href="#"
                        class="social-link"
                        aria-label="Facebook"
                    >
                        f
                    </a>

                    <a
                        href="#"
                        class="social-link"
                        aria-label="Instagram"
                    >
                        ◎
                    </a>

                    <a
                        href="#"
                        class="social-link"
                        aria-label="TikTok"
                    >
                        ♪
                    </a>

                </div>

            </div>


            <!-- EXPLORE -->

            <div class="footer-column">

                <div class="footer-title">
                    EXPLORE
                </div>


                <div class="footer-links">

                    <a href="{{ route('home') }}">
                        Home
                    </a>

                    <a href="{{ route('about') }}">
                        About
                    </a>

                    <a href="{{ route('services') }}">
                        Services
                    </a>

                    <a href="{{ route('contact') }}">
                        Contact
                    </a>

                </div>

            </div>


            <!-- CONTACT -->

            <div class="footer-column">

                <div class="footer-title">
                    CONTACT
                </div>


                <div class="footer-contact">

                    <span>
                        123 Coffee Street
                    </span>

                    <span>
                        Cavite, Philippines
                    </span>

                    <a href="mailto:hello@bloomcafe.com">
                        hello@bloomcafe.com
                    </a>

                    <a href="tel:+639123456789">
                        +63 912 345 6789
                    </a>

                </div>

            </div>


        </div>


        <!-- =================================================
             DIVIDER
        ================================================== -->
        <div class="footer-divider"></div>


        <!-- =================================================
             FOOTER BOTTOM
        ================================================== -->
        <div class="footer-bottom">

            <div class="footer-copyright">

                © {{ date('Y') }} Bloom Café.
                All rights reserved.

            </div>


            <div class="footer-tagline">

                Made with

                <span>♥</span>

                for coffee lovers

            </div>

        </div>


    </div>

</footer>


@endsection