@extends('base')

@section('title')
    {{ $product->name }} | Sbusiness
@endsection

@section('content')
    <style>
        /* =========================
                                                                    MODERN PRODUCT PAGE UI
                                                                ========================== */

        .main_content {
            background: #f8fafc;
        }

        .product-image,
        .pr_detail,
        .shop_info_tab {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
        }

        .product-image {
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .product_img_box {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: #f4f4f4;
        }

        .product_img_box img {
            width: 100%;
            height: 520px;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .product_img_box:hover img {
            transform: scale(1.04);
        }

        .product_img_zoom {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111;
            font-size: 18px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            transition: 0.3s;
        }

        .product_img_zoom:hover {
            transform: scale(1.08);
            background: #fff;
        }

        #pr_item_gallery {
            margin-top: 20px;
        }

        #pr_item_gallery .item {
            padding: 5px;
        }

        #pr_item_gallery img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 16px;
            border: 2px solid transparent;
            transition: 0.3s;
            cursor: pointer;
        }

        #pr_item_gallery img:hover {
            border-color: #000;
            transform: translateY(-3px);
        }

        .pr_detail {
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .product_title a {
            font-size: 34px;
            font-weight: 800;
            color: #111827;
            text-decoration: none;
            line-height: 1.2;
        }

        .product_price {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 25px 0 18px;
        }

        .product_price .price {
            font-size: 34px;
            font-weight: 800;
            color: #111;
        }

        .product_price del {
            color: #9ca3af;
            font-size: 18px;
        }

        .on_sale span {
            background: linear-gradient(135deg, #111827, #000);
            color: #fff;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .rating_wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .rating {
            background: #e5e7eb;
            width: 120px;
            height: 8px;
            border-radius: 30px;
            overflow: hidden;
        }

        .product_rate {
            height: 100%;
            background: linear-gradient(90deg, #facc15, #f59e0b);
            border-radius: 30px;
        }

        .rating_num {
            font-weight: 600;
            color: #6b7280;
        }

        .pr_desc {
            margin-top: 18px;
        }

        .pr_desc p {
            color: #4b5563;
            line-height: 1.9;
            font-size: 15px;
        }

        .pr_switch_wrap {
            margin-top: 30px;
        }

        .switch_lable {
            display: block;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }

        .product_size_switch {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .product_size_switch span {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            border: 1px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
            background: #fff;
        }

        .product_size_switch span:hover {
            background: #111827;
            color: #fff;
            border-color: #111827;
            transform: translateY(-2px);
        }

        .cart_extra {
            margin-top: 30px;
        }

        .quantity {
            display: flex;
            align-items: center;
            background: #f3f4f6;
            width: fit-content;
            border-radius: 18px;
            padding: 6px;
            margin-bottom: 25px;
        }

        .quantity .minus,
        .quantity .plus {
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: #fff;
            font-size: 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .quantity .minus:hover,
        .quantity .plus:hover {
            background: #111827;
            color: #fff;
        }

        .quantity .qty {
            width: 60px;
            text-align: center;
            border: none;
            background: transparent;
            font-size: 18px;
            font-weight: 700;
        }

        .cart_btn {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn-addtocart {
            border-radius: 16px !important;
            padding: 15px 28px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            transition: 0.3s ease !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .btn-addtocart:hover {
            transform: translateY(-3px);
        }

        .add_compare,
        .add_wishlist {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111827;
            transition: 0.3s;
            font-size: 20px;
        }

        .add_compare:hover,
        .add_wishlist:hover {
            background: #111827;
            color: #fff;
            transform: translateY(-3px);
        }

        .product-meta {
            margin-top: 25px;
            padding: 0;
            list-style: none;
        }

        .product-meta li {
            padding: 12px 0;
            border-bottom: 1px dashed #e5e7eb;
            color: #4b5563;
        }

        .product-meta li a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }

        .product_share {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .product_share span {
            font-weight: 700;
            color: #111827;
        }

        .social_icons {
            display: flex;
            gap: 12px;
            padding: 0;
            list-style: none;
            margin-top: 15px;
        }

        .social_icons li a {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111827;
            transition: 0.3s;
            font-size: 18px;
        }

        .social_icons li a:hover {
            background: #111827;
            color: #fff;
            transform: translateY(-3px);
        }

        .tab-style3 {
            margin-top: 20px;
        }

        .nav-tabs {
            border: none;
            gap: 12px;
        }

        .nav-tabs .nav-link {
            border: none !important;
            border-radius: 16px;
            padding: 14px 24px;
            background: #f3f4f6;
            color: #111827;
            font-weight: 700;
            transition: 0.3s;
        }

        .nav-tabs .nav-link.active {
            background: #111827;
            color: #fff;
        }

        .shop_info_tab {
            margin-top: 25px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .shop_info_tab p,
        .shop_info_tab div {
            color: #4b5563;
            line-height: 1.9;
        }

        .large_divider {
            height: 30px;
        }

        @media (max-width: 768px) {

            .product_img_box img {
                height: 380px;
            }

            .pr_detail {
                padding: 24px;
                margin-top: 25px;
            }

            .product_title a {
                font-size: 28px;
            }

            .product_price .price {
                font-size: 28px;
            }

            .btn-addtocart {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    @include('sb/components/top_page', ['title' => $product->name])

    <div class="main_content">

        <div class="main_content">

            <div class="section">

                <div class="container">

                    <div class="row">

                        <!-- IMAGE PRODUIT -->
                        <div class="col-lg-6 col-md-6 mb-4 mb-md-0">

                            <div class="product-image">

                                {{-- Images produits et zoom --}}
                                <div class="product_img_box">

                                    <img id="product_img" alt="product_img1"
                                        src="{{ asset('storage/' . $product->imageUrls[0]) }}"
                                        data-zoom-image="{{ asset('storage/' . $product->imageUrls[0]) }}">

                                    <a title="Zoom" class="product_img_zoom">
                                        <span class="linearicons-zoom-in"></span>
                                    </a>

                                </div>

                                {{-- Affichage produits slides --}}
                                <div id="pr_item_gallery" data-slides-to-show="4" data-slides-to-scroll="1"
                                    data-infinite="false"
                                    class="product_gallery_item slick_slider slick-initialized slick-slider">

                                    <div aria-live="polite" class="slick-list draggable">

                                        <div class="slick-track" role="listbox"
                                            style="opacity: 1; width: 556px; left: 0px;">

                                            @foreach ($product->imageUrls as $imageUrl)
                                                <div class="item slick-slide slick-current slick-active"
                                                    data-slick-index="0" aria-hidden="false" tabindex="0" role="option"
                                                    aria-describedby="slick-slide20" style="width: 129px;">

                                                    <a href="#" class="product_gallery_item active"
                                                        data-image="{{ asset('storage/' . $imageUrl) }}"
                                                        data-zoom-image="{{ asset('storage/' . $imageUrl) }}"
                                                        tabindex="0">

                                                        <img alt="product_small_img1"
                                                            src="{{ asset('storage/' . $imageUrl) }}">

                                                    </a>

                                                </div>
                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- DETAILS PRODUIT -->
                        <div class="col-lg-6 col-md-6">

                            <div class="pr_detail">

                                <div class="product_description">

                                    <h4 class="product_title">
                                        <a href="#">{{ $product->name }}</a>
                                    </h4>

                                    <!-- PRIX -->
                                    <div class="product_price">

                                        <span class="price">
                                            {{ $format_price($product->soldePrice) }}
                                        </span>

                                        <del>
                                            {{ $format_price($product->regularPrice) }}
                                        </del>

                                        <div class="on_sale">
                                            <span>
                                                {{ $calculateReduction($product) }}% Off
                                            </span>
                                        </div>

                                    </div>

                                    <!-- RATING -->
                                    <div class="rating_wrap">

                                        <div class="rating">

                                            <div class="product_rate" style="width: 80%;"></div>

                                        </div>

                                        <span class="rating_num">(21 Reviews)</span>

                                    </div>

                                    <!-- DESCRIPTION -->
                                    <div class="pr_desc">

                                        <p>
                                            Description du produit :
                                            {{ $product->description }}
                                        </p>

                                    </div>

                                    <!-- SIZE -->
                                    <div class="pr_switch_wrap">

                                        <span class="switch_lable">Size</span>

                                        <div class="product_size_switch">

                                            <span>xs</span>
                                            <span>s</span>
                                            <span>m</span>
                                            <span>l</span>
                                            <span>xl</span>

                                        </div>

                                    </div>

                                </div>

                                <hr>

                                <!-- QUANTITE -->
                                <div class="cart_extra">

                                    <div class="cart-product-quantity">

                                        <div class="quantity">

                                            <input type="button" value="-" class="minus">

                                            <input type="text" name="quantity" value="1" title="Qty"
                                                size="4" class="qty">

                                            <input type="button" value="+" class="plus">

                                        </div>

                                    </div>

                                    <!-- BOUTONS -->
                                    <div class="cart_btn">

                                        <button type="button" class="btn btn-fill-out btn-addtocart">

                                            <i class="icon-basket-loaded"></i>
                                            Add to cart

                                        </button>

                                        <button type="button" class="btn btn-fill-out btn-addtocart">

                                            <i class="icon-basket-loaded"></i>
                                            Pay Now

                                        </button>

                                    </div>

                                    <!-- WISHLIST -->
                                    <div class="cart_btn">

                                        <a href="#" class="add_compare">
                                            <i class="icon-shuffle"></i>
                                        </a>

                                        <a href="#" class="add_wishlist">
                                            <i class="icon-heart"></i>
                                        </a>

                                    </div>

                                </div>

                                <hr>

                                <!-- META -->
                                <ul class="product-meta">

                                    <li>
                                        SKU:
                                        <a href="#">BE45VGRT</a>
                                    </li>
                                    @if ($product->categories->count())
                                        <li>
                                            Categories:
                                            @foreach ($product->categories as $category)
                                                <a href="#">{{ $category->name }}</a>
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </li>
                                    @endif
                                    @if ($product->tags->count())
                                        <li>
                                            Tags:
                                            @foreach ($product->tags as $tag)
                                                <a href="#">{{ $tag->name }}</a>
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </li>
                                    @endif


                                </ul>

                                <!-- SHARE -->
                                <div class="product_share">

                                    <span>Share:</span>

                                    <ul class="social_icons">

                                        <li>
                                            <a href="#">
                                                <i class="ion-social-facebook"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#">
                                                <i class="ion-social-twitter"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#">
                                                <i class="ion-social-googleplus"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#">
                                                <i class="ion-social-youtube-outline"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#">
                                                <i class="ion-social-instagram-outline"></i>
                                            </a>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- DIVIDER -->
                    <div class="row">

                        <div class="col-12">

                            <div class="large_divider clearfix"></div>

                        </div>

                    </div>

                    <!-- TABS -->
                    <div class="row">

                        <div class="col-12">

                            <div class="tab-style3">

                                <ul role="tablist" class="nav nav-tabs">

                                    <li class="nav-item">

                                        <a id="Description-tab" data-bs-toggle="tab" href="#Description" role="tab"
                                            aria-controls="Description" aria-selected="true" class="nav-link active">

                                            Description

                                        </a>

                                    </li>

                                    <li class="nav-item">

                                        <a id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info"
                                            role="tab" aria-controls="Additional-info" aria-selected="false"
                                            class="nav-link">

                                            Additional info

                                        </a>

                                    </li>

                                </ul>

                                <!-- TAB CONTENT -->
                                <div class="tab-content shop_info_tab">

                                    <div id="Description" role="tabpanel" aria-labelledby="Description-tab"
                                        class="tab-pane fade show active">

                                        Description du produit :
                                        {!! $product->additionalInfos !!}

                                    </div>

                                    <div id="Additional-info" role="tabpanel" aria-labelledby="Additional-info-tab"
                                        class="tab-pane fade">

                                        Description du produit :
                                        {!! $product->moreDescription !!}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
