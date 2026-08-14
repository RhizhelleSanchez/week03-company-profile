<footer>

    <div class="container">

        <div class="footer-grid">

            <div>
                <div class="footer-logo">
                    Bloom Café.
                </div>

                <p class="footer-text">
                    Fresh coffee, delicious food, and
                    beautiful moments shared in a warm
                    and welcoming space.
                </p>
            </div>

            <div>
                <div class="footer-title">
                    Explore
                </div>

                <ul class="footer-links">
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
            </div>

            <div>
                <div class="footer-title">
                    Contact
                </div>

                <ul class="footer-links">
                    <li>123 Coffee Street</li>
                    <li>Cavite, Philippines</li>
                    <li>hello@bloomcafe.com</li>
                    <li>+63 912 345 6789</li>
                </ul>
            </div>

        </div>

        <div class="copyright">
            © 2026 Bloom Café. All rights reserved.
        </div>

    </div>

</footer>

<style>
    /* FOOTER STYLES */
    footer {
        background: var(--espresso);
        color: var(--cream);
        padding: 70px 0 30px;
        width: 100%;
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
        color: #f3e5d7; /* Cream color na tugma sa header */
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
        color: #b28b70; /* Caramel color */
    }

    .footer-links {
        list-style: none;
        color: #cdbbaa;
        line-height: 2.2;
        font-size: 14px;
        padding: 0;
        margin: 0;
    }

    .footer-links a {
        color: #cdbbaa;
        text-decoration: none;
        transition: color .25s ease;
    }

    .footer-links a:hover {
        color: #ffffff;
    }

    .copyright {
        border-top: 1px solid rgba(255,255,255,.12);
        padding-top: 25px;
        color: #9e8977;
        font-size: 12px;
    }

    /* MOBILE RESPONSIVE */
    @media (max-width: 750px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        
        .footer-text {
            max-width: 100%;
        }
    }
</style>