@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} doctors_speciality</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/doctors_specialities/update/'.$model->getKey():'/admin/HealthCare/doctors_specialities/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::integer('doctor_id') !!}
        
                        {!! \BsForm::integer('speciality_id') !!}
        
    
    
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection