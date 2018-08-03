@php
    $doctors = \Czone\HealthCare\Models\Doctor::with('avatar')->with('specialities')->get();
  //var_dump($doctors->toArray(), @$doctors[0]->avatar->file_thumbnails);exit;
@endphp
<section class="clearfix">
    <div class="container pv-20">
        <div class="row justify-content-lg-center">
            <div class="col-lg-8">
                <h3 class="mt-4 text-center">Meet Our <span class="text-default">Team</span></h3>
                <div class="separator"></div>
                <p class="lead text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo dignissimos, adipisci ipsa aut voluptate consequuntur ad minus rerum reprehenderit fuga quis eum eveniet eligendi, fugit neque laboriosam unde quae incidunt.</p>
            </div>
        </div>
    </div>
    <div class="row grid-space-0">

        @foreach($doctors as $doctor)
        <div class="col-lg-3 col-md-6">
            <div class="image-box team-member shadow mb-20">
                <div class="overlay-container overlay-visible">
                    <img src="{!! isset($doctor->avatar->file_thumbnails['MEDIUM'])?$doctor->avatar->file_thumbnails['MEDIUM']:asset( theme_url('images/medical-team-member-1.jpg')) !!}" alt="" >
                    <a href="#" class="overlay-link" title="{{$doctor->title}}"><i class="fa fa-link"></i></a>
                    <div class="overlay-bottom">
                        <div class="text">
                            <h3 class="title">{{$doctor->title}}</h3>
                            <div class="separator light"></div>
                            <p class="small margin-clear">
                                <em>
                                    {{isset($doctor->specialities[0]->title)?$doctor->specialities[0]->title:''}}
                                </em>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       @endforeach

    </div>
</section>
