@extends('Layout.LayoutUser.Master')
@section('content')
<main>
    <!-- hero slider area start -->
    <section class="slider-area">
        <div class="hero-slider-active slick-arrow-style slick-arrow-style_hero slick-dot-style">
            <!-- single slider item start -->
            <div class="hero-single-slide hero-overlay">
                <div class="hero-slider-item bg-img" data-bg="{{ asset('storage/uploads/product/banner2.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="hero-slider-content slide-1">
                                    <h2 class="slide-title">Family Jewelry <span>Collection</span></h2>
                                    <h4 class="slide-desc">Designer Jewelry Necklaces-Bracelets-Earings</h4>
                                    <a href="shop.html" class="btn btn-hero">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single slider item start -->
        </div>
    </section>
    <!-- hero slider area end -->

    <!-- twitter feed area start -->
    <!-- <div class="twitter-feed">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="twitter-feed-content text-center">
                        <p>Check out "Corano - Multipurpose eCommerce Bootstrap 5 template" on #Envato by @<a
                                href="#">Corano</a> #Themeforest <a
                                href="http://1.envato.market/9LbxW">http://1.envato.market/9LbxW</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- twitter feed area end -->

    <!-- service policy area start -->
    <div class="service-policy section-padding">
        <div class="container">
            <div class="row mtn-30">
                <div class="col-sm-6 col-lg-3">
                    <div class="policy-item">
                        <div class="policy-icon">
                            <i class="pe-7s-plane"></i>
                        </div>
                        <div class="policy-content">
                            <h6>Free Shipping</h6>
                            <p>Free shipping all order</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="policy-item">
                        <div class="policy-icon">
                            <i class="pe-7s-help2"></i>
                        </div>
                        <div class="policy-content">
                            <h6>Support 24/7</h6>
                            <p>Support 24 hours a day</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="policy-item">
                        <div class="policy-icon">
                            <i class="pe-7s-back"></i>
                        </div>
                        <div class="policy-content">
                            <h6>Money Return</h6>
                            <p>30 days for free return</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="policy-item">
                        <div class="policy-icon">
                            <i class="pe-7s-credit"></i>
                        </div>
                        <div class="policy-content">
                            <h6>100% Payment Secure</h6>
                            <p>We ensure secure payment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service policy area end -->

    <!-- product area start -->
    <section class="product-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- section title start -->
                    <div class="section-title text-center">
                        <h2 class="title">our products</h2>
                        <p class="sub-title">Add our products to weekly lineup</p>
                    </div>
                    <!-- section title start -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-container">
                        <!-- product tab menu start -->
                        <div class="product-tab-menu">
                            <ul class="nav justify-content-center">
                                <li><a href="#tab1" class="active" data-bs-toggle="tab">Android</a></li>
                                <li><a href="#tab2" data-bs-toggle="tab">Iphone</a></li>
                            </ul>
                        </div>
                        <!-- product tab menu end -->

                        <!-- product tab content start -->
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab1">
                                <div class="product-carousel-4 slick-row-10 slick-arrow-style">
                                    <!-- product item start -->
                                    @foreach ($userAndroid as $item1)
                                    <div class="product-item">
                                        <figure class="product-thumb">
                                            <a href="{{ route('detailProduct', $item1->id) }}">
                                                <!-- <img class="pri-img" src="{{\Illuminate\Support\Facades\Storage::url($item1->image)}}"
                                                    alt="product"> -->
                                                @foreach (json_decode($item1->image, true) as $img)
                                                <img class="pri-img" src="{{ Storage::url($img) }}" alt="product">
                                                <img class="sec-img" src="{{ Storage::url($img) }}" alt="product">
                                                @endforeach
                                            </a>
                                            <!-- <div class="product-badge">
                                                    <div class="product-label new">
                                                        <span>new</span>
                                                    </div>
                                                    <div class="product-label discount">
                                                        <span>10%</span>
                                                    </div>
                                                </div> -->
                                            <div class="button-group">
                                                <a href="wishlist.html" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" title="Add to wishlist"><i
                                                        class="pe-7s-like"></i></a>
                                                <a href="compare.html" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" title="Add to Compare"><i
                                                        class="pe-7s-refresh-2"></i></a>
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#quick_view"><span data-bs-toggle="tooltip"
                                                        data-bs-placement="left" title="Quick View"><i
                                                            class="pe-7s-search"></i></span></a>
                                            </div>
                                            <div class="cart-hover">
                                                <button class="btn btn-cart">add to cart</button>
                                            </div>
                                        </figure>
                                        <div class="product-caption text-center">
                                            <!-- <div class="product-identity">
                                                    <p class="manufacturer-name"><a href="product-details.html">Gold</a>
                                                    </p>
                                                </div> -->
                                            <ul class="color-categories">
                                                @foreach ($item1->productDetail->unique('color_id') as $variant)
                                                @if ($variant->color)
                                                <li>
                                                    <a href="#" title="{{ $variant->color->name }}"
                                                        style="background-color: {{ $variant->color->color_code }};"
                                                        class="color-dot">
                                                    </a>
                                                </li>
                                                @endif
                                                @endforeach
                                            </ul>
                                            <h6 class="product-name">
                                                <a href="{{ route('detailProduct', $item1->id) }}">{{ $item1->name }}</a>
                                            </h6>
                                            <div class="price-box">
                                                <span class="price-regular">{{ $item1->price }} VND</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    <!-- product item end -->
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab2">
                                <div class="product-carousel-4 slick-row-10 slick-arrow-style">
                                    <!-- product item start -->
                                    @foreach ($userIphone as $item1)
                                    <div class="product-item">
                                        <figure class="product-thumb">
                                            <a href="{{ route('detailProduct', $item1->id) }}">
                                                <!-- <img class="pri-img" src="{{\Illuminate\Support\Facades\Storage::url($item1->image)}}"
                                                    alt="product"> -->
                                                @foreach (json_decode($item1->image, true) as $img)
                                                <img class="pri-img" src="{{ Storage::url($img) }}" alt="product">
                                                <img class="sec-img" src="{{ Storage::url($img) }}" alt="product">
                                                @endforeach
                                            </a>
                                            <!-- <div class="product-badge">
                                                    <div class="product-label new">
                                                        <span>new</span>
                                                    </div>
                                                    <div class="product-label discount">
                                                        <span>10%</span>
                                                    </div>
                                                </div> -->
                                            <div class="button-group">
                                                <a href="wishlist.html" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" title="Add to wishlist"><i
                                                        class="pe-7s-like"></i></a>
                                                <a href="compare.html" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" title="Add to Compare"><i
                                                        class="pe-7s-refresh-2"></i></a>
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#quick_view"><span data-bs-toggle="tooltip"
                                                        data-bs-placement="left" title="Quick View"><i
                                                            class="pe-7s-search"></i></span></a>
                                            </div>
                                            <div class="cart-hover">
                                                <button class="btn btn-cart">add to cart</button>
                                            </div>
                                        </figure>
                                        <div class="product-caption text-center">
                                            <!-- <div class="product-identity">
                                                    <p class="manufacturer-name"><a href="product-details.html">Gold</a>
                                                    </p>
                                                </div> -->
                                            <ul class="color-categories">
                                                @foreach ($item1->productDetail->unique('color_id') as $variant)
                                                @if ($variant->color)
                                                <li>
                                                    <a href="#" title="{{ $variant->color->name }}"
                                                        style="background-color: {{ $variant->color->color_code }};"
                                                        class="color-dot">
                                                    </a>
                                                </li>
                                                @endif
                                                @endforeach
                                            </ul>
                                            <h6 class="product-name">
                                                <a href="{{ route('detailProduct', $item1->id) }}">{{ $item1->name }}</a>
                                            </h6>
                                            <div class="price-box">
                                                <span class="price-regular">{{ $item1->price }} VND</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    <!-- product item end -->
                                </div>
                            </div>
                        </div>
                        <!-- product tab content end -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product area end -->

    <!-- product banner statistics area start -->
    <section class="product-banner-statistics">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="product-banner-carousel slick-row-10">
                        <!-- banner single slide start -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="#">
                                    <img src="{{ asset('storage/uploads/product/poste_iphone.jpg') }}" alt="product banner" class="img-fluid w-100"
                                        style="height: 500px; object-fit: cover;">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3 text-white"><a href="#" class="text-white">IPHONE</a></h5>
                            </figure>
                        </div>
                        <!-- banner single slide start -->
                        <!-- banner single slide start -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="#">
                                    <img src="{{ asset('storage/uploads/product/poster_OPPO2.jpg') }}" alt="product banner" class="img-fluid w-100"
                                        style="height: 500px; object-fit: cover;">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3 text-white"><a href="#" class="text-white">OPPO</a></h5>
                                </div>
                            </figure>
                        </div>
                        <!-- banner single slide start -->
                        <!-- banner single slide start -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="#">
                                    <img src="{{ asset('storage/uploads/product/poste_redmi.webp') }}" alt="product banner" class="img-fluid w-100"
                                        style="height: 500px; object-fit: cover;">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3 text-white"><a href="#" class="text-white">REDMI</a></h5>
                                </div>
                            </figure>
                        </div>
                        <!-- banner single slide start -->
                        <!-- banner single slide start -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="#">
                                    <img src="{{ asset('storage/uploads/product/poste_Samsung.jpeg') }}" alt="product banner" class="img-fluid w-100"
                                        style="height: 500px; object-fit: cover;">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3 text-white"><a href="#" class="text-white">SAMSUNG</a></h5>
                                </div>
                            </figure>
                        </div>
                        <!-- banner single slide start -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product banner statistics area end -->

    <!-- featured product area start -->
    <section class="feature-product section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- section title start -->
                    <div class="section-title text-center">
                        <h2 class="title">products hot</h2>
                        <p class="sub-title">These are the hottest products right now</p>
                    </div>
                    <!-- section title start -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-carousel-4_2 slick-row-10 slick-arrow-style">
                        <!-- product item start -->
                        @foreach ($productHot as $item2)
                        <div class="product-item">
                            <figure class="product-thumb">
                                <a href="{{ route('detailProduct', $item2->id) }}">
                                    @foreach (json_decode($item2->image, true) as $img)
                                    <img class="pri-img" src="{{ Storage::url($img) }}" alt="product">
                                    <img class="sec-img" src="{{ Storage::url($img) }}" alt="product">
                                    @endforeach
                                </a>
                                <!-- <div class="product-badge">
                                    <div class="product-label new">
                                        <span>new</span>
                                    </div>
                                    <div class="product-label discount">
                                        <span>10%</span>
                                    </div>
                                </div> -->
                                <div class="button-group">
                                    <a href="wishlist.html" data-bs-toggle="tooltip" data-bs-placement="left"
                                        title="Add to wishlist"><i class="pe-7s-like"></i></a>
                                    <a href="compare.html" data-bs-toggle="tooltip" data-bs-placement="left"
                                        title="Add to Compare"><i class="pe-7s-refresh-2"></i></a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#quick_view"><span
                                            data-bs-toggle="tooltip" data-bs-placement="left" title="Quick View"><i
                                                class="pe-7s-search"></i></span></a>
                                </div>
                                <div class="cart-hover">
                                    <button class="btn btn-cart">add to cart</button>
                                </div>
                            </figure>
                            <div class="product-caption text-center">
                                <!-- <div class="product-identity">
                                    <p class="manufacturer-name"><a href="product-details.html">Gold</a></p>
                                </div> -->
                                <ul class="color-categories">
                                    @foreach ($item1->productDetail->unique('color_id') as $variant)
                                    @if ($variant->color)
                                    <li>
                                        <a href="#" title="{{ $variant->color->name }}"
                                            style="background-color: {{ $variant->color->color_code }};"
                                            class="color-dot">
                                        </a>
                                    </li>
                                    @endif
                                    @endforeach
                                </ul>
                                <h6 class="product-name">
                                    <a href="{{ route('detailProduct', $item2->id) }}">{{ $item2->name }}</a>
                                </h6>
                                <div class="price-box">
                                    <span class="price-regular">{{ $item2->price }} VND</span>
                                    <!-- <span class="price-old"><del>$70.00</del></span> -->
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <!-- product item end -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- featured product area end -->

    <!-- testimonial area start -->
    <section class="testimonial-area section-padding bg-img" data-bg="{{ asset('user/corano/assets/img/testimonial/testimonials-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- section title start -->
                    <div class="section-title text-center">
                        <h2 class="title">testimonials</h2>
                        <p class="sub-title">What they say</p>
                    </div>
                    <!-- section title start -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="testimonial-thumb-wrapper">
                        <div class="testimonial-thumb-carousel">
                            <div class="testimonial-thumb">
                                <img src="{{ asset('user/corano/assets/img/testimonial/testimonial-1.png') }}" alt="testimonial-thumb">
                            </div>
                            <div class="testimonial-thumb">
                                <img src="{{ asset('user/corano/assets/img/testimonial/testimonial-2.png') }}" alt="testimonial-thumb">
                            </div>
                            <div class="testimonial-thumb">
                                <img src="{{ asset('user/corano/assets/img/testimonial/testimonial-3.png') }}" alt="testimonial-thumb">
                            </div>
                            <div class="testimonial-thumb">
                                <img src="{{ asset('user/corano/assets/img/testimonial/testimonial-2.png') }}" alt="testimonial-thumb">
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-content-wrapper">
                        <div class="testimonial-content-carousel">
                            <div class="testimonial-content">
                                <p>Vivamus a lobortis ipsum, vel condimentum magna. Etiam id turpis tortor. Nunc
                                    scelerisque, nisi a blandit varius, nunc purus venenatis ligula, sed venenatis
                                    orci augue nec sapien. Cum sociis natoque</p>
                                <div class="ratings">
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                </div>
                                <h5 class="testimonial-author">lindsy niloms</h5>
                            </div>
                            <div class="testimonial-content">
                                <p>Vivamus a lobortis ipsum, vel condimentum magna. Etiam id turpis tortor. Nunc
                                    scelerisque, nisi a blandit varius, nunc purus venenatis ligula, sed venenatis
                                    orci augue nec sapien. Cum sociis natoque</p>
                                <div class="ratings">
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                </div>
                                <h5 class="testimonial-author">Daisy Millan</h5>
                            </div>
                            <div class="testimonial-content">
                                <p>Vivamus a lobortis ipsum, vel condimentum magna. Etiam id turpis tortor. Nunc
                                    scelerisque, nisi a blandit varius, nunc purus venenatis ligula, sed venenatis
                                    orci augue nec sapien. Cum sociis natoque</p>
                                <div class="ratings">
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                </div>
                                <h5 class="testimonial-author">Anamika lusy</h5>
                            </div>
                            <div class="testimonial-content">
                                <p>Vivamus a lobortis ipsum, vel condimentum magna. Etiam id turpis tortor. Nunc
                                    scelerisque, nisi a blandit varius, nunc purus venenatis ligula, sed venenatis
                                    orci augue nec sapien. Cum sociis natoque</p>
                                <div class="ratings">
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                    <span><i class="fa fa-star-o"></i></span>
                                </div>
                                <h5 class="testimonial-author">Maria Mora</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial area end -->

    <!-- group product start -->
    <section class="group-product-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="group-product-banner">
                        <figure class="banner-statistics">
                            <a href="#">
                                <img src="{{ asset('storage/uploads/product/smart-phone-poster.jpg') }}" alt="product banner" class="img-fluid w-100"
                                    style="height: 420px; object-fit: cover;">
                            </a>
                            <div class="banner-content banner-content_style3 text-center">
                                <h6 class="banner-text1">BEAUTIFUL</h6>
                                <h2 class="banner-text2">Smart Phone</h2>
                                <a href="shop.html" class="btn btn-text">Shop Now</a>
                            </div>
                        </figure>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="categories-group-wrapper">
                        <!-- section title start -->
                        <div class="section-title-append">
                            <h4>Android</h4>
                            <div class="slick-append"></div>
                        </div>
                        <!-- section title start -->

                        <!-- group list carousel start -->
                        <div class="group-list-item-wrapper">
                            <div class="group-list-carousel">
                                @foreach ($userAndroid->take(4) as $item2)
                                <!-- group list item start -->
                                <div class="group-slide-item">
                                    <div class="group-item">
                                        <div class="group-item-thumb">
                                            <a href="{{ route('detailProduct', $item2->id) }}">
                                                @foreach (json_decode($item2->image, true) as $img)
                                                <img src="{{ Storage::url($img) }}" alt="product">
                                                @endforeach
                                            </a>

                                        </div>
                                        <div class="group-item-desc">
                                            <h5 class="group-product-name"><a href="{{ route('detailProduct', $item2->id) }}">
                                                    {{ $item2->name }}</a></h5>
                                            <div class="price-box">
                                                <span class="price-regular">{{ $item2->price }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- group list item end -->
                                @endforeach
                            </div>
                        </div>
                        <!-- group list carousel start -->
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="categories-group-wrapper">
                        <!-- section title start -->
                        <div class="section-title-append">
                            <h4>Iphone</h4>
                            <div class="slick-append"></div>
                        </div>
                        <!-- section title start -->

                        <!-- group list carousel start -->
                        <div class="group-list-item-wrapper">
                            <div class="group-list-carousel">
                                @foreach ($userIphone->take(4) as $item2)
                                <!-- group list item start -->
                                <div class="group-slide-item">
                                    <div class="group-item">
                                        <div class="group-item-thumb">
                                            <a href="{{ route('detailProduct', $item2->id) }}">
                                                @foreach (json_decode($item2->image, true) as $img)
                                                <img src="{{ Storage::url($img) }}" alt="product">
                                                @endforeach
                                            </a>

                                        </div>
                                        <div class="group-item-desc">
                                            <h5 class="group-product-name"><a href="{{ route('detailProduct', $item2->id) }}">
                                                    {{ $item2->name }}</a></h5>
                                            <div class="price-box">
                                                <span class="price-regular">{{ $item2->price }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- group list item end -->
                                @endforeach
                            </div>
                        </div>
                        <!-- group list carousel start -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- group product end -->

    <!-- latest blog area start -->
    <section class="latest-blog-area section-padding pt-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- section title start -->
                    <div class="section-title text-center">
                        <h2 class="title">latest blogs</h2>
                        <p class="sub-title">There are latest blog posts</p>
                    </div>
                    <!-- section title start -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="blog-carousel-active slick-row-10 slick-arrow-style">
                        @foreach ($blogUser as $item3)
                        <!-- blog post item start -->
                        <div class="blog-post-item">
                            <figure class="blog-thumb">
                                <a href="{{ route('detailBlog', $item3->id) }}">
                                    @foreach (json_decode($item3->image, true) as $img)
                                    <img src="{{ Storage::url($img) }}" alt="product">
                                    @endforeach
                                </a>
                            </figure>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <p>{{ $item3->created_at }}</p>
                                </div>
                                <h5 class="blog-title">
                                    <a href="{{ route('detailBlog', $item3->id) }}">{{ $item3->name }}</a>
                                </h5>
                            </div>
                        </div>
                        <!-- blog post item end -->
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- latest blog area end -->
</main>
@endsection