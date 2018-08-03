@php
    $testimonials = \Czone\Theme\Testimonials\Models\Testimonial::with('image')->where('status', \Czone\Theme\Testimonials\Models\Testimonial::PUBLISH_STATUS_PUBLISHED)->get();
    //var_dump($testimonials->toArray());exit;
@endphp
<section class="clearfix">
    <div class="slick-carousel space-bottom content-slider">

        @foreach($testimonials as $testimonial)
            <div>
                <div class="container">
                    <div class="row justify-content-md-center">
                        <div class="col-md-8">
                            <div class="testimonial text-center">
                                <div class="testimonial-image">
                                    <img src="{!! @$testimonial->image->file?$testimonial->image->file:asset( theme_url('images/testimonial-1.jpg')) !!}" alt="" title="" class="rounded-circle">
                                </div>
                                <h3 class="mt-3">{{$testimonial->testimonial_name}}!</h3>
                                <div class="separator"></div>
                                <div class="testimonial-body">
                                    <blockquote>
                                        <p>{{$testimonial->testimonial_text}}</p>
                                    </blockquote>
                                    <!--<div class="testimonial-info-1">- Jane Doe</div>
                                    <div class="testimonial-info-2">By Company</div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</section>