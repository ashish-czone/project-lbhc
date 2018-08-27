@extends('layouts.app')
@section('content')

 @if(@$hospital->images[0])
    <div class="pv-40 banner light-gray-bg">
        <div class="container clearfix">

            <!-- slideshow start -->
            <!-- ================ -->
            <div class="slideshow">

                <!-- slider revolution start -->
                <!-- ================ -->
                <div class="slider-revolution-5-container">
                    <div id="slider-banner-boxedwidth" class="slider-banner-boxedwidth rev_slider" data-version="5.0">
                        <ul class="slides">
                            <!-- slide 1 start -->
                            <!-- ================ -->
                            @foreach($hospital->images as $image)
                            <li class="text-center" data-transition="slidehorizontal" data-slotamount="default" data-masterspeed="default" data-title="">

                                <!-- main image -->
                                <img src="{!! $image->image->file !!}" alt="slidebg1" data-bgposition="center top"  data-bgrepeat="no-repeat" data-bgfit="cover" class="rev-slidebg">

                                <!-- Transparent Background -->
                                <div class="tp-caption dark-translucent-bg"
                                     data-x="center"
                                     data-y="center"
                                     data-start="0"
                                     data-transform_idle="o:1;"
                                     data-transform_in="o:0;s:600;e:Power2.easeInOut;"
                                     data-transform_out="o:0;s:600;"
                                     data-width="5000"
                                     data-height="450">
                                </div>

                                <!-- LAYER NR. 1 -->
                                <div class="tp-caption large_white"
                                     data-x="center"
                                     data-y="110"
                                     data-start="1000"
                                     data-width="650"
                                     data-transform_idle="o:1;"
                                     data-transform_in="y:[100%];sX:1;sY:1;s:1150;e:Power4.easeInOut;"
                                     data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                                     data-mask_in="x:0px;y:[100%];s:inherit;e:inherit;"
                                     data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">{{$hospital->title}}
                                </div>

                                <!-- LAYER NR. 2 -->
                                <div class="tp-caption large_white tp-resizeme hidden-xs"
                                     data-x="center"
                                     data-y="155"
                                     data-start="1300"
                                     data-width="500"
                                     data-transform_idle="o:1;"
                                     data-transform_in="o:0;s:2000;e:Power4.easeInOut;">
                                    <div class="separator light"></div>
                                </div>

                                <!-- LAYER NR. 3 -->
                                <div class="tp-caption medium_white hidden-xs"
                                     data-x="center"
                                     data-y="190"
                                     data-start="1300"
                                     data-width="650"
                                     data-transform_idle="o:1;"
                                     data-transform_in="y:[100%];sX:1;sY:1;s:800;e:Power4.easeInOut;"
                                     data-transform_out="y:[100%];s:1000;e:Power2.easeInOut;"
                                     data-mask_in="x:0px;y:0px;s:inherit;e:inherit;"
                                     data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;">
                                </div>

                            </li>
                            @endforeach
                            <!-- slide 1 end -->

                        </ul>
                        <div class="tp-bannertimer"></div>
                    </div>
                </div>
                <!-- slider revolution end -->

            </div>
            <!-- slideshow end -->

        </div>
    </div>
 @endif



  <section class="main-container padding-ver-clear">
        <div class="container pv-40">
            <div class="row">

                <!-- main start -->
                <!-- ================ -->
                <div class="main col-lg-12">
                    <h1 class="title">{{$hospital->title}}</h1>
                    <div class="separator-2"></div>
                    <p>{!! $hospital->description !!}</p>
                </div>
                <!-- main end -->
            </div>
        </div>
  </section>

  <section class="section clearfix">
        <div class="container">
            <h3 class="mt-3">Partner <strong>Hospitals</strong></h3>
            <div class="row grid-space-10">

                @foreach($hospitals as $key=>$hospital)
                    <div class="col-md-4">
                        <div class="image-box style-2 mb-20 shadow-2 bordered light-gray-bg text-center">
                            <div class="overlay-container">
                                <img src="{!! isset($hospital->featured->file_thumbnails['LARGE'])?$hospital->featured->file_thumbnails['LARGE']:'' !!}" class="mx-auto" alt="">
                                <a href="{{route('hospitals.index', [$hospital->slug])}}" class="overlay-link"><i class="fa fa-link"></i></a>
                            </div>
                            <div class="body">
                                <h3>{{$hospital->title}}</h3>
                                <div class="separator"></div>
                                <p>{!! $hospital->short_description !!}</p>
                                <a href="{{route('hospitals.index', [$hospital->slug])}}" class="btn btn-default-transparent btn-animation btn-animation--slide-horizontal margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

@endsection