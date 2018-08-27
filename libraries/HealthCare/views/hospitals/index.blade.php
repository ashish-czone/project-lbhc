@extends('layouts.app')
@section('content')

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