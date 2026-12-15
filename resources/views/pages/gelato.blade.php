@extends('layouts.public')

@section('title', 'Our Gelato | FROSTÉ')

@push('styles')
<style>
    /* PAGE HEADING */
    .gelato-heading {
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
            rgba(227, 230, 233, .88) 0%,
            rgba(227, 230, 233, .68) 32%,
            rgba(227, 230, 233, .12) 60%,
            transparent 75%
        ),
        url('/images/heading_menu.jpeg') center center / cover no-repeat;

    border-bottom: 1px solid #B9C1C9;
    }

    .gelato-heading::before {
        display: none;
    }

    .gelato-heading small {
        color: #52647A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .gelato-heading h1 {
        margin: 10px 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: clamp(38px, 5vw, 54px);
        font-weight: 400;
        letter-spacing: -1.5px;
    }

    .gelato-heading h1 span {
        color: #647A91;
        font-style: italic;
    }

    .gelato-heading p {
        max-width: 450px;
        margin: 0;
        color: #394B60;
        font-size: 14px;
        line-height: 1.8;
    }

    /* PRODUCT COLLECTION */
    .gelato-container {
        max-width: 1500px;
        margin: auto;
        padding: 55px 6%;
            background: linear-gradient(180deg, #E3E6E9 0%, #F4F5F5 100%);
    }

    .catalog-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 17px;
        border-bottom: 1px solid #C9CED4;
    }

    .catalog-top h2 {
        margin: 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: 400;
    }

    .catalog-top span {
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    /* PRODUCT GRID */
    .products {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 30px 25px;
    }

    .product-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .product-card {
        height: 100%;
        overflow: hidden;
        background: linear-gradient(145deg, #FFFFFF, #EDF0F3);
        border: 1px solid #D1D7DD;
        transition: .35s ease;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(23, 38, 59, .12);
        border-color: #AAB5C0;
    }

    /* PRODUCT IMAGE */
    .product-image {
        position: relative;
        height: 285px;
        overflow: hidden;
        background: linear-gradient(135deg, #E3E6E9, #F4F5F5);
    }

    .product-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.06);
    }

    /* PRODUCT INFO */
    .product-info {
        padding: 23px;
    }

    .category {
        color: #77889A;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .product-info h3 {
        margin: 11px 0;
        color: #17263B;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 400;
    }

    .product-info p {
        min-height: 48px;
        margin-bottom: 0;
        color: #687584;
        font-size: 13px;
        line-height: 1.8;
    }

    .product-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #DDE1E5;
    }

    .price {
        color: #17263B;
        font-size: 15px;
        font-weight: 700;
    }

    .detail-arrow {
        color: #77889A;
        font-size: 22px;
        transition: .3s ease;
    }

    .product-card:hover .detail-arrow {
        color: #17263B;
        transform: translateX(5px);
    }

    /* EMPTY PRODUCT */
    .empty-products {
        grid-column: 1 / -1;
        padding: 60px 20px;
        text-align: center;
        color: #687584;
        background: linear-gradient(145deg, #FFFFFF, #EDF0F3);
        border: 1px solid #D1D7DD;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .products {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .gelato-heading {
            min-height: 280px;
            padding: 40px 7%;
            background-position: 58% center;
        }

        .gelato-heading p {
            max-width: 300px;
        }

        .gelato-container {
            padding: 40px 5%;
        }

        .products {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .product-image {
            height: 280px;
        }

        .catalog-top {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }
    }
</style>
@endpush

@section('content')

<section class="gelato-heading">
    <small>Discover Our Flavors</small>

    <h1>
        Our <span>Gelato.</span>
    </h1>

    <p>
        Temukan rasa favoritmu dari koleksi gelato FROSTÉ.
        <br>
        Crafted to make every little moment sweeter.
    </p>
</section>

<main class="gelato-container">

    <div class="catalog-top">
        <h2>Explore the Collection</h2>
        <span>{{ $gelatos->count() }} FLAVORS TO DISCOVER</span>
    </div>

    <div class="products">

        @forelse ($gelatos as $gelato)

            <a href="{{ route('gelato.detail', $gelato->id) }}"
               class="product-link">

                <article class="product-card">

                    <div class="product-image">
                        <img
                            src="{{ route('gelato.image', basename($gelato->gambar)) }}"
                            alt="{{ $gelato->nama_gelato }}"
                        >
                    </div>

                    <div class="product-info">

                        <span class="category">
                            {{ $gelato->kategori }}
                        </span>

                        <h3>{{ $gelato->nama_gelato }}</h3>

                        <p>{{ $gelato->komposisi }}</p>

                        <div class="product-bottom">

                            <span class="price">
                                Rp {{ number_format($gelato->harga, 0, ',', '.') }}
                            </span>

                            <span class="detail-arrow">→</span>

                        </div>

                    </div>

                </article>

            </a>

        @empty

            <div class="empty-products">
                Belum ada menu gelato yang tersedia.
            </div>

        @endforelse

    </div>

</main>

@endsection
