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
            <div class="col-lg-6">
                @include('elements.news')
            </div>
            <div class="col-lg-3">
                @include('elements.departments')
            </div>
            <div class="col-lg-3">
                @include('elements.services')
            </div>
        </div>
    </div>
</section>
@include('elements.section2')
@include('elements.team')
@include('elements.testimonials')
<!-- section end -->

@endsection