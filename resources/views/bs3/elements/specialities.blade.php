@php
    $specialities = \Czone\HealthCare\Models\Speciality::orderBy('title')->take(8)->get();
@endphp
<h3 class="mt-4">Our <span class="text-default">Specialities</span></h3>
<div class="separator-2"></div>
<!-- accordion start -->
<!-- ================ -->
<div class="collapse-style-2 mb-4" id="accordion" role="tablist" aria-multiselectable="true">

    @foreach($specialities as $key=>$speciality)
    <div class="card">
        <div class="card-header" role="tab" id="heading-{{$key}}">
            <h4 class="mb-0">
                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne-{{$key}}" aria-expanded="true" aria-controls="collapseOne-{{$key}}" class="{{$key==0?'':'collapsed'}}">
                    <i class="fa fa-eye pr-10"></i>{{$speciality->title}}
                </a>
            </h4>
        </div>
        <div id="collapseOne-{{$key}}" class="panel-collapse collapse {{$key==0?'show':''}}" role="tabpanel" aria-labelledby="heading-{{$key}}">
            <div class="card-block bordered p-15">
                {!! $speciality->short_description !!}
                <a href="{{route('speciality.detail', [$speciality->slug])}}">Read More<i class="fa fa-long-arrow-right pl-1"></i></a>
            </div>
        </div>
    </div>
    @endforeach

</div>
<!-- accordion end -->