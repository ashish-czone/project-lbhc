@extends('layouts.app')
@section('content')

<!-- banner start -->
<!-- ================ -->
@include('elements.banner')
<!-- banner end -->

<div id="page-start"></div>

<!-- section start -->
<!-- ================ -->
@include('elements.section1')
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
                @include('elements.departments')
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

@include('elements.team')
@include('elements.testimonials')
<!-- section end -->

@endsection