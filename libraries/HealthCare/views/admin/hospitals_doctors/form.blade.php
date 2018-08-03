@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} hospitals_doctor</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/hospitals_doctors/update/'.$model->getKey():'/admin/HealthCare/hospitals_doctors/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::integer('doctor_id') !!}
        
                        {!! \BsForm::integer('hospital_id') !!}
        
    
    
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection