@extends('layouts.public')

@section('title', $gelato->nama_gelato . ' | FROSTÉ')

@push('styles')
<style>
    /* DETAIL WRAPPER */
    .detail-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding: 60px 6%;
        background:
            radial-gradient(ellipse at 15% 20%, rgba(255,255,255,.9) 0%, transparent 45%),
            linear-gradient(120deg, #F4F5F5 0%, #E3E6E9 55%, #C9CED4 100%);
    }

    .detail-container {
        width: 100%;
        max-width: 1250px;
        margin: auto;
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        gap: 65px;
        align-items: center;
    }

    /* PRODUCT IMAGE */
    .detail-image {
        position: relative;
        padding: 16px;
        background: linear-gradient(135deg, #FFFFFF, #BFC6CE, #F8F9FA);
        border: 1px solid #B9C1C9;
        box-shadow: 0 18px 45px rgba(23, 38, 59, .12);
    }

    .detail-image::before {
        content: "";
        position: absolute;
        inset: 7px;
        border: 1px solid rgba(255,255,255,.8);
        pointer-events: none;
        z-index: 1;
    }

    .detail-image img {
        display: block;
        width: 100%;
        height: 510px;
        object-fit: cover;
    }

    /* PRODUCT INFO */
    .detail-info {
        padding: 20px 0;
    }

    .detail-eyebrow {
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .detail-info h1 {
        margin: 18px 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 400;
        line-height: 1.12;
    }

    .detail-description {
        margin-bottom: 28px;
        color: #687584;
        font-size: 14px;
        line-height: 1.9;
    }

    /* COMPOSITION */
    .composition {
        padding: 24px;
        margin-bottom: 27px;
        background: linear-gradient(135deg, #FFFFFF, #E9ECEF);
        border: 1px solid #D1D7DD;
        border-left: 3px solid #8292A3;
    }

    .composition h3 {
        margin-bottom: 11px;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 400;
    }

    .composition p {
        margin: 0;
        color: #687584;
        font-size: 14px;
        line-height: 1.8;
    }

    /* PRICE */
    .price-label {
        display: block;
        margin-bottom: 8px;
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .price {
        margin-bottom: 28px;
        color: #17263B;
        font-size: 30px;
        font-weight: 700;
    }

    /* BACK BUTTON */
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 18px;
        padding: 15px 26px;
        color: #FFFFFF;
        background: linear-gradient(135deg, #24364D, #17263B);
        border: 1px solid #8292A3;
        font-size: 13px;
        transition: .3s ease;
    }

    .back-button:hover {
        color: #17263B;
        background: linear-gradient(135deg, #FFFFFF, #C9CED4);
        border-color: #8292A3;
    }

    /* RESPONSIVE */
    @media (max-width: 800px) {
        .detail-wrapper {
            padding: 45px 5%;
        }

        .detail-container {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .detail-image img {
            height: 420px;
        }

        .detail-info {
            padding: 0;
        }
    }

    @media (max-width: 480px) {
        .detail-image {
            padding: 10px;
        }

        .detail-image img {
            height: 300px;
        }

        .detail-info h1 {
            font-size: 36px;
        }

        .price {
            font-size: 27px;
        }
    }
</style>
@endpush

@section('content')

<main class="detail-wrapper">

    <div class="detail-container">

        <div class="detail-image">
            <img
                src="{{ route('gelato.image', basename($gelato->gambar)) }}"
                alt="{{ $gelato->nama_gelato }}"
            >
        </div>

        <div class="detail-info">

            <span class="detail-eyebrow">
                FROSTÉ Signature Collection
            </span>

            <h1>{{ $gelato->nama_gelato }}</h1>

            <p class="detail-description">
                Nikmati salah satu pilihan gelato istimewa dari FROSTÉ.
                Dibuat untuk memberikan pengalaman rasa yang menyenangkan
                dalam setiap scoop.
            </p>

            <div class="composition">
                <h3>Komposisi</h3>
                <p>{{ $gelato->komposisi }}</p>
            </div>

            <span class="price-label">Our Price</span>

            <div class="price">
                Rp {{ number_format($gelato->harga, 0, ',', '.') }}
            </div>

            <a href="{{ route('gelato') }}" class="back-button">
                <span>←</span>
                Kembali ke Our Gelato
            </a>

        </div>

    </div>

</main>

@endsection
