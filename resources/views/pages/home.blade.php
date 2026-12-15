@extends('layouts.public')

@section('title', 'FROSTÉ | A Little Scoop of Happiness')

@push('styles')
<style>
    .home-hero {
        min-height: calc(100vh - 84px);
        position: relative;
        display: flex;
        align-items: center;
        padding: 55px 5.5%;
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(ellipse at 15% 20%, #FFFFFF 0%, transparent 40%),
            linear-gradient(120deg, #F4F5F5 0%, #E3E6E9 55%, #C9CED4 100%);
    }

    /* Silver metallic background details */
    .home-hero::before {
        content: "";
        position: absolute;
        width: 780px;
        height: 780px;
        right: -125px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        background:
            radial-gradient(circle at 35% 30%, #52647A 0%, #24364D 48%, #111F32 100%);
        box-shadow:
            inset 18px 12px 35px rgba(255,255,255,.16),
            0 20px 65px rgba(22,35,52,.22);
        z-index: -1;
    }

    .home-hero::after {
        content: "";
        position: absolute;
        width: 900px;
        height: 900px;
        right: -190px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,.7);
        box-shadow:
            0 0 0 5px rgba(160,168,177,.25),
            0 0 0 9px rgba(255,255,255,.4),
            0 0 35px rgba(255,255,255,.35);
        z-index: -1;
    }

    .hero-content {
        width: 53%;
        position: relative;
        z-index: 3;
    }

    .eyebrow {
        display: flex;
        align-items: center;
        gap: 17px;
        letter-spacing: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #26374B;
        margin-bottom: 30px;
    }

    .eyebrow-line {
        height: 1px;
        width: 145px;
        background: linear-gradient(90deg, #7B858F, #FFFFFF, #A6ADB4);
    }

    .eyebrow-star {
        color: #8D969F;
        font-size: 18px;
    }

    .hero-content h1 {
        font-size: clamp(54px, 5.7vw, 84px);
        line-height: 1.04;
        font-weight: 400;
        letter-spacing: -4px;
        color: #17263B;
        margin-bottom: 27px;
    }

    .hero-content h1 em {
        color: #77899C;
        font-family: Georgia, serif;
        font-weight: normal;
    }

    .hero-subtitle {
        font-size: 21px;
        color: #687584;
        margin-bottom: 40px;
        letter-spacing: .2px;
    }

    .explore-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
        padding: 17px 32px;
        min-width: 260px;
        border-radius: 50px;
        border: 1px solid #AEB5BC;
        background: linear-gradient(135deg, #FFFFFF, #DDE1E5, #FFFFFF);
        color: #17263B;
        font-size: 16px;
        box-shadow:
            inset 0 1px 3px #FFFFFF,
            0 5px 16px rgba(35,45,57,.16);
        transition: .3s ease;
    }

    .explore-button:hover {
        transform: translateY(-3px);
        background: linear-gradient(135deg, #FFFFFF, #C9D0D7, #FFFFFF);
        color: #17263B;
        box-shadow: 0 9px 22px rgba(35,45,57,.22);
    }

    .explore-button span {
        font-size: 22px;
    }

    /* Original gelato PNG - unchanged */
    .hero-image {
        width: 49%;
        height: 88%;
        max-height: 690px;
        position: absolute;
        right: 3%;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-image img {
        width: auto;
        height: 100%;
        max-width: 100%;
        object-fit: contain;
        object-position: center;
        display: block;
    }

    /* Subtle metallic decorative details */
    .hero-sparkle {
        position: absolute;
        color: #AEB7C0;
        text-shadow: 0 0 12px rgba(255,255,255,.9);
        font-size: 32px;
        z-index: 3;
    }

    .sparkle-one {
        left: 45%;
        top: 18%;
    }

    .sparkle-two {
        right: 8%;
        bottom: 15%;
        color: #E1E5E9;
        font-size: 25px;
    }

    .hero-caption {
        position: absolute;
        right: 5.5%;
        bottom: 35px;
        color: rgba(255,255,255,.75);
        font-size: 10px;
        letter-spacing: 4px;
        z-index: 3;
    }

    @media (max-width: 900px) {
        .home-hero {
            min-height: 850px;
            align-items: flex-start;
            padding: 65px 7%;
        }

        .home-hero::before {
            width: 650px;
            height: 650px;
            right: -230px;
            top: auto;
            bottom: -180px;
            transform: none;
        }

        .home-hero::after {
            width: 720px;
            height: 720px;
            right: -270px;
            top: auto;
            bottom: -215px;
            transform: none;
        }

        .hero-content {
            width: 100%;
        }

        .hero-content h1 {
            font-size: clamp(48px, 9vw, 70px);
        }

        .hero-image {
            width: 75%;
            height: 52%;
            right: 0;
            top: auto;
            bottom: 0;
            transform: none;
        }

        .hero-subtitle {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero-caption,
        .sparkle-one {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .home-hero {
            min-height: 790px;
            padding: 50px 6%;
        }

        .eyebrow {
            font-size: 10px;
            letter-spacing: 4px;
            gap: 10px;
        }

        .eyebrow-line {
            width: 65px;
        }

        .hero-content h1 {
            font-size: 48px;
            letter-spacing: -3px;
        }

        .hero-subtitle {
            font-size: 16px;
        }

        .explore-button {
            min-width: 220px;
            padding: 15px 23px;
            font-size: 14px;
        }

        .hero-image {
            width: 100%;
            height: 45%;
            right: -2%;
        }
    }
</style>
@endpush

@section('content')

<section class="home-hero">

    <div class="hero-content">

        <div class="eyebrow">
            <span>PREMIUM GELATO</span>
            <div class="eyebrow-line"></div>
            <span class="eyebrow-star">✦</span>
        </div>

        <h1>
            A Little Scoop<br>
            of <em>Happiness.</em>
        </h1>

        <p class="hero-subtitle">
            Creamy. Dreamy. Always Fresh.
        </p>

        <a href="{{ route('gelato') }}" class="explore-button">
            Explore Our Gelato
            <span>→</span>
        </a>

    </div>

    <div class="hero-image">
        <img
            src="{{ asset('images/FROSTE_Gelato.png') }}"
            alt="FROSTÉ Premium Gelato"
        >
    </div>

    <div class="hero-sparkle sparkle-one">✦</div>
    <div class="hero-sparkle sparkle-two">✦</div>

    <div class="hero-caption">A LITTLE SCOOP OF HAPPINESS</div>

</section>

@endsection
