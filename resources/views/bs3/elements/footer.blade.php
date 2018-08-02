<!-- footer top start -->
<!-- ================ -->
<div class="dark-bg footer-top animated-text default-hovered">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="call-to-action text-center">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mt-4">Powerful Bootstrap Template</h2>
                            <h2 class="mt-4">Waste no more time</h2>
                        </div>
                        <div class="col-md-4">
                            <p class="mt-3"><a href="#" class="btn btn-animated btn-lg btn-gray-transparent">Purchase<i class="fa fa-cart-arrow-down pl-20"></i></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer top end -->
<!-- footer start (Add "dark" class to #footer in order to enable dark footer) -->
<!-- ================ -->
<footer id="footer" class="clearfix">

    <!-- .footer start -->
    <!-- ================ -->
    <div class="footer">
        <div class="container">
            <div class="footer-inner">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="footer-content">
                            <div class="logo-footer"><img id="logo-footer" @if(isset($logo) && !$logo->isEmpty())
                                src="{{$logo->first()->file}}"
                                                          @endif
                                                          alt="{{config('app.name')}}"></div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Necessitatibus illo vel dolorum soluta consectetur doloribus sit. Delectus non tenetur odit dicta vitae debitis suscipit doloribus. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sed dolore fugit vitae quia dicta inventore reiciendis. Ipsa, aut voluptas quaerat.</p>
                                    <ul class="social-links circle animated-effect-1">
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
                                    <ul class="list-icons">
                                        <li><i class="fa fa-map-marker pr-10 text-default"></i> One infinity loop, 54100</li>
                                        <li><i class="fa fa-phone pr-10 text-default"></i> +00 1234567890</li>
                                        <li><a href="mailto:email@domain.com"><i class="fa fa-envelope-o pr-10"></i>email@domain.com</a></li>
                                    </ul>
                                </div>
                                <div class="col-lg-6">
                                    <div id="map-canvas"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-content">
                            <h2 class="title">Contact Us</h2>
                            <br>
                            <form class="margin-clear">
                                <div class="form-group has-feedback">
                                    <label class="sr-only" for="name2">Name</label>
                                    <input type="text" class="form-control" id="name2" placeholder="Name" required>
                                    <i class="fa fa-user form-control-feedback"></i>
                                </div>
                                <div class="form-group has-feedback">
                                    <label class="sr-only" for="email2">Email address</label>
                                    <input type="email" class="form-control" id="email2" placeholder="Enter email" required>
                                    <i class="fa fa-envelope form-control-feedback"></i>
                                </div>
                                <div class="form-group has-feedback">
                                    <label class="sr-only" for="message2">Message</label>
                                    <textarea class="form-control" rows="6" id="message2" placeholder="Message" required></textarea>
                                    <i class="fa fa-pencil form-control-feedback"></i>
                                </div>
                                <input type="submit" value="Send" class="margin-clear submit-button btn btn-default">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .footer end -->

    <!-- .subfooter start -->
    <!-- ================ -->
    <div class="subfooter">
        <div class="container">
            <div class="subfooter-inner">
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-center">Copyright © 2018 The Project. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .subfooter end -->

</footer>
<!-- footer end -->