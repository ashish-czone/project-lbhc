@php
    $hospitals = \Czone\HealthCare\Models\Hospital::get();
  //var_dump($hospitals->toArray());exit;
@endphp
<section class="pv-30 light-gray-bg clearfix">
    <div class="container">
        <h3 class="title logo-font text-center text-default">Partner Hospitals</h3>
        <div class="separator"></div>
        <p class="text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ea aut voluptates quia <br> eveniet velit inventore, corporis, rem laboriosam. Ex ipsam nihil, quos dicta atque alias vel sunt. Libero, molestiae quidem?</p>
        <br>
        <div class="row grid-space-10">
            @foreach($hospitals as $hospital)

                    <div class="col-md-6 col-lg-3">
                        <a href="#">
                        <div class="pv-30 ph-20 white-bg feature-box bordered text-center">
                            <span class="icon default-bg circle"><i class="fa fa-plus-square"></i></span>
                            <h3>{{$hospital->title}}</h3>
                            <div class="separator clearfix"></div>
                           {!! $hospital->short_description !!}
                        </div>
                        </a>
                    </div>

            @endforeach

        </div>
    </div>
</section>