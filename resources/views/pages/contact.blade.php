@extends('layouts.app')

@section('content')

<div class="contact-page">

    <!-- =====================================================
         CONTACT HERO
    ===================================================== -->

    <section class="contact-hero">

        <div class="hero-decoration hero-decoration-one"></div>
        <div class="hero-decoration hero-decoration-two"></div>

        <div class="contact-container">

            <div class="contact-eyebrow">
                <span></span>
                WE'D LOVE TO HEAR FROM YOU
            </div>

            <h1>
                Come have a
                <em>coffee with us.</em>
            </h1>

            <p class="contact-hero-text">
                Whether you have a question, want to make a reservation,
                or simply want to say hello, Bloom Café is always happy
                to hear from you.
            </p>

            <div class="hero-scroll">

                <span>Scroll to connect</span>

                <div class="scroll-line"></div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         CONTACT INFORMATION + FORM
    ===================================================== -->

    <section class="contact-section">

        <div class="contact-container contact-grid">

            <!-- LEFT SIDE -->

            <div class="contact-details">

                <div class="section-eyebrow">
                    <span></span>
                    FIND US
                </div>

                <h2>
                    Bloom
                    <em>Café.</em>
                </h2>

                <p class="contact-intro">
                    A warm little corner in Cavite made for good coffee,
                    slow mornings, meaningful conversations, and
                    memorable moments.
                </p>


                <!-- LOCATION -->

                <div class="info-item">

                    <div class="info-number">
                        01
                    </div>

                    <div class="info-content">

                        <h3>
                            Visit Us
                        </h3>

                        <p>
                            123 Coffee Street,<br>
                            Cavite, Philippines
                        </p>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="info-item">

                    <div class="info-number">
                        02
                    </div>

                    <div class="info-content">

                        <h3>
                            Email
                        </h3>

                        <p>
                            hello@bloomcafe.com
                        </p>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="info-item">

                    <div class="info-number">
                        03
                    </div>

                    <div class="info-content">

                        <h3>
                            Call Us
                        </h3>

                        <p>
                            +63 912 345 6789
                        </p>

                    </div>

                </div>


                <!-- HOURS -->

                <div class="info-item">

                    <div class="info-number">
                        04
                    </div>

                    <div class="info-content">

                        <h3>
                            Opening Hours
                        </h3>

                        <p>
                            Monday – Sunday<br>
                            7:00 AM – 9:00 PM
                        </p>

                    </div>

                </div>


                <!-- SOCIAL -->

                <div class="social-row">

                    <a href="#" class="social-link">
                        Instagram
                        <span>↗</span>
                    </a>

                    <a href="#" class="social-link">
                        Facebook
                        <span>↗</span>
                    </a>

                </div>

            </div>


            <!-- RIGHT SIDE FORM -->

            <div class="contact-form-wrapper">

                <div class="form-decoration"></div>

                <div class="form-top">

                    <div>

                        <div class="section-eyebrow form-label">
                            <span></span>
                            SEND A MESSAGE
                        </div>

                        <h2>
                            Let's talk.
                        </h2>

                    </div>

                    <div class="form-number">
                        01 / 04
                    </div>

                </div>


                <p class="form-description">
                    Have a question or just want to say hello?
                    Fill out the form below and we'll get back to you.
                </p>


                <form class="contact-form">

                    <!-- NAME -->

                    <div class="form-group">

                        <label for="name">
                            Your Name
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            placeholder="Enter your name"
                        >

                    </div>


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                        >

                    </div>


                    <!-- MESSAGE -->

                    <div class="form-group">

                        <label for="message">
                            Your Message
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            placeholder="Tell us something..."
                        ></textarea>

                    </div>


                    <!-- BUTTON -->

                    <button
                        type="button"
                        class="send-button"
                    >

                        <span>
                            Send Message
                        </span>

                        <span class="send-arrow">
                            →
                        </span>

                    </button>

                </form>

            </div>

        </div>

    </section>


    <!-- =====================================================
         BOTTOM CTA
    ===================================================== -->

    <section class="contact-cta">

        <div class="cta-circle cta-circle-one"></div>
        <div class="cta-circle cta-circle-two"></div>

        <div class="cta-content">

            <div class="cta-star">
                ✦
            </div>

            <div class="cta-eyebrow">
                FRESH · WARM · SIMPLE
            </div>

            <h2>
                Your table is
                <em>waiting.</em>
            </h2>

            <p>
                Come by Bloom Café and make your next
                moment a little warmer.
            </p>

            <a
                href="{{ route('services') }}"
                class="cta-button"
            >
                Explore Our Menu
                <span>→</span>
            </a>

        </div>

    </section>

