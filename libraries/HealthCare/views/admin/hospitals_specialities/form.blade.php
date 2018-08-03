@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} hospitals_speciality</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/hospitals_specialities/update/'.$model->getKey():'/admin/HealthCare/hospitals_specialities/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::integer('hospital_id') !!}
        
                        {!! \BsForm::integer('speciality_id') !!}
        
    
    
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection