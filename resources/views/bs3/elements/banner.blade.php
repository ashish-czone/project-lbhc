@php
$banners = \Czone\Theme\Banners\Models\ThemeBanner::with('image')->where('status', \Czone\Theme\Banners\Models\ThemeBanner::PUBLISH_STATUS_PUBLISHED)->get();
//var_dump($banners->toArray(), @$banners[0]->image->file_thumbnails);exit;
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

                    @foreach($banners as $banner)
                    <li data-transition="random" data-slotamount="default" data-masterspeed="default" data-title="">

                        <!-- main image -->
                        <img src="{!! $banner->image->file !!}" alt="slidebg1" data-bgposition="center top"  data-bgrepeat="no-repeat" data-bgfit="cover"  class="rev-slidebg">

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
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">{!! $banner->top_text !!}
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
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">{!! $banner->center_text !!}
                        </div>

                        <!-- LAYER NR. 3 -->
                        @if($banner->link_text)
                        <div class="tp-caption small_dark"
                             data-x="left"
                             data-y="410"
                             data-start="1000"
                             data-transform_idle="o:1;"
                             data-transform_in="y:[100%];sX:1;sY:1;o:0;s:600;e:Power4.easeInOut;"
                             data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                             data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                             data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;"><a href="{!! $banner->link !!}" class="btn btn-dark btn-default btn-animated">{{ $banner->link_text }}<i class="fa fa-arrow-right"></i></a>
                        </div>
                        @endif

                    </li>
                    @endforeach

                </ul>
                <!--<div class="tp-bannertimer"></div>-->
            </div>
        </div>
        <!-- slider revolution end -->

    </div>
    <!-- slideshow end -->

</div>