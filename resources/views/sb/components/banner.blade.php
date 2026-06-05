    {{-- <div  class="banner_section slide_medium shop_banner_slider staggered-animation-wrap">
        <div  id="carouselExampleControls" data-bs-ride="carousel"
            class="carousel slide carousel-fade light_arrow">
            <div  class="carousel-inner">

                @foreach ($banners as $banner)

                    <div class="carousel-item {{ $loop->first ? 'active' : '' }} background_bg"
                        data-img-src="{{ asset('storage/' . $banner->imageUrl) }}"
                        style="background-image: url('{{ asset('storage/' . $banner->imageUrl) }}');">

                        <div class="banner_slide_content">

                            <div class="container">

                                <div class="row">

                                    <div class="col-lg-7 col-9">

                                        <div class="banner_content overflow-hidden">
                                            <h2 data-animation="slideInLeft"
                                                data-animation-delay="1s"
                                                class="staggered-animation animated slideInLeft"
                                                style="animation-delay: 1s; opacity: 1;">

                                                {{ $banner->title }}

                                            </h2>

                                            <h5 data-animation="slideInLeft"
                                                data-animation-delay="0.5s"
                                                class="mb-3 staggered-animation font-weight-light animated slideInLeft"
                                                style="animation-delay: 0.5s; opacity: 1;">

                                                {{ $banner->description }}

                                            </h5>
                                            <a data-animation="slideInLeft"
                                            data-animation-delay="1.5s"
                                            class="btn btn-fill-out rounded-0 staggered-animation text-uppercase animated slideInLeft"
                                            href="{{ $banner->buttonLink }}"
                                            style="animation-delay: 1.5s; opacity: 1;">

                                                {{ $banner->buttonText }}

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>
            <a  href="#carouselExampleControls" role="button" data-bs-slide="prev"
                class="carousel-control-prev"><i  class="ion-chevron-left"></i></a><a
                 href="#carouselExampleControls" role="button" data-bs-slide="next"
                class="carousel-control-next"><i  class="ion-chevron-right"></i></a>
        </div>
    </div> --}}

    <style>

        /* =========================
        GLASS EFFECT BANNER
        ========================= */

        .banner_content{
            position: relative;

            padding: 45px;

           border-radius: 30px 80px 30px 80px;

            overflow: hidden;

            background: rgba(250, 249, 249, 0);

            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);

            border: 1px solid rgba(255,255,255,0.18);

            box-shadow:
                0 8px 32px rgba(0,0,0,0.20),
                inset 0 1px 1px rgba(255,255,255,0.25);

            transition: 0.4s ease;
        }

        /* REFLET GLACE */
        .banner_content::before{
            content: '';

            position: absolute;

            top: 0;
            left: -120%;

            width: 70%;
            height: 100%;

            background: rgba(255,255,255,0.18);

            transform: skewX(-25deg);

            transition: 1s;
        }

        /* ANIMATION AU SURVOL */
        .banner_content:hover::before{
            left: 150%;
        }

        /* LEGER ZOOM */
        .banner_content:hover{
            transform: translateY(-5px);
        }

        /* GRAND TITRE */
        .banner_content h2{
            font-size: 85px;

            font-weight: 700;

            color: #2c2b2b;

            line-height: 1.1;

            margin-bottom: 20px;

            text-shadow:
                0 2px 10px rgba(0,0,0,0.25);

            letter-spacing: 2px;
        }

        /* DESCRIPTION */
        .banner_content h5{
            color: rgba(149, 148, 148, 0.92);

            font-size: 24px;

            line-height: 1.8;

            margin-bottom: 30px;

            text-shadow:
                0 2px 10px rgba(0,0,0,0.20);
        }

        /* BOUTON */
        .banner_content .btn{
            padding: 14px 35px;

            border-radius: 12px;

            background: rgba(255,255,255,0.15);

            border: 1px solid rgba(255,255,255,0.25);

            backdrop-filter: blur(10px);

            color: #fff;

            transition: 0.3s ease;
        }

        .banner_content .btn:hover{
            background: rgba(255,255,255,0.25);

            transform: scale(1.05);
        }

        /* RESPONSIVE */
        @media(max-width:768px){

            .banner_content{
                padding: 25px;
            }

            .banner_content h2{
                font-size: 50px;
            }

            .banner_content h5{
                font-size: 18px;
            }
        }

</style>



 <div class="banner_section slide_medium shop_banner_slider staggered-animation-wrap">

    <div id="carouselExampleControls"
         data-bs-ride="carousel"
         class="carousel slide carousel-fade light_arrow">

        <div class="carousel-inner">

            @foreach ($banners as $banner)

            <div class="carousel-item {{ $loop->first ? 'active' : '' }} background_bg"
                 data-img-src="{{ asset('storage/' . $banner->imageUrl) }}"
                 style="background-image: url('{{ asset('storage/' . $banner->imageUrl) }}');">

                <div class="banner_slide_content">

                    <div class="container">

                        <div class="row">

                            <div class="col-lg-7 col-10">

                                <div class="banner_content overflow-hidden">

                                    <!-- GRAND TITRE -->

                                    <h2 data-animation="slideInLeft"
                                        data-animation-delay="0.5s"
                                        class="staggered-animation animated slideInLeft"
                                        style="animation-delay: 0.5s; opacity: 1;">

                                        {{ $banner->title }}

                                    </h2>

                                    <!-- DESCRIPTION -->

                                    <h5 data-animation="slideInLeft"
                                        data-animation-delay="1s"
                                        class="mb-3 staggered-animation font-weight-light animated slideInLeft"
                                        style="animation-delay: 1s; opacity: 1;">

                                        {{ $banner->description }}

                                    </h5>

                                    <!-- BOUTON -->

                                    <a data-animation="slideInLeft"
                                       data-animation-delay="1.5s"
                                       class="btn btn-fill-out rounded-0 staggered-animation text-uppercase animated slideInLeft"
                                       href="{{ $banner->buttonLink }}"
                                       style="animation-delay: 1.5s; opacity: 1;">

                                        {{ $banner->buttonText }}

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <!-- FLECHE GAUCHE -->

        <a href="#carouselExampleControls"
           role="button"
           data-bs-slide="prev"
           class="carousel-control-prev">

            <i class="ion-chevron-left"></i>

        </a>

        <!-- FLECHE DROITE -->

        <a href="#carouselExampleControls"
           role="button"
           data-bs-slide="next"
           class="carousel-control-next">

            <i class="ion-chevron-right"></i>

        </a>

    </div>

</div>
