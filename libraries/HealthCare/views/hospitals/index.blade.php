@extends('layouts.app')
@section('content')


    <section class="section pv-40 clearfix">
        <div class="container">
            <h3 class="mt-3">Partner <strong>Hospitals</strong></h3>
            <div class="row grid-space-10">

                @foreach($hospitals as $key=>$hospital)
                    <div class="col-md-4">
                        <div class="image-box style-2 mb-20 shadow-2 bordered light-gray-bg text-center">
                            <div class="overlay-container">
                                <img src="images/portfolio-3.jpg" alt="">
                                <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                            </div>
                            <div class="body">
                                <h3>{{$hospital->title}}</h3>
                                <div class="separator"></div>
                                <p>{!! $hospital->short_description !!}</p>
                                <a href="portfolio-item.html" class="btn btn-default-transparent btn-animation btn-animation--slide-horizontal margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

@endsection