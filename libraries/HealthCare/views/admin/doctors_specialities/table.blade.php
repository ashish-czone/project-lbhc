@extends('layouts.app')
@section('content')

<h1 class="text-primary">List: doctors_specialities</h1>

@if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_DOCTORS_SPECIALITIES_CREATE))
    {{link_to(url('/admin/HealthCare/doctors_specialities/add'), 'Add', ['class' => 'btn btn-default'])}}
@endif


<table class="table table-md table-striped table-hover table-responsive-sm table-bordered">
    <thead>
        <tr>

                            <th>DoctorId</th>
                            <th>SpecialityId</th>
            
                <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($data as $record)
        <tr>

                                        <td>{{$record->doctor_id}}</td>
            
                                        <td>{{$record->speciality_id}}</td>
            
            
            <td>
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_DOCTORS_SPECIALITIES_UPDATE))
                {{link_to(url('/admin/HealthCare/doctors_specialities/edit/'.$record->id), 'edit', ['class' => 'btn btn-default'])}}
                @endif
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_DOCTORS_SPECIALITIES_DELETE))
                {{link_to(url('/admin/HealthCare/doctors_specialities/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])}}
                @endif

            </td>
        </tr>
    @endforeach
    </tbody>

</table>

@endsection