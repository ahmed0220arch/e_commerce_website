 @extends('frontend.master')
 @section('main')
 <!-- banner part start-->
    <section class="banner_part">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="banner_slider owl-carousel">
                        @foreach ($products->slice(0, 3) as $product)
                        <div class="single_banner_slider">
                            <div class="row">
                                <div class="col-lg-5 col-md-8">
                                    <div class="banner_text">
                                        <div class="banner_text_iner">
                                            <h1>{{ $product->title }}</h1>
                                            <p>{{ $product->description }}</p>
                                            <a href="#" class="btn_2">buy now</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="banner_img d-none d-lg-block">
                                    <img src="/photo_products/{{ $product->image }}" alt="">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="slider-counter"></div>
                    
                </div>
            </div>
        </div>
    </section>
    <!-- banner part start-->

    <!-- feature_part start-->
    <section class="feature_part padding_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section_tittle text-center">
                        <h2>Featured Category</h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-between">
                @foreach ($products->shuffle()->take(1) as $product)
                <div class="col-lg-7 col-sm-6">
                    <div class="single_feature_post_text">
                        <p>{{$product->title}}</p>
                        <h3>{{ $product['category_product']['category_name'] }}</h3>
                        <a href="#" class="feature_btn">EXPLORE NOW <i class="fas fa-play"></i></a>
                        <img src="/photo_products/{{ $product->image }}" alt="">
                    </div>
                </div>
                @endforeach
                @foreach ($products->shuffle()->take(2) as $product)
                <div class="col-lg-5 col-sm-6">
                    <div class="single_feature_post_text">
                        <p>{{$product->title}}</p>
                        <h3>{{ $product['category_product']['category_name'] }}</h3>
                        <a href="#" class="feature_btn">EXPLORE NOW <i class="fas fa-play"></i></a>
                        <img src="/photo_products/{{ $product->image }}" alt="">
                    </div>
                </div>
                @endforeach
                
                @foreach ($products->shuffle()->take(1) as $product)
                <div class="col-lg-7 col-sm-6">
                    <div class="single_feature_post_text">
                        <p>{{$product->title}}</p>
                        <h3>{{ $product['category_product']['category_name'] }}</h3>
                        <a href="#" class="feature_btn">EXPLORE NOW <i class="fas fa-play"></i></a>
                        <img src="/photo_products/{{ $product->image }}" alt="">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- upcoming_event part start-->

    <!-- product_list start-->
    <section class="product_list section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="section_tittle text-center">
                        <h2>awesome <span>shop</span></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="product_list_slider owl-carousel">
                        <div class="single_product_list_slider">
                            <div class="row align-items-center justify-content-between">
                                @foreach ($products->slice(0, 8) as $product )
                                <div class="col-lg-3 col-sm-6">
                                    <div class="single_product_item">
                                        <img height="287.45px" width="270px"  src="/photo_products/{{ $product->image }}" alt="">
                                        <div class="single_product_text">
                                            <h4>{{ $product->title }}</h4>
                                            <h3>{{ $product->price }} $</h3>
                                            <a href="#" class="add_cart">+ add to cart<i class="ti-heart"></i></a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product_list part start-->

    <!-- awesome_shop start-->
    <section class="our_offer section_padding">
        <div class="container">
            @foreach ($products->shuffle()->take(1) as $product )
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6 col-md-6">
                    <div class="offer_img">
                        <img src="/photo_products/{{ $product->image }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="offer_text">
                        <h2>{{ $product->title }} is {{ round(($product->discount_price/$product->price)*100) }}% Right Now</h2>
                    </div>
                </div>
            </div>
            <div class="date_countdown">
                 <div id="timer">
                    <div id="hours" class="date"></div>
                        <div id="minutes" class="date"></div>
                            <div id="seconds" class="date"></div>
                        </div>
                    </div>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="enter email address" aria-label="Recipient's username" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <a href="#" class="input-group-text btn_2" id="basic-addon2">book now</a>
                        </div>
                    </div>
            @endforeach

        </div>
    </section>
    <!-- awesome_shop part start-->

    <!-- product_list part start-->
    <section class="product_list best_seller section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="section_tittle text-center">
                        <h2>Best Sellers <span>shop</span></h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-12">
                    <div class="best_product_slider owl-carousel">
                        @foreach ($products as $product )
                        <div class="single_product_item">
                            <img height="287.45px" width="270px"  src="/photo_products/{{ $product->image }}" alt="">
                            <div class="single_product_text">
                                <h4>{{ $product->title }}</h4>
                                <h3>{{ $product->price }} $</h3>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product_list part end-->

    <!-- subscribe_area part start-->
    <section class="subscribe_area section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="subscribe_area_text text-center">
                        <h5>Join Our Newsletter</h5>
                        <h2>Subscribe to get Updated
                            with new offers</h2>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="enter email address"
                                aria-label="Recipient's username" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <a href="#" class="input-group-text btn_2" id="basic-addon2">subscribe now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--::subscribe_area part end::-->




    @endsection