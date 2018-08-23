@php
    $hospitals = \Czone\HealthCare\Models\Hospital::with('featured')->take(100)->get();
  //var_dump($hospitals->toArray(), $hospitals[0]->featured->file_thumbnails['SMALL']);exit;
@endphp
<section class="pv-30 light-gray-bg clearfix">
    <div class="container">
        <h3 class="title logo-font text-center text-default">Partner Hospitals</h3>
        <div class="separator"></div>
        <p class="text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ea aut voluptates quia <br> eveniet velit inventore, corporis, rem laboriosam. Ex ipsam nihil, quos dicta atque alias vel sunt. Libero, molestiae quidem?</p>
        <br>
        <div class="row grid-space-10" id="hospital_block">

            @foreach($hospitals as $hospital)
                <div class="col-md-6 col-lg-3">
                    <a href="#">
                    <div class="pv-30 ph-20 white-bg feature-box bordered text-center" style="width: 278px;">
                        <span class="icon default-bg circle">
                            <img src="{!! isset($hospital->featured->file_thumbnails['SMALL'])?$hospital->featured->file_thumbnails['SMALL']:'' !!}" alt="" title="" class="rounded-circle">
                        </span>
                        <div class="separator clearfix"></div>
                       {!! $hospital->short_description !!}
                    </div>
                    </a>
                </div>
            @endforeach


        </div>
    </div>
</section>


@push('script')
<script>

    $(function () {
        $("#hospital_block_test").owlCarousel({
            navigation : true,
            pagination: false,
            autoPlay: false,
            stopOnHover: true,
            items: 4,
            itemsDesktop : [1199, 4],
            itemsDesktopSmall : [979, 4],
            itemsTablet: [768, 1],
            itemsTabletSmall: [540, 1],
            itemsMobile : [360, 1],
            scrollPerPage: true,
            navigationText: ['<div class="tp-leftarrow tparrows"></div>', '<div class="tp-rightarrow tparrows" style="left: 94%;"></div>'],
        });
    })
    //# sourceURL=hospitalBlock.js
</script>
@endpush