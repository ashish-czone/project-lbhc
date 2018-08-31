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
                    <h1 class="page-title">{{$speciality->title}}</h1>
                    <div class="separator-2"></div>
                    <!-- page-title end -->

                    <div class="row">
                        <div class="col-lg-12">
                            <p>{!! $speciality->description !!}</p>
                            <hr class="mb-10">
                        </div>
                    </div>
                </div>
                <!-- main end -->

            </div>
        </div>
    </section>
@endsection