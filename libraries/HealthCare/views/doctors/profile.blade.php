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
                    <h1 class="page-title">{{$doctor->title}}</h1>
                    <div class="separator-2"></div>
                    <!-- page-title end -->

                    <div class="row">
                        <div class="col-lg-4">
                            <!-- pills start -->
                            <!-- ================ -->
                            <div class="clear-style">
                                <div class="tab-pane">
                                    <div class="overlay-container">
                                        <img src="{!! isset($doctor->avatar->file_thumbnails['LARGE'])?$doctor->avatar->file_thumbnails['LARGE']:'' !!}" alt="">
                                        <span>{{$doctor->degree}}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- pills end -->
                        </div>
                        <div class="col-lg-8">
                            <h2>Description</h2>
                            <p>{!! $doctor->description !!}</p>
                            <hr class="mb-10">
                            @if($doctor->specialities->isNotEmpty())
                            <div class="clearfix mb-20">
                                @foreach($doctor->specialities as $key=>$speciality)
                                    <a href="#" class="wishlist"><i class="fa {{$key==0?'':'pr-3'}}"></i>{{$speciality->title}}</a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- main end -->

            </div>
        </div>
    </section>
@endsection