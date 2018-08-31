@extends('layouts.app')
@section('content')

<h1 class="text-primary">List: specialities</h1>

<div class="panel panel-default">
    <div class="panel-body">
        {!! BsForm::open(['url' => '/admin/HealthCare/specialities/index', 'class' => 'form-inline', 'model' => \Request::all()]) !!}
        {!! BsForm::text("filters[title]", 'Title') !!}
        {!! BsForm::hidden('page', 1) !!}
        {!! BsForm::submit('Search') !!}
        {!! BsForm::close() !!}
    </div>
</div>

@if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_SPECIALITIES_CREATE))
    {{link_to(url('/admin/HealthCare/specialities/add'), 'Add', ['class' => 'btn btn-default'])}}
@endif


<table class="table table-md table-striped table-hover table-responsive-sm table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($data as $record)
        <tr>
            <td>{{$record->title}}</td>
            <td>
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_SPECIALITIES_UPDATE))
                {{link_to(url('/admin/HealthCare/specialities/edit/'.$record->id), 'edit', ['class' => 'btn btn-default'])}}
                @endif
                @if(Auth::user()->hasPermission(Czone\HealthCare\HealthCareConstants::PERM_SPECIALITIES_DELETE))
                {{link_to(url('/admin/HealthCare/specialities/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link'])}}
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection