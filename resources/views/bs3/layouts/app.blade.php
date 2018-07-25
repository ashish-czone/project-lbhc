@php
    $faviconId = config('theme.favicon');
    if($faviconId){
        $favicon = \Czone\Core\Media\Models\Media::find($faviconId);
    }
@endphp
<!DOCTYPE html>
<html dir="ltr" lang="zxx">

<head>
    <meta charset="utf-8">
    <title>{{config('app.name')}} - @yield('title')</title>

    <!-- Google Analytics -->
    @if(config('google.analytics_key'))
    <script>
        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
            m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
        })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

        ga('create', '{{config('google.analytics_key')}}', 'auto');
        ga('send', 'pageview');
    </script>
    @endif
    <!-- End Google Analytics -->

    <!-- Mobile Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="title" content="{{isset($meta_title)?$meta_title:config('app.metafields_title')}}"/>
    <meta name="description" content="{{isset($meta_description)?$meta_description:config('app.metafields_description')}}"/>
    <meta name="keywords" content="{{isset($meta_keywords)?$meta_keywords:config('app.metafields_keywords')}}"/>
    <meta name="author" content="author">

    @if(isset($favicon) && !$favicon->isEmpty())
    <link rel="icon" href="{{$favicon->first()->file}}" type="image/x-icon" />
    @endif

    <!-- Web Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Pacifico" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=PT+Serif" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="{{ asset( theme_url('bootstrap/css/bootstrap.css')) }}" rel="stylesheet">

    <!-- Font Awesome CSS -->
    <link href="{{ asset( theme_url('fonts/font-awesome/css/font-awesome.css')) }}" rel="stylesheet">

    <!-- Plugins -->
    <link href="{{ asset( theme_url('plugins/magnific-popup/magnific-popup.css')) }}" rel="stylesheet">
    <link href="{{ asset( theme_url('plugins/rs-plugin-5/css/settings.css')) }}" rel="stylesheet">
    <link href="{{ asset( theme_url('plugins/rs-plugin-5/css/layers.css')) }}" rel="stylesheet">
    <link href="{{ asset( theme_url('plugins/rs-plugin-5/css/navigation.css')) }}" rel="stylesheet">
    <link href="{{ asset( theme_url('css/animations.css')) }}" rel="stylesheet">
    <link href="{{ asset( theme_url('plugins/slick/slick.css')) }}" rel="stylesheet">

    <!-- The Project's core CSS file -->
    <!-- Use css/rtl_style.css for RTL version -->
    <link href="{{ asset( theme_url('css/style.css')) }}" rel="stylesheet" >
    <!-- The Project's Typography CSS file, includes used fonts -->
    <!-- Used font for body: Roboto -->
    <!-- Used font for headings: Raleway -->
    <!-- Use css/rtl_typography-default.css for RTL version -->
    <link href="{{ asset( theme_url('css/typography-default.css')) }}" rel="stylesheet" >
    <!-- Color Scheme (In order to change the color scheme, replace the blue.css with the color scheme that you prefer) -->
    <link href="{{ asset( theme_url('css/skins/dark_cyan.css')) }}" rel="stylesheet">


    <!-- Custom css -->
    <link href="{{ asset( theme_url('css/custom.css')) }}" rel="stylesheet">

</head>

<!-- body classes:  -->
<!-- "boxed": boxed layout mode e.g. <body class="boxed"> -->
<!-- "pattern-1 ... pattern-9": background patterns for boxed layout mode e.g. <body class="boxed pattern-1"> -->
<!-- "transparent-header": makes the header transparent and pulls the banner to top -->
<!-- "gradient-background-header": applies gradient background to header -->
<!-- "page-loader-1 ... page-loader-6": add a page loader to the page (more info @components-page-loaders.html) -->
<body class="front-page ">

<!-- scrollToTop -->
<!-- ================ -->
<div class="scrollToTop circle"><i class="fa fa-angle-up"></i></div>

<!-- page wrapper start -->
<!-- ================ -->
<div class="page-wrapper">
    <!-- header-container start -->
    @include('elements.header')
    @yield('header')
    <!-- header-container end -->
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
    @include('elements.footer')

</div>
<!-- page-wrapper end -->

<!-- JavaScript files placed at the end of the document so the pages load faster -->
<!-- ================================================== -->
<!-- Jquery and Bootstap core js files -->
<script src="{{ asset( theme_url('plugins/jquery.min.js')) }}"></script>
<script src="{{ asset( theme_url('bootstrap/js/bootstrap.bundle.min.js')) }}"></script>
<!-- jQuery Revolution Slider  -->
<script src="{{ asset( theme_url('plugins/rs-plugin-5/js/jquery.themepunch.tools.min.js')) }}"></script>
<script src="{{ asset( theme_url('plugins/rs-plugin-5/js/jquery.themepunch.revolution.min.js')) }}"></script>
<!-- Isotope javascript -->
<script src="{{ asset( theme_url('plugins/isotope/imagesloaded.pkgd.min.js')) }}"></script>
<script src="{{ asset( theme_url('plugins/isotope/isotope.pkgd.min.js')) }}"></script>
<!-- Magnific Popup javascript -->
<script src="{{ asset( theme_url('plugins/magnific-popup/jquery.magnific-popup.min.js')) }}"></script>
<!-- Appear javascript -->
<script src="{{ asset( theme_url('plugins/waypoints/jquery.waypoints.min.js')) }}"></script>
<script src="{{ asset( theme_url('plugins/waypoints/sticky.min.js')) }}"></script>
<!-- Count To javascript -->
<script src="{{ asset( theme_url('plugins/countTo/jquery.countTo.js')) }}"></script>
<!-- Google Maps javascript -->
<script src="https://maps.googleapis.com/maps/api/js?key=your_google_map_key"></script>
<script src="{{ asset( theme_url('js/google.map.config.js')) }}"></script>
<!-- Slick carousel javascript -->
<script src="{{ asset( theme_url('plugins/slick/slick.min.js')) }}"></script>
<!-- Initialization of Plugins -->
<script src="{{ asset( theme_url('js/template.js')) }}"></script>
<!-- Custom Scripts -->
<script src="{{ asset( theme_url('js/custom.js')) }}"></script>
<?php $jsIncludes = view()->shared('jsIncludes', []); ?>
@foreach($jsIncludes  as $key   =>  $value)
    @if(is_array($value))
            @foreach($value as $v)
                <script  src="{{$v}}"></script>
            @endforeach
    @else
            <script  src="{{$value}}"></script>
    @endif

@endforeach

@stack('script')
</body>
</html>
