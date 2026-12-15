@extends('layouts.public')

@section('title', 'Contact Us | FROSTÉ')

@push('styles')
<style>
    /* CONTACT HERO */
    .contact-hero {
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
            url('/images/heading_contact.jpeg') center center / cover no-repeat;
        border-bottom: 1px solid #B9C1C9;
    }

    .contact-hero small {
        color: #52647A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .contact-hero h1 {
        margin: 10px 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(38px, 5vw, 54px);
        font-weight: 400;
        letter-spacing: -1.5px;
    }

    .contact-hero h1 span {
        color: #647A91;
        font-style: italic;
    }

    .contact-hero p {
        max-width: 450px;
        margin: 0;
        color: #394B60;
        font-size: 14px;
        line-height: 1.8;
    }

    /* CONTACT CONTENT */
    .contact-container {
        max-width: 1150px;
        margin: auto;
        padding: 60px 6%;
        text-align: center;
    }

    .contact-label {
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .contact-container h2 {
        margin: 13px 0 15px;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 400;
    }

    .contact-description {
        max-width: 650px;
        margin: 0 auto 38px;
        color: #687584;
        font-size: 14px;
        line-height: 1.9;
    }

    /* CONTACT CARDS */
    .contact-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .contact-card {
        padding: 32px 22px;
        background: linear-gradient(145deg, #FFFFFF 0%, #E9ECEF 100%);
        border: 1px solid #D1D7DD;
        box-shadow: 0 8px 22px rgba(23, 38, 59, .04);
        transition: .3s ease;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        border-color: #AAB5C0;
        box-shadow: 0 14px 28px rgba(23, 38, 59, .10);
    }

    .contact-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 19px;
        color: #24364D;
        font-family: Georgia, serif;
        font-size: 23px;
        border: 1px solid #AAB5C0;
        border-radius: 50%;
        background: linear-gradient(135deg, #FFFFFF, #C9CED4);
    }

    .contact-card h3 {
        margin-bottom: 10px;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: 400;
    }

    .contact-card p {
        margin: 0;
        color: #687584;
        font-size: 14px;
        line-height: 1.8;
        overflow-wrap: anywhere;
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
        .contact-hero {
            min-height: 280px;
            padding: 40px 7%;
            background-position: 58% center;
        }

        .contact-hero p {
            max-width: 300px;
        }

        .contact-container {
            padding: 45px 6%;
        }

        .contact-cards {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .contact-card {
            padding: 27px 20px;
        }

        .closing {
            padding: 42px 18px;
        }
    }
</style>
@endpush

@section('content')

<section class="contact-hero">
    <small>We'd Love to Hear From You</small>

    <h1>Get in <span>Touch.</span></h1>

    <p>Let's make your day a little sweeter.</p>
</section>

<main class="contact-container">

    <span class="contact-label">Stay Connected</span>

    <h2>Contact FROSTÉ</h2>

    <p class="contact-description">
        Punya pertanyaan atau ingin mengetahui lebih lanjut
        tentang pilihan gelato kami? Hubungi FROSTÉ melalui
        informasi kontak berikut.
    </p>

    <div class="contact-cards">

        <div class="contact-card">
            <div class="contact-icon">@</div>
            <h3>Email</h3>
            <p>hello@froste.com</p>
        </div>

        <div class="contact-card">
            <div class="contact-icon">✆</div>
            <h3>Phone</h3>
            <p>+62 812 0000 0000</p>
        </div>

        <div class="contact-card">
            <div class="contact-icon">⌖</div>
            <h3>Location</h3>
            <p>Indonesia</p>
        </div>

    </div>

</main>

<section class="closing">
    <small>FROSTÉ GELATO</small>

    <h2>A Little Scoop of Happiness.</h2>

    <p>Thank you for being part of FROSTÉ.</p>
</section>

@endsection