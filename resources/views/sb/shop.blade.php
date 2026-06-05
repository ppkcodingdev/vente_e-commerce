@extends('base')

@section('title')
    | Sbusiness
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

    @include('sb/components/top_page', ['title' => 'Shop'])


    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row align-items-center mb-4 pb-1">
                        <div class="col-12">
                            <div class="product_header">
                                <div class="product_header_left">
                                    <div class="custom_select">

                                        <select name="sort" id="sortByPrice" class="form-control form-control-sm">
                                            <option value="">Sort by price</option>

                                            <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>
                                                Low to High
                                            </option>

                                            <option value="price-desc"
                                                {{ request('sort') == 'price-desc' ? 'selected' : '' }}>
                                                High to Low
                                            </option>
                                        </select>

                                    </div>
                                </div>
                                <div class="product_header_right">
                                    <div class="products_view">
                                        <a href="javascript:Void(0);" class="shorting_icon grid"><i
                                                class="ti-view-grid"></i></a>
                                        <a href="javascript:Void(0);" class="shorting_icon list active"><i
                                                class="ti-layout-list-thumb"></i></a>
                                    </div>
                                    <div class="custom_select">
                                        <select id="showing" class="form-control form-control-sm" name="showing">
                                            <option value=""{{ request('showing') == '' ? 'selected' : '' }}>
                                                Showing</option>
                                            <option value="4"{{ request('showing') == '4' ? 'selected' : '' }}>4
                                            </option>
                                            <option value="8"{{ request('showing') == '8' ? 'selected' : '' }}>8
                                            </option>
                                            <option value="12"{{ request('showing') == '12' ? 'selected' : '' }}>12
                                            </option>
                                            <option value="18"{{ request('showing') == '18' ? 'selected' : '' }}>18
                                            </option>
                                            <option value="50"{{ request('showing') == '50' ? 'selected' : '' }}>50
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row shop_container list">
                        @include('sb.components.shop_product')
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-center">
                                {{ $products->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 order-lg-first mt-4 pt-2 mt-lg-0 pt-lg-0">
                    <div class="sidebar">
                        <div class="widget">
                            <h5 class="widget_title">Categories</h5>
                            <ul class="widget_categories">
                                <li><a href="#"><span class="categories_name">Women</span><span
                                            class="categories_num">(9)</span></a></li>
                                <li><a href="#"><span class="categories_name">Top</span><span
                                            class="categories_num">(6)</span></a></li>
                                <li><a href="#"><span class="categories_name">T-Shirts</span><span
                                            class="categories_num">(4)</span></a></li>
                                <li><a href="#"><span class="categories_name">Men</span><span
                                            class="categories_num">(7)</span></a></li>
                                <li><a href="#"><span class="categories_name">Shoes</span><span
                                            class="categories_num">(12)</span></a></li>
                            </ul>
                        </div>
                        <div class="widget">
                            <h5 class="widget_title">Filter</h5>
                            <div class="filter_price">
                                <div id="price_filter" data-min="0" data-max="500" data-min-value="50"
                                    data-max-value="300" data-price-sign="$"></div>
                                <div class="price_range">
                                    <span>Price: <span id="flt_price"></span></span>
                                    <input type="hidden" id="price_first">
                                    <input type="hidden" id="price_second">
                                </div>
                            </div>
                        </div>
                        <div class="widget">
                            <h5 class="widget_title">Brand</h5>
                            <ul class="list_brand">
                                <li>
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="Arrivals"
                                            value="">
                                        <label class="form-check-label" for="Arrivals"><span>New Arrivals</span></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="Lighting"
                                            value="">
                                        <label class="form-check-label" for="Lighting"><span>Lighting</span></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="Tables"
                                            value="">
                                        <label class="form-check-label" for="Tables"><span>Tables</span></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="Chairs"
                                            value="">
                                        <label class="form-check-label" for="Chairs"><span>Chairs</span></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="Accessories"
                                            value="">
                                        <label class="form-check-label" for="Accessories"><span>Accessories</span></label>
                                    </div>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        console.log('script chargé');

        const sortByPrice = document.querySelector('#sortByPrice');
        const showing = document.querySelector('#showing');
        const datas = [showing, sortByPrice]
        datas.forEach(data => {
            data.onchange = (event) => {
                const {
                    name,
                    value
                } = event.target;
                const urlParams = new URLSearchParams(window.location.search);
                urlParams.set(name, value);
                const newLink =
                    window.location.origin +
                    window.location.pathname +
                    '?' +
                    urlParams.toString();
                console.log(newLink);

                window.location.href = newLink;
            }
        })
    </script>
@endsection