</div>


<style>

/* =====================================================
   BLOOM CAFÉ CONTACT PAGE
===================================================== */

.contact-page {

    --cream: #f5eee4;
    --cream-light: #faf5ed;

    --beige: #e5d4c1;
    --beige-dark: #c9a987;

    --mocha: #8c6248;
    --brown: #715744;

    --dark-brown: #493025;
    --espresso: #38231a;

    --light-brown: #a77e5f;

    background: var(--cream);

    color: var(--dark-brown);

    overflow: hidden;

    /*
       IMPORTANT:
       Removed the old padding-top: 78px
       because it was creating extra space.
    */

    padding-top: 0;

}


/* =====================================================
   HEADER
===================================================== */

/*
   Keep navbar fixed.
*/

body > header,
header,
.navbar,
.site-header,
.main-header {

    position: fixed !important;

    top: 0;
    left: 0;

    width: 100%;

    z-index: 9999;

}


/* =====================================================
   CONTAINER
===================================================== */

.contact-container {

    width: min(1100px, 88%);

    margin: 0 auto;

}


/* =====================================================
   HERO
===================================================== */

.contact-hero {

    position: relative;

    /*
       Instead of centering everything vertically,
       we position the content from the top.
    */

    min-height: 610px;

    display: flex;

    align-items: flex-start;

    overflow: hidden;

    background:

        radial-gradient(
            circle at 85% 25%,
            rgba(173, 132, 100, .22),
            transparent 25%
        ),

        linear-gradient(
            135deg,
            #faf5ed 0%,
            #f5eee4 45%,
            #e7d6c2 100%
        );

}


/* =====================================================
   LARGE BROWN CIRCLE
===================================================== */

.contact-hero::before {

    content: "";

    position: absolute;

    width: 570px;

    height: 570px;

    border-radius: 50%;

    /*
       Move the circle upward so there isn't
       a large empty gap above it.
    */

    right: -190px;

    top: -285px;

    background: var(--dark-brown);

    opacity: .96;

    animation:
        floatingCircle 8s ease-in-out infinite;

}


/* =====================================================
   SMALL BEIGE CIRCLE
===================================================== */

.contact-hero::after {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    border-radius: 50%;

    right: 130px;

    bottom: -95px;

    background: var(--beige-dark);

    opacity: .8;

    animation:
        floatingSmall 6s ease-in-out infinite;

}


/* =====================================================
   HERO DECORATIONS
===================================================== */

.hero-decoration {

    position: absolute;

    border-radius: 50%;

    pointer-events: none;

}


.hero-decoration-one {

    width: 14px;

    height: 14px;

    background: var(--mocha);

    right: 32%;

    top: 45%;

    animation:
        pulseDot 3s ease-in-out infinite;

}


.hero-decoration-two {

    width: 8px;

    height: 8px;

    background: var(--beige-dark);

    right: 25%;

    bottom: 25%;

    animation:
        pulseDot 4s ease-in-out infinite;

}


/* =====================================================
   HERO CONTENT
===================================================== */

.contact-hero .contact-container {

    position: relative;

    z-index: 3;

    /*
       Reduced the top spacing.
    */

    padding-top: 115px;

    padding-bottom: 80px;

}


