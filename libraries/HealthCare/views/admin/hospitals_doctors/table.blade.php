@extends('layouts.app')
@section('content')

<h1 class="text-primary">List: hospitals_doctors</h1>

@if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_HOSPITALS_DOCTORS_CREATE))
    {{link_to(url('/admin/HealthCare/hospitals_doctors/add'), 'Add', ['class' => 'btn btn-default'])}}
@endif


<table class="table table-md table-striped table-hover table-responsive-sm table-bordered">
    <thead>
        <tr>

                            <th>DoctorId</th>
                            <th>HospitalId</th>
            
                <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($data as $record)
        <tr>

                                        <td>{{$record->doctor_id}}</td>
            
                                        <td>{{$record->hospital_id}}</td>
            
            
            <td>
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_HOSPITALS_DOCTORS_UPDATE))
                {{link_to(url('/admin/HealthCare/hospitals_doctors/edit/'.$record->id), 'edit', ['class' => 'btn btn-default'])}}
                @endif
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_HOSPITALS_DOCTORS_DELETE))
                {{link_to(url('/admin/HealthCare/hospitals_doctors/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])}}
                @endif

            </td>
        </tr>
    @endforeach
    </tbody>

</table>

@endsection