@extends('layouts.public')

@section('title', 'Our Story | FROSTÉ')

@push('styles')
<style>
    /* ABOUT HERO */
    .about-hero {
        position: relative;
        overflow: hidden;
        min-height: 320px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        text-align: left;
        padding: 50px 8%;
        background:
            linear-gradient(
                90deg,
                rgba(227, 230, 233, .92) 0%,
                rgba(227, 230, 233, .78) 32%,
                rgba(227, 230, 233, .18) 65%,
                transparent 100%
            ),
            url('/images/heading_about.jpeg') center center / cover no-repeat;
        border-bottom: 1px solid #B9C1C9;
    }

    .about-hero small {
        color: #52647A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .about-hero h1 {
        margin: 10px 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(38px, 5vw, 54px);
        font-weight: 400;
        letter-spacing: -1.5px;
    }

    .about-hero h1 span {
        color: #647A91;
        font-style: italic;
    }

    .about-hero p {
        max-width: 450px;
        margin: 0;
        color: #394B60;
        font-size: 14px;
        line-height: 1.8;
    }

    /* ABOUT CONTENT */
    .about-content {
        max-width: 1150px;
        margin: auto;
        padding: 60px 6%;
        text-align: center;
        background: transparent;
    }

    .story-label {
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .about-content h2 {
        margin: 13px 0 20px;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 400;
    }

    .story-text {
        max-width: 820px;
        margin: auto;
    }

    .story-text p {
        margin-bottom: 16px;
        color: #687584;
        font-size: 14px;
        line-height: 1.9;
    }

    /* BRAND VALUES */
    .values {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 45px;
    }

    .value-card {
        position: relative;
        padding: 30px 25px;
        text-align: left;
        background: linear-gradient(145deg, #FFFFFF 0%, #E9ECEF 100%);
        border: 1px solid #D1D7DD;
        transition: .3s ease;
    }

    .value-card:hover {
        transform: translateY(-5px);
        border-color: #AAB5C0;
        box-shadow: 0 12px 28px rgba(23, 38, 59, .10);
    }

    .value-number {
        display: block;
        margin-bottom: 16px;
        color: #8292A3;
        font-family: Georgia, serif;
        font-size: 32px;
        font-style: italic;
    }

    .value-card h3 {
        margin-bottom: 12px;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 400;
    }

    .value-card p {
        margin: 0;
        color: #687584;
        font-size: 13px;
        line-height: 1.8;
    }

    /* CLOSING */
    .closing {
        position: relative;
        overflow: hidden;
        padding: 52px 20px;
        text-align: center;
        color: #F4F5F5;
        background:
            radial-gradient(ellipse at 50% 0%, #52647A 0%, transparent 75%),
            #17263B;
        border-top: 1px solid #AAB5C0;
    }

    .closing small {
        color: #C4CDD6;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 4px;
    }

    .closing h2 {
        margin: 14px 0 10px;
        font-family: Georgia, serif;
        font-size: clamp(26px, 4vw, 38px);
        font-weight: 400;
    }

    .closing p {
        margin: 0;
        color: #C5CDD6;
        font-size: 13px;
        line-height: 1.8;
    }

    /* RESPONSIVE */
    @media (max-width: 750px) {
        .about-hero {
            min-height: 280px;
            padding: 40px 7%;
            background-position: 58% center;
        }

        .about-hero p {
            max-width: 300px;
        }

        .about-content {
            padding: 45px 6%;
        }

        .values {
            grid-template-columns: 1fr;
            gap: 16px;
            margin-top: 32px;
        }

        .value-card {
            padding: 25px 23px;
        }

        .closing {
            padding: 42px 18px;
        }
    }
</style>
@endpush

@section('content')

<section class="about-hero">
    <small>Get to Know Us</small>

    <h1>Our <span>Story.</span></h1>

    <p>A Little Scoop of Happiness.</p>
</section>

<main class="about-content">

    <span class="story-label">The FROSTÉ Experience</span>

    <h2>Welcome to FROSTÉ</h2>

    <div class="story-text">
        <p>
            FROSTÉ adalah brand gelato yang hadir untuk membawa
            kebahagiaan melalui rasa dan pengalaman sederhana.
            Kami percaya bahwa satu scoop gelato dapat menjadi
            bagian kecil dari momen yang berkesan.
        </p>

        <p>
            Dengan berbagai pilihan rasa, mulai dari klasik,
            buah-buahan, cokelat, hingga kreasi spesial,
            FROSTÉ ingin menghadirkan pengalaman menikmati
            gelato yang menyenangkan untuk semua orang.
        </p>
    </div>

    <div class="values">

        <div class="value-card">
            <span class="value-number">01</span>
            <h3>Quality</h3>
            <p>
                Mengutamakan bahan pilihan untuk menghadirkan
                pengalaman rasa yang istimewa.
            </p>
        </div>

        <div class="value-card">
            <span class="value-number">02</span>
            <h3>Creativity</h3>
            <p>
                Menghadirkan beragam pilihan rasa dengan
                karakter yang berbeda.
            </p>
        </div>

        <div class="value-card">
            <span class="value-number">03</span>
            <h3>Happiness</h3>
            <p>
                Membagikan kebahagiaan melalui setiap
                scoop gelato FROSTÉ.
            </p>
        </div>

    </div>

</main>

<section class="closing">
    <small>FROSTÉ GELATO</small>

    <h2>A Little Scoop of Happiness.</h2>

    <p>Make every moment a little sweeter with FROSTÉ.</p>
</section>

@endsection