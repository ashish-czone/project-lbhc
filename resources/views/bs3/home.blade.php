@extends('layouts.app')
@section('content')

<!-- banner start -->
<!-- ================ -->
@include('elements.banner')
<!-- banner end -->

<div id="page-start"></div>

<!-- section start -->
<!-- ================ -->
@include('elements.hospitals')
<!-- section end -->

<!-- section start -->
<!-- ================ -->
@include('elements.search')
<!-- section end -->

<!-- section start -->
<section class="section clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('elements.specialities')
            </div>
        </div>
    </div>
</section>

<section class="section clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('elements.news')
            </div>
        </div>
    </div>
</section>

<section class="clearfix">
    <div class="container pv-20">
        <div class="row justify-content-lg-center">
            <div class="col-lg-8">
                {!! \Czone\Theme\Themes\ThemeHelper::themePosition('content') !!}
            </div>
        </div>
    </div>
</section>


@include('elements.testimonials')
<!-- section end -->

@endsection