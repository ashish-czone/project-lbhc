@extends('layouts.app')
@section('content')


    <section class="section pv-40 clearfix">
        <div class="container">
            <h3 class="mt-3">Partner <strong>Hospitals</strong></h3>
            <div class="row grid-space-10">
                <div class="col-md-4">
                    <div class="image-box style-2 mb-20 shadow-2 bordered text-center">
                        <div id="carousel-portfolio" class="carousel slide" data-ride="carousel">
                            <!-- Indicators -->
                            <ol class="carousel-indicators bottom margin-clear">
                                <li data-target="#carousel-portfolio" data-slide-to="0" class="active"></li>
                                <li data-target="#carousel-portfolio" data-slide-to="1" class=""></li>
                                <li data-target="#carousel-portfolio" data-slide-to="2" class=""></li>
                            </ol>

                            <!-- Wrapper for slides -->
                            <div class="carousel-inner" role="listbox">
                                <div class="carousel-item active">
                                    <div class="overlay-container">
                                        <img src="images/portfolio-1.jpg" alt="">
                                        <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="overlay-container">
                                        <img src="images/portfolio-1-2.jpg" alt="">
                                        <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="overlay-container">
                                        <img src="images/portfolio-1-3.jpg" alt="">
                                        <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="body light-gray-bg ">
                            <h3>Project Title</h3>
                            <div class="separator"></div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam atque ipsam nihil, adipisci rem minus? Voluptatem distinctio laborum porro aspernatur.</p>
                            <a href="portfolio-item.html" class="btn btn-default-transparent btn-animation btn-animation--slide-horizontal margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="image-box style-2 mb-20 shadow-2 bordered light-gray-bg text-center">
                        <div class="overlay-container">
                            <img src="images/portfolio-2.jpg" alt="">
                            <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                        </div>
                        <div class="body">
                            <h3>Project Title</h3>
                            <div class="separator"></div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam atque ipsam nihil, adipisci rem minus? Voluptatem distinctio laborum porro aspernatur.</p>
                            <a href="portfolio-item.html" class="btn btn-default-transparent btn-animation btn-animation--slide-horizontal margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="image-box style-2 mb-20 shadow-2 bordered light-gray-bg text-center">
                        <div class="overlay-container">
                            <img src="images/portfolio-3.jpg" alt="">
                            <a href="portfolio-item.html" class="overlay-link"><i class="fa fa-link"></i></a>
                        </div>
                        <div class="body">
                            <h3>Project Title</h3>
                            <div class="separator"></div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam atque ipsam nihil, adipisci rem minus? Voluptatem distinctio laborum porro aspernatur.</p>
                            <a href="portfolio-item.html" class="btn btn-default-transparent btn-animation btn-animation--slide-horizontal margin-clear">Read More<i class="fa fa-arrow-right pl-10"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection