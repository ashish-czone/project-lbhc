@php
$banners = \Czone\Theme\Banners\Models\ThemeBanner::where('status', 'published')->get();
//var_dump($banners->toArray());exit;
@endphp
<div class="banner clearfix">

    <!-- slideshow start -->
    <!-- ================ -->
    <div class="slideshow">

        <!-- slider revolution start -->
        <!-- ================ -->
        <div class="slider-revolution-5-container">
            <div id="slider-banner-fullwidth-big-height" class="slider-banner-fullwidth-big-height rev_slider" data-version="5.0">
                <ul class="slides">
                    <!-- slide 1 start -->
                    <!-- ================ -->
                    <li data-transition="random" data-slotamount="default" data-masterspeed="default" data-title="Wellcome">

                        <!-- main image -->
                        <img src="{{ asset( theme_url('images/medical-slider-slide-1.jpg'))}}" alt="slidebg1" data-bgposition="center top"  data-bgrepeat="no-repeat" data-bgfit="cover"  class="rev-slidebg">

                        <!-- Transparent Background -->
                        <div class="tp-caption light-translucent-bg"
                             data-x="center"
                             data-y="center"
                             data-start="0"
                             data-transform_idle="o:1;"
                             data-transform_in="o:0;s:600;e:Power2.easeInOut;"
                             data-transform_out="o:0;s:600;"
                             data-width="5000"
                             data-height="5000">
                        </div>

                        <!-- LAYER NR. 1 -->
                        <div class="tp-caption large_dark"
                             data-x="left"
                             data-y="220"
                             data-start="500"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;o:0;s:1150;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">Compassionate care
                        </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption medium_dark"
                             data-x="left"
                             data-y="290"
                             data-start="750"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;s:850;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:0px;s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">Lorem ipsum dolor sit amet, consectetur adipisicing elit. <br> Nesciunt, maiores, aliquid. Repellat eum numquam aliquid culpa offici, <br> tenetur fugiat dolorum sapiente eligendi...
                        </div>

                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption small_dark"
                             data-x="left"
                             data-y="410"
                             data-start="1000"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;o:0;s:600;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;"><a href="#" class="btn btn-dark btn-default btn-animated">Learn More <i class="fa fa-arrow-right"></i></a>
                        </div>

                    </li>
                    <!-- slide 1 end -->

                    <!-- slide 2 start -->
                    <!-- ================ -->
                    <li class="text-right" data-transition="random" data-slotamount="default" data-masterspeed="default" data-title="Top Doctors">

                        <!-- main image -->
                        <img src="{{ asset( theme_url('images/medical-slider-slide-2.jpg'))}}" alt="slidebg2" data-bgposition="center top"  data-bgrepeat="no-repeat" data-bgfit="cover" class="rev-slidebg">

                        <!-- Transparent Background -->
                        <div class="tp-caption dark-translucent-bg"
                             data-x="center"
                             data-y="center"
                             data-start="0"
                             data-transform_idle="o:1;"
                             data-transform_in="o:0;s:600;e:Power2.easeInOut;"
                             data-transform_out="o:0;s:600;"
                             data-width="5000"
                             data-height="5000">
                        </div>

                        <!-- LAYER NR. 1 -->
                        <div class="tp-caption large_white"
                             data-x="right"
                             data-y="200"
                             data-start="500"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;o:0;s:1150;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">Top doctors providing quality care
                        </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption large_white tp-resizeme"
                             data-x="right"
                             data-y="270"
                             data-start="750"
                             data-transform_idle="o:1;"
                             data-transform_in="o:0;s:2000;e:Power4.easeInOut;">
                            <div class="separator-3 light"></div>
                        </div>

                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption medium_white"
                             data-x="right"
                             data-y="290"
                             data-start="750"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;s:850;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:0px;s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">Lorem ipsum dolor sit amet, consectetur adipisicing elit. <br> Nesciunt, maiores, aliquid. Repellat eum numquam aliquid culpa offici, <br> tenetur fugiat dolorum sapiente eligendi...
                        </div>

                        <!-- LAYER NR. 4 -->
                        <div class="tp-caption small_white"
                             data-x="right"
                             data-y="410"
                             data-start="1000"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;o:0;s:600;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;"><a href="#" class="btn btn-dark btn-default btn-animated">Learn More <i class="fa fa-arrow-right"></i></a>
                        </div>

                    </li>
                    <!-- slide 2 end -->
                </ul>
                <div class="tp-bannertimer"></div>
            </div>
        </div>
        <!-- slider revolution end -->

    </div>
    <!-- slideshow end -->

</div>