/* =====================================================
   EYEBROW
===================================================== */

.contact-eyebrow {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 30px;

    color: var(--mocha);

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 3px;

    animation:
        fadeUp .8s ease both;

}


.contact-eyebrow span {

    width: 35px;

    height: 1px;

    background: var(--mocha);

}


/* =====================================================
   HERO TITLE
===================================================== */

.contact-hero h1 {

    max-width: 850px;

    margin: 0;

    color: var(--espresso);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(55px, 8vw, 105px);

    line-height: .92;

    letter-spacing: -5px;

    font-weight: 500;

    animation:
        fadeUp .9s ease .1s both;

}


.contact-hero h1 em {

    display: block;

    color: var(--mocha);

    font-style: italic;

    font-weight: 400;

}


/* =====================================================
   HERO DESCRIPTION
===================================================== */

.contact-hero-text {

    max-width: 480px;

    margin-top: 32px;

    color: #725f50;

    font-size: 14px;

    line-height: 1.9;

    animation:
        fadeUp .9s ease .2s both;

}


/* =====================================================
   SCROLL
===================================================== */

.hero-scroll {

    display: flex;

    align-items: center;

    gap: 14px;

    margin-top: 48px;

    color: #856b58;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 2px;

    animation:
        fadeUp .9s ease .3s both;

}


.scroll-line {

    width: 45px;

    height: 1px;

    background: var(--mocha);

    animation:
        scrollLine 2s ease-in-out infinite;

}


/* =====================================================
   CONTACT SECTION
===================================================== */

.contact-section {

    position: relative;

    padding: 120px 0;

    background: var(--cream);

}


.contact-grid {

    display: grid;

    grid-template-columns: .9fr 1.1fr;

    gap: 100px;

    align-items: start;

}


/* =====================================================
   SECTION EYEBROW
===================================================== */

.section-eyebrow {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #9a755b;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 2.5px;

}


.section-eyebrow span {

    width: 28px;

    height: 1px;

    background: #9a755b;

}


/* =====================================================
   CONTACT TITLE
===================================================== */

.contact-details h2 {

    margin: 20px 0 25px;

    color: var(--espresso);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(55px, 6vw, 75px);

    line-height: .95;

    letter-spacing: -4px;

    font-weight: 500;

}


.contact-details h2 em {

    color: var(--mocha);

    font-weight: 400;

}


.contact-intro {

    max-width: 430px;

    margin-bottom: 45px;

    color: #786455;

    font-size: 14px;

    line-height: 1.9;

}


/* =====================================================
   CONTACT INFO
===================================================== */

.info-item {

    display: flex;

    align-items: flex-start;

    gap: 18px;

    padding: 19px 0;

    border-bottom: 1px solid #ded0c1;

    transition:
        transform .3s ease,
        padding-left .3s ease;

}


.info-item:first-of-type {

    border-top: 1px solid #ded0c1;

}


.info-item:hover {

    transform: translateX(6px);

    padding-left: 5px;

}


.info-number {

    flex-shrink: 0;

    width: 36px;

    height: 36px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: var(--beige);

    color: #654633;

    font-size: 8px;

    letter-spacing: 1px;

    transition:
        transform .3s ease,
        background .3s ease;

}


.info-item:hover .info-number {

    transform: rotate(10deg);

    background: #d4b596;

}


.info-content h3 {

    margin: 0 0 6px;

    color: #493025;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 18px;

    font-weight: 600;

}


.info-content p {

    margin: 0;

    color: #816d5d;

    font-size: 12px;

    line-height: 1.7;

}


/* =====================================================
   SOCIAL
===================================================== */

.social-row {

    display: flex;

    gap: 25px;

    margin-top: 35px;

}


.social-link {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    color: #5c4031;

    text-decoration: none;

    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: 1.5px;

    border-bottom: 1px solid #aa8b73;

    padding-bottom: 5px;

    transition: .3s;

}


.social-link:hover {

    color: var(--mocha);

    transform: translateY(-3px);

}


