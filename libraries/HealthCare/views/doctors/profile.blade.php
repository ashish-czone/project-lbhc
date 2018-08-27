@extends('layouts.app')
@section('content')
    <section class="main-container">

        <div class="container">
            <div class="row">

                <!-- main start -->
                <!-- ================ -->
                <div class="main col-12">

                    <!-- page-title start -->
                    <!-- ================ -->
                    <h1 class="page-title">Shop Product</h1>
                    <div class="separator-2"></div>
                    <!-- page-title end -->

                    <div class="row">
                        <div class="col-lg-4">
                            <!-- pills start -->
                            <!-- ================ -->
                            <!-- Nav tabs -->
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#pill-1" data-toggle="tab" title="images"><i class="fa fa-camera pr-1"></i> Photo</a></li>
                                <li class="nav-item"><a class="nav-link" href="#pill-2" data-toggle="tab" title="video"><i class="fa fa-video-camera pr-1"></i> Video</a></li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content clear-style">
                                <div class="tab-pane active" id="pill-1">
                                    <div class="slick-carousel content-slider-with-large-controls slick-initialized slick-slider slick-dotted"><button type="button" class="slick-prev slick-arrow" style="">Prev</button>
                                        <div class="slick-list draggable"><div class="slick-track" style="opacity: 1; width: 1740px; transform: translate3d(-348px, 0px, 0px);"><div class="overlay-container overlay-visible slick-slide slick-cloned" data-slick-index="-1" aria-hidden="true" tabindex="-1" style="width: 348px;">
                                                    <img src="images/product-1-2.jpg" alt="">
                                                    <a href="images/product-1-2.jpg" class="slick-carousel--popup-img overlay-link" title="image title" tabindex="-1"><i class="fa fa-plus"></i></a>
                                                </div><div class="overlay-container overlay-visible slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false" tabindex="0" role="tabpanel" id="slick-slide00" aria-describedby="slick-slide-control00" style="width: 348px;">
                                                    <img src="images/product-1.jpg" alt="">
                                                    <a href="images/product-1.jpg" class="slick-carousel--popup-img overlay-link" title="image title" tabindex="0"><i class="fa fa-plus"></i></a>
                                                </div><div class="overlay-container overlay-visible slick-slide" data-slick-index="1" aria-hidden="true" tabindex="-1" role="tabpanel" id="slick-slide01" aria-describedby="slick-slide-control01" style="width: 348px;">
                                                    <img src="images/product-1-2.jpg" alt="">
                                                    <a href="images/product-1-2.jpg" class="slick-carousel--popup-img overlay-link" title="image title" tabindex="-1"><i class="fa fa-plus"></i></a>
                                                </div><div class="overlay-container overlay-visible slick-slide slick-cloned" data-slick-index="2" aria-hidden="true" tabindex="-1" style="width: 348px;">
                                                    <img src="images/product-1.jpg" alt="">
                                                    <a href="images/product-1.jpg" class="slick-carousel--popup-img overlay-link" title="image title" tabindex="-1"><i class="fa fa-plus"></i></a>
                                                </div><div class="overlay-container overlay-visible slick-slide slick-cloned" data-slick-index="3" aria-hidden="true" tabindex="-1" style="width: 348px;">
                                                    <img src="images/product-1-2.jpg" alt="">
                                                    <a href="images/product-1-2.jpg" class="slick-carousel--popup-img overlay-link" title="image title" tabindex="-1"><i class="fa fa-plus"></i></a>
                                                </div></div></div>

                                        <button type="button" class="slick-next slick-arrow" style="">Next</button><ul class="slick-dots" style="" role="tablist"><li class="slick-active" role="presentation"><button type="button" role="tab" id="slick-slide-control00" aria-controls="slick-slide00" aria-label="1 of 2" tabindex="0" aria-selected="true">1</button></li><li role="presentation"><button type="button" role="tab" id="slick-slide-control01" aria-controls="slick-slide01" aria-label="2 of 2" tabindex="-1">2</button></li></ul></div>
                                </div>
                                <div class="tab-pane" id="pill-2">
                                    <div class="overlay-container">
                                        <img src="images/page-about-2.jpg" alt="">
                                        <a class="overlay-link" href="#"><i class="fa fa-link"></i></a>
                                    </div>
                                </div>
                            </div>
                            <!-- pills end -->
                        </div>
                        <div class="col-lg-8 pv-30">
                            <h2 class="mt-4">Description</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quidem debitis enim facilis porro quia in voluptates praesentium, cupiditate, dolorum. Facilis minus, quidem! Id perspiciatis labore praesentium voluptatibus assumenda odio, magni.</p>
                            <h4>Lorem ipsum dolor sit amet consectetur adipisicing elit</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non sint beatae delectus obcaecati eveniet nulla voluptate odio est laborum veniam? Natus nemo provident, voluptate molestias sint, nam dolor blanditiis minus!</p>
                            <hr class="mb-10">
                            <div class="clearfix mb-20">
                    <span>
                      <i class="fa fa-star text-default"></i>
                      <i class="fa fa-star text-default"></i>
                      <i class="fa fa-star text-default"></i>
                      <i class="fa fa-star text-default"></i>
                      <i class="fa fa-star"></i>
                    </span>
                                <a href="#" class="wishlist"><i class="fa fa-heart-o pl-10 pr-1"></i>Wishlist</a>
                                <ul class="pl-20 pull-right social-links circle small clearfix margin-clear animated-effect-1">
                                    <li class="twitter"><a href="#"><i class="fa fa-twitter"></i></a></li>
                                    <li class="googleplus"><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                    <li class="facebook"><a href="#"><i class="fa fa-facebook"></i></a></li>
                                </ul>
                            </div>
                            <form class="clearfix row grid-space-10">
                                <div class="form-group col-lg-4">
                                    <label>Quantity</label>
                                    <input type="text" class="form-control" value="1">
                                </div>
                                <div class="form-group col-lg-4">
                                    <label>Color</label>
                                    <select class="form-control">
                                        <option>Red</option>
                                        <option>White</option>
                                        <option>Black</option>
                                        <option>Blue</option>
                                        <option>Orange</option>
                                    </select>
                                </div>
                                <div class="form-group col-lg-4">
                                    <label>Size</label>
                                    <select class="form-control">
                                        <option>5.3"</option>
                                        <option>5.7"</option>
                                    </select>
                                </div>
                            </form>
                            <div class="light-gray-bg p-20 bordered clearfix">
                                <span class="product price"><i class="fa fa-tag pr-10"></i>$99.00</span>
                                <div class="product elements-list pull-right clearfix">
                                    <input type="submit" value="Add to Cart" class="margin-clear btn btn-default">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- main end -->

            </div>
        </div>
    </section>
@endsection