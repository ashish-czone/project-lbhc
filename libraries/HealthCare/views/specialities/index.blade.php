@extends('layouts.app')
@section('content')

    <section class="main-container border-clear light-gray-bg padding-bottom-clear">

        <div class="container">
            <div class="row">

                <!-- main start -->
                <!-- ================ -->
                <div class="main col-12">

                    <!-- page-title start -->
                    <!-- ================ -->
                    <h1 class="page-title text-center">Our Specialities</h1>
                    <!-- page-title end -->

                    @foreach($specialities as $key=>$speciality)
                        <div class="image-box {{$key==0?'space-top':''}} style-4">
                            <div class="row grid-space-0">
                                <div class="col-lg-6 {{$key%2==0?'':'order-lg-2'}}">
                                    <div class="overlay-container">
                                        <a href="{{route('speciality.detail', [$speciality->slug])}}"><img src="{!! isset($speciality->image->file_thumbnails['LARGE'])?$speciality->image->file_thumbnails['LARGE']:'' !!}" alt="" style="width: 555px;height: 383px;"></a>
                                    </div>
                                </div>
                                <div class="col-lg-6 {{$key%2==0?'':'order-lg-1'}}">
                                    <div class="body">
                                        <h3>{{$speciality->title}}</h3>
                                        <div class="separator-2"></div>
                                        <p class="margin-clear">{!! $speciality->short_description !!}</p>
                                        <br>
                                        <a href="{{route('speciality.detail', [$speciality->slug])}}" class="btn btn-lg btn-gray-transparent btn-sm btn-animated margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <!-- main end -->

            </div>
        </div>
    </section>

@endsection