.social-link span {

    font-size: 13px;

}


/* =====================================================
   FORM WRAPPER
===================================================== */

.contact-form-wrapper {

    position: relative;

    overflow: hidden;

    padding: 50px;

    background:

        linear-gradient(
            145deg,
            #4c3023,
            #38231a
        );

    border-radius: 24px;

    box-shadow:
        0 30px 70px
        rgba(55, 32, 21, .18);

    animation:
        formReveal 1s ease .2s both;

}


/* =====================================================
   FORM DECORATION
===================================================== */

.form-decoration {

    position: absolute;

    width: 300px;

    height: 300px;

    border-radius: 50%;

    right: -150px;

    top: -150px;

    border: 1px solid rgba(225, 198, 170, .12);

    pointer-events: none;

}


/* =====================================================
   FORM TOP
===================================================== */

.form-top {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

}


.form-label {

    color: #c7a487;

}


.form-label span {

    background: #c7a487;

}


.form-top h2 {

    margin: 15px 0 0;

    color: #f8efe5;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 50px;

    line-height: 1;

    letter-spacing: -2px;

    font-weight: 400;

}


.form-number {

    color: #c8a78b;

    font-size: 9px;

    letter-spacing: 2px;

    writing-mode: vertical-rl;

}


/* =====================================================
   FORM DESCRIPTION
===================================================== */

.form-description {

    position: relative;

    z-index: 2;

    max-width: 430px;

    margin: 22px 0 40px;

    color: #cbb7a5;

    font-size: 13px;

    line-height: 1.8;

}


/* =====================================================
   FORM
===================================================== */

.contact-form {

    position: relative;

    z-index: 2;

    display: flex;

    flex-direction: column;

}


.form-group {

    margin-bottom: 28px;

}


.form-group label {

    display: block;

    margin-bottom: 9px;

    color: #c9a98c;

    font-size: 9px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1.8px;

}


.form-group input,
.form-group textarea {

    width: 100%;

    box-sizing: border-box;

    border: none;

    border-bottom: 1px solid #806352;

    outline: none;

    background: transparent;

    padding: 13px 0;

    color: #fff8f1;

    font-family: inherit;

    font-size: 13px;

    transition:
        border-color .3s ease,
        padding-left .3s ease;

}


.form-group input::placeholder,
.form-group textarea::placeholder {

    color: #a9917f;

}


.form-group input:focus,
.form-group textarea:focus {

    border-color: #d1af90;

    padding-left: 7px;

}


.form-group textarea {

    resize: none;

}


/* =====================================================
   SEND BUTTON
===================================================== */

.send-button {

    align-self: flex-start;

    display: inline-flex;

    align-items: center;

    gap: 30px;

    border: none;

    background: #e2c8ac;

    color: #40291e;

    padding: 16px 21px;

    font-family: inherit;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 1px;

    cursor: pointer;

    transition:
        background .3s ease,
        transform .3s ease,
        gap .3s ease;

}


.send-button:hover {

    background: #f4e2ce;

    transform: translateY(-3px);

    gap: 38px;

}


.send-arrow {

    font-size: 17px;

}


/* =====================================================
   BOTTOM CTA
===================================================== */

.contact-cta {

    position: relative;

    overflow: hidden;

    padding: 125px 20px;

    text-align: center;

    background:

        linear-gradient(
            135deg,
            #704c38,
            #432b20
        );

    color: #fff8f0;

}


/* =====================================================
   CTA CIRCLES
===================================================== */

.cta-circle {

    position: absolute;

    border-radius: 50%;

    border: 1px solid rgba(220, 193, 166, .15);

    pointer-events: none;

}


.cta-circle-one {

    width: 520px;

    height: 520px;

    left: -250px;

    top: -280px;

}


.cta-circle-two {

    width: 360px;

    height: 360px;

    right: -180px;

    bottom: -210px;

}


/* =====================================================
   CTA CONTENT
===================================================== */

.cta-content {

    position: relative;

    z-index: 2;

}


.cta-star {

    width: 52px;

    height: 52px;

    margin: 0 auto 25px;

    display: flex;

    align-items: center;

    justify-content: center;

    border: 1px solid #b99577;

    border-radius: 50%;

    color: #d4b394;

    animation:
        rotateStar 8s linear infinite;

}


.cta-eyebrow {

    color: #c6a487;

    font-size: 9px;

    letter-spacing: 3px;

    font-weight: 700;

    margin-bottom: 25px;

}


.contact-cta h2 {

    margin: 0;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        clamp(50px, 7vw, 85px);

    line-height: .95;

    letter-spacing: -4px;

    font-weight: 400;

}


.contact-cta h2 em {

    color: #cba98a;

    font-style: italic;

}


.contact-cta p {

    max-width: 430px;

    margin: 25px auto 35px;

    color: #cdb9a7;

    font-size: 13px;

    line-height: 1.8;

}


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

    transform: translateY(-3px);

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

        transform: translateY(28px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}


@keyframes formReveal {

    from {

        opacity: 0;

        transform:
            translateY(35px)
            scale(.98);

    }

    to {

        opacity: 1;

        transform:
            translateY(0)
            scale(1);

    }

}


@keyframes floatingCircle {

    0%,
    100% {

        transform:
            translateY(0)
            rotate(0deg);

    }

    50% {

        transform:
            translateY(20px)
            rotate(4deg);

    }

}


@keyframes floatingSmall {

    0%,
    100% {

        transform:
            translateY(0);

    }

    50% {

        transform:
            translateY(-18px);

    }

}


@keyframes pulseDot {

    0%,
    100% {

        transform: scale(1);

        opacity: .7;

    }

    50% {

        transform: scale(1.5);

        opacity: .3;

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

        transform: rotate(0deg);

    }

    to {

        transform: rotate(360deg);

    }

}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 900px) {

    .contact-container {

        width: 88%;

    }


    .contact-hero {

        min-height: 560px;

    }


    .contact-hero .contact-container {

        padding-top: 100px;

    }


    .contact-grid {

        grid-template-columns: 1fr;

        gap: 70px;

    }


    .contact-details {

        max-width: 650px;

        margin: auto;

    }


    .contact-form-wrapper {

        width: 100%;

        box-sizing: border-box;

        max-width: 650px;

        margin: auto;

    }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    .contact-page {

        padding-top: 0;

    }


    .contact-hero {

        min-height: 520px;

    }


    .contact-hero .contact-container {

        width: 88%;

        padding-top: 85px;

        padding-bottom: 60px;

    }


    .contact-hero h1 {

        font-size: 56px;

        letter-spacing: -3px;

    }


    .contact-hero-text {

        font-size: 13px;

    }


    /*
       Smaller circle on mobile
    */

    .contact-hero::before {

        width: 320px;

        height: 320px;

        right: -190px;

        top: -150px;

    }


    .contact-hero::after {

        width: 120px;

        height: 120px;

        right: 30px;

    }


    .contact-section {

        padding: 85px 0;

    }


    .contact-grid {

        width: 88%;

        gap: 60px;

    }


    .contact-details h2 {

        font-size: 55px;

    }


    .contact-intro {

        font-size: 13px;

    }


    .contact-form-wrapper {

        padding: 32px 25px;

        border-radius: 18px;

    }


    .form-top h2 {

        font-size: 42px;

    }


    .form-number {

        font-size: 8px;

    }


    .social-row {

        flex-wrap: wrap;

    }


    .contact-cta {

        padding: 90px 20px;

    }


    .contact-cta h2 {

        font-size: 55px;

        letter-spacing: -3px;

    }


    .cta-circle-one {

        width: 300px;

        height: 300px;

        left: -180px;

        top: -150px;

    }


    .cta-circle-two {

        width: 220px;

        height: 220px;

        right: -120px;

        bottom: -130px;

    }

}

</style>

@endsection