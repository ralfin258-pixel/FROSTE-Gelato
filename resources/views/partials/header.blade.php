<header class="site-header">
    <div class="header-inner">

        <a href="{{ route('home') }}" class="brand-logo">
            FROSTÉ<span>.</span>
        </a>

        <button class="menu-toggle" id="menuToggle"
                type="button" aria-label="Buka navigasi"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-menu" id="navMenu">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ route('gelato') }}"
               class="{{ request()->routeIs('gelato') ? 'active' : '' }}">
                Our Gelato
            </a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}">
                About
            </a>

            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                Contact
            </a>
        </nav>

    </div>
</header>

<style>
    .site-header {
        width: 100%;
        height: 110px;
        position: relative;
        z-index: 100;
        background: rgba(255, 255, 255, 0.13);
        border-bottom: 1px solid rgba(255, 255, 255, 0.45);
    }

    .header-inner {
        width: 90%;
        max-width: 1600px;
        height: 100%;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .brand-logo {
        color: #25232B;
        font-size: 36px;
        font-weight: 700;
        letter-spacing: 7px;
    }

    .brand-logo span {
        color: #A5A0A7;
    }

    .nav-menu {
        display: flex;
        align-items: center;
        gap: 48px;
    }

    .nav-menu a {
        color: #25232B;
        font-size: 17px;
        padding: 12px 0;
        border-bottom: 2px solid transparent;
        transition: .3s ease;
    }

    .nav-menu a:hover,
    .nav-menu a.active {
        border-bottom-color: #77717B;
    }

    .menu-toggle {
        display: none;
        border: 1px solid #B8ADB9;
        border-radius: 8px;
        padding: 9px;
        background: rgba(255,255,255,.5);
        cursor: pointer;
    }

    .menu-toggle span {
        display: block;
        width: 23px;
        height: 2px;
        margin: 5px;
        background: #25232B;
    }

    @media (max-width: 768px) {
        .site-header {
            height: 85px;
        }

        .brand-logo {
            font-size: 27px;
            letter-spacing: 5px;
        }

        .menu-toggle {
            display: block;
        }

        .nav-menu {
            display: none;
            position: absolute;
            top: 85px;
            left: 0;
            width: 100%;
            padding: 20px 5%;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            background: #F5EAF1;
            border-bottom: 1px solid #C9B8C9;
        }

        .nav-menu.show {
            display: flex;
        }

        .nav-menu a {
            width: 100%;
        }
    }
    /* Header refinement */
    .site-header {
        height: 84px;
        background: rgba(250, 247, 242, 0.96);
        border-bottom: 1px solid #D8D5D2;
    }

    .header-inner {
        width: 90%;
        max-width: 1500px;
    }

    .brand-logo {
        font-size: 30px;
        letter-spacing: 6px;
    }

    .nav-menu {
        gap: 36px;
    }

    .nav-menu a {
        font-size: 15px;
    }

    @media (max-width: 768px) {
        .site-header {
            height: 76px;
        }

        .nav-menu {
            top: 76px;
        }

        .brand-logo {
            font-size: 25px;
        }
    }

    /* Metallic Silver Header */
    .site-header {
        background: linear-gradient(
            110deg,
            #E4E7EA 0%,
            #F8F9FA 25%,
            #C8CDD2 50%,
            #F4F5F6 75%,
            #D5D9DE 100%
        );
        border-bottom: 1px solid #AEB5BC;
        box-shadow: 0 3px 12px rgba(23, 38, 59, .08);
    }

    .brand-logo {
        color: #17263B;
    }

    .brand-logo span {
        color: #8995A2;
    }

    .nav-menu a {
        color: #17263B;
    }

    .nav-menu a:hover,
    .nav-menu a.active {
        border-bottom-color: #647589;
    }

    @media (max-width: 768px) {
        .nav-menu {
            background: linear-gradient(135deg, #E4E7EA, #F8F9FA, #C8CDD2);
            border-bottom: 1px solid #AEB5BC;
        }
    }

</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        menuToggle.addEventListener('click', function () {
            navMenu.classList.toggle('show');

            const isOpen = navMenu.classList.contains('show');
            menuToggle.setAttribute('aria-expanded', isOpen);
        });
    });
</script>
