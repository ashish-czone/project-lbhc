@extends('layouts.app')
@section('content')

<div>


    <div class="light-gray-bg section">
        <div class="container-fluid">
            <!-- filters start -->
            <div class="sorting-filters text-center mb-20 d-flex justify-content-center">
                {!! BsForm::open(['url' => Request::fullUrl(), 'class' => 'form-inline', 'model' => \Request::all()]) !!}
                    <div class="form-group">
                        <label>Title</label>
                        <input name="filters[title]" type="text" class="form-control">
                    </div>

                    <div class="form-group  ml-1">
                        <label>Specialities</label>
                        <select class="form-control">
                            <option selected="selected">Smartphones</option>
                            <option>Tablets</option>
                            <option>Smart Watches</option>
                            <option>Desktops</option>
                            <option>Software</option>
                            <option>Accessories</option>
                        </select>
                    </div>
                    <div class="form-group ml-1">
                        <label>Doctors</label>
                        <select class="form-control">
                            <option selected="selected">Smartphones</option>
                            <option>Tablets</option>
                            <option>Smart Watches</option>
                            <option>Desktops</option>
                            <option>Software</option>
                            <option>Accessories</option>
                        </select>
                    </div>
                    <div class="form-group ml-1">
                        {!! BsForm::hidden('page', 1) !!}
                        {!! BsForm::submit('Search', ['class' => 'btn btn-default']) !!}
                    </div>
                {!! BsForm::close() !!}
            </div>
            <!-- filters end -->
        </div>
    </div>

    <section class="main-container">

        <div class="container">
            <div class="row">

                <!-- main start -->
                <!-- ================ -->
                <div class="main col-lg-12">
                    <!-- Tab panes -->
                    <div class="tab-content clear-style">
                        <div class="tab-pane active show" id="pill-1">
                            @foreach($doctors as $doctor)
                            <div class="listing-item mb-20">
                                <div class="row grid-space-0">
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="overlay-container">
                                            <img src="{!! isset($doctor->avatar->file_thumbnails['LARGE'])?$doctor->avatar->file_thumbnails['LARGE']:'' !!}" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-8 col-xl-9">
                                        <div class="body">
                                            <h3 class="margin-clear">
                                                <a href="shop-product.html">{{$doctor->title}}</a>
                                            </h3>
                                            <p><a href="#">{{$doctor->degree}}</a></p>
                                            @if($doctor->specialities->isNotEmpty())
                                            <p>
                                                @foreach($doctor->specialities as $speciality)
                                                    <a href="#" class="btn-sm-link">{{$speciality->title}}</a>
                                                @endforeach
                                            </p>
                                            @endif
                                            <p>{!! $doctor->description !!}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- pills end -->
                    <!-- pagination start -->
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <i aria-hidden="true" class="fa fa-angle-left"></i>
                                    <span class="sr-only">Previous</span>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <i aria-hidden="true" class="fa fa-angle-right"></i>
                                    <span class="sr-only">Next</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <!-- pagination end -->
                </div>
                <!-- main end -->

            </div>
        </div>
    </section>

</div>
@endsection