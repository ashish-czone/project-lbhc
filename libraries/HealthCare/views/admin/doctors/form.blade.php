@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} doctor</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/doctors/update/'.$model->getKey():'/admin/HealthCare/doctors/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::text('title') !!}
                        {!! \BsForm::text('slug') !!}
        
                        {!! \BsForm::text('degree') !!}
        
                        {!! \BsForm::editor('description') !!}
        
                    @php
            $specialitiesModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['specialities'];
            $specialitiesModel = app($specialitiesModelClass);
        @endphp
                    {!! \BsForm::checkboxes('specialities[]', 'Speciality', $specialitiesModelClass::pluck($specialitiesModel->displayField, $specialitiesModel->getKeyName()), isset($model)?$model->specialities->pluck('id')->toArray():null) !!}
            
        
                    @php
            $hospitalsModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['hospitals'];
            $hospitalsModel = app($hospitalsModelClass);
        @endphp
                    {!! \BsForm::checkboxes('hospitals[]', 'Hospital', $hospitalsModelClass::pluck($hospitalsModel->displayField, $hospitalsModel->getKeyName()), isset($model)?$model->hospitals->pluck('id')->toArray():null) !!}
            
        
    
                
        {!! BsForm::fileupload('avatar', 'avatar', isset($model)?$model->avatar:NULL, [
        'id' => 'avatar',
        'multiple' => false,
        'alt' => true,
        'initiateVue'   =>  true
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'doctors',
                'uploadable_id' => isset($model)?$model->getKey():NULL
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            [
            'type' => 'avatar',
             'media_type' => 'image'
             ]) !!}
        
        
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection