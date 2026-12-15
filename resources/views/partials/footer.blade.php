<footer class="site-footer">

    <div class="footer-main">
        <a href="{{ route('login') }}" class="footer-brand">
            FROSTÉ<span>.</span>
        </a>

        <p class="footer-tagline">
            A Little Scoop of Happiness.
        </p>
    </div>

    <div class="footer-bottom">
        <p>© 2026 FROSTÉ Gelato. All rights reserved.</p>
        <span>CRAFTED WITH HAPPINESS</span>
    </div>

</footer>

<style>
    .site-footer {
        position: relative;
        background: linear-gradient(115deg, #17263B, #263A53);
        color: #F2F2F0;
        padding: 28px 5.5% 18px;
        border-top: 1px solid #C4C9CE;
    }

    .site-footer::before {
        content: "";
        position: absolute;
        top: 0;
        left: 5.5%;
        right: 5.5%;
        height: 1px;
        background: linear-gradient(
            90deg,
            transparent,
            #E5E8EB,
            #929DA8,
            #E5E8EB,
            transparent
        );
    }

    .footer-main {
        max-width: 1500px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 22px;
    }

    .footer-brand {
        color: #F2F2F0;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 6px;
    }

    .footer-brand span {
        color: #BFC7D0;
    }

    .footer-tagline {
        margin: 0;
        color: #D5DBE1;
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 15px;
    }

    .footer-bottom {
        max-width: 1500px;
        margin: auto;
        padding-top: 15px;
        border-top: 1px solid rgba(210, 218, 226, .25);
        display: flex;
        justify-content: space-between;
        gap: 15px;
        color: #BFC8D2;
        font-size: 11px;
        letter-spacing: .5px;
    }

    .footer-bottom p {
        margin: 0;
    }

    .footer-bottom span {
        letter-spacing: 2px;
        font-size: 9px;
    }

    @media (max-width: 600px) {
        .footer-main {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }

        .footer-bottom {
            flex-direction: column;
            gap: 8px;
        }
    }
</style>
