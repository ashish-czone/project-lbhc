@section('header')
<div class="header-container">
    <!-- header-top start -->
    <!-- classes:  -->
    <!-- "dark": dark version of header top e.g. class="header-top dark" -->
    <!-- "colored": colored version of header top e.g. class="header-top colored" -->
    <!-- ================ -->
    <div class="header-top colored">
        <div class="container">
            <div class="row">
                <div class="col-2 col-md-5">
                    <!-- header-top-first start -->
                    <!-- ================ -->
                    <div class="header-top-first clearfix">
                        <ul class="social-links circle small clearfix hidden-sm-down">
                            @if(config('twitter'))
                                <li class="twitter"><a href="{{config('twitter')}}" target="_blank"><i class="fa fa-twitter"></i></a></li>
                            @endif
                            @if(config('skype'))
                                <li class="skype"><a href="{{config('skype')}}" target="_blank"><i class="fa fa-skype"></i></a></li>
                            @endif
                            @if(config('linkedin'))
                                <li class="linkedin"><a href="{{config('linkedin')}}" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                            @endif
                            @if(config('googleplus'))
                                <li class="googleplus"><a href="{{config('googleplus')}}" target="_blank"><i class="fa fa-google-plus"></i></a></li>
                            @endif
                            @if(config('youtube'))
                                <li class="youtube"><a href="{{config('youtube')}}" target="_blank"><i class="fa fa-youtube-play"></i></a></li>
                            @endif
                            @if(config('flickr'))
                                <li class="flickr"><a href="{{config('flickr')}}" target="_blank"><i class="fa fa-flickr"></i></a></li>
                            @endif

                            @if(config('facebook'))
                                <li class="facebook"><a href="{{config('facebook')}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
                            @endif
                            @if(config('pinterest'))
                                <li class="pinterest"><a href="{{config('pinterest')}}" target="_blank"><i class="fa fa-pinterest"></i></a></li>
                            @endif
                        </ul>
                        <div class="social-links hidden-md-up circle small">
                            <div class="btn-group dropdown">
                                <button id="header-top-drop-1" type="button" class="btn dropdown-toggle dropdown-toggle--no-caret" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-share-alt"></i></button>
                                <ul class="dropdown-menu dropdown-animation" aria-labelledby="header-top-drop-1">
                                    @if(config('twitter'))
                                        <li class="twitter"><a href="{{config('twitter')}}" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                    @endif
                                    @if(config('skype'))
                                        <li class="skype"><a href="{{config('skype')}}" target="_blank"><i class="fa fa-skype"></i></a></li>
                                    @endif
                                    @if(config('linkedin'))
                                        <li class="linkedin"><a href="{{config('linkedin')}}" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                                    @endif
                                    @if(config('googleplus'))
                                        <li class="googleplus"><a href="{{config('googleplus')}}" target="_blank"><i class="fa fa-google-plus"></i></a></li>
                                    @endif
                                    @if(config('youtube'))
                                        <li class="youtube"><a href="{{config('youtube')}}" target="_blank"><i class="fa fa-youtube-play"></i></a></li>
                                    @endif
                                    @if(config('flickr'))
                                        <li class="flickr"><a href="{{config('flickr')}}" target="_blank"><i class="fa fa-flickr"></i></a></li>
                                    @endif

                                    @if(config('facebook'))
                                        <li class="facebook"><a href="{{config('facebook')}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                    @endif
                                    @if(config('pinterest'))
                                        <li class="pinterest"><a href="{{config('pinterest')}}" target="_blank"><i class="fa fa-pinterest"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- header-top-first end -->
                </div>
                <div class="col-10 col-md-7">

                    <!-- header-top-second start -->
                    <!-- ================ -->

                    <div id="header-top-second"  class="clearfix text-right">
                        <ul class="list-inline">
                            <li class="list-inline-item"><div id="google_translate_element"></div></li>
                            <li class="list-inline-item"><a class="link-light" href="#"><i class="fa fa-user-md pr-1"></i>Find a Doctor</a></li>
                            <li class="list-inline-item hidden-md-down"><strong class="pl-1">Call Us:</strong> +12 123 123 123</li>
                        </ul>
                    </div>
                    <!-- header-top-second end -->

                </div>
            </div>
        </div>
    </div>
    <!-- header-top end -->

    <!-- header start -->
    <!-- classes:  -->
    <!-- "fixed": enables fixed navigation mode (sticky menu) e.g. class="header fixed clearfix" -->
    <!-- "fixed-desktop": enables fixed navigation only for desktop devices e.g. class="header fixed fixed-desktop clearfix" -->
    <!-- "fixed-all": enables fixed navigation only for all devices desktop and mobile e.g. class="header fixed fixed-desktop clearfix" -->
    <!-- "dark": dark version of header e.g. class="header dark clearfix" -->
    <!-- "centered": mandatory class for the centered logo layout -->
    <!-- ================ -->
    <header class="header fixed fixed-desktop clearfix">
        <div class="container">
            <div class="row">
                <div class="col-md-auto hidden-md-down pl-3">
                    <!-- header-first start -->
                    <!-- ================ -->
                    <div class="header-first clearfix">

                        <!-- logo -->
                        <div id="logo" class="logo">
                            <a href="{{asset('/')}}"><img id="logo_img"
                                             @if(isset($logo) && !$logo->isEmpty())
                                             src="{{$logo->first()->file}}"
                                             @endif
                                             alt="{{config('app.name')}}"></a>
                        </div>

                        <!-- name-and-slogan -->
                        <div class="site-slogan">

                        </div>

                    </div>
                    <!-- header-first end -->

                </div>
                <div class="col-lg-8 ml-lg-auto">

                    <!-- header-second start -->
                    <!-- ================ -->
                    <div class="header-second clearfix">

                        <!-- main-navigation start -->
                        <!-- classes: -->
                        <!-- "onclick": Makes the dropdowns open on click, this the default bootstrap behavior e.g. class="main-navigation onclick" -->
                        <!-- "animated": Enables animations on dropdowns opening e.g. class="main-navigation animated" -->
                        <!-- ================ -->
                        <div class="main-navigation main-navigation--mega-menu  animated">
                            <nav class="navbar navbar-expand-lg navbar-light p-0">
                                <div class="navbar-brand clearfix hidden-lg-up">

                                    <!-- logo -->
                                    <div id="logo-mobile" class="logo">
                                        <a href="{{asset('/')}}"><img id="logo-img-mobile" @if(isset($logo) && !$logo->isEmpty())
                                            src="{{$logo->first()->file}}"
                                                                      @endif
                                                                      alt="{{config('app.name')}}"></a>
                                    </div>

                                    <!-- name-and-slogan -->
                                    <div class="site-slogan">

                                    </div>

                                </div>

                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse-1" aria-controls="navbar-collapse-1" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>

                                <div class="collapse navbar-collapse" id="navbar-collapse-1">
                                    <!-- main-menu -->
                                        @include('elements.topmenu')
                                    <!-- main-menu end -->
                                </div>
                            </nav>
                        </div>
                        <!-- main-navigation end -->
                    </div>
                    <!-- header-second end -->

                </div>
                <div class="col-auto hidden-md-down pl-0 pl-md-1">
                    <!-- header dropdown buttons -->
                    <div class="header-dropdown-buttons">
                        <a href="page-contact.html" class="btn btn-sm hidden-xs btn-default">Apointment <i class="fa fa-hospital-o pl-1"></i></a>
                    </div>
                    <!-- header dropdown buttons end -->
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->
</div>
@endsection
@push('script')
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'af,ar,kk,ur',layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
@endpush

@push('style')
    <style>
        #google_translate_element img{
            display: inline;
        }
        #google_translate_element a{
            color: black;
            text-decoration: none;
        }
    </style>
    @endpush