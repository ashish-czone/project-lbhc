@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} hospital</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/hospitals/update/'.$model->getKey():'/admin/HealthCare/hospitals/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::text('title') !!}
                        {!! \BsForm::text('slug') !!}
        
                        {!! \BsForm::textarea('address') !!}
        
                        {!! \BsForm::editor('description') !!}

                        {!! \BsForm::editor('short_description') !!}

                    @php
            $doctorsModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['doctors'];
            $doctorsModel = app($doctorsModelClass);
        @endphp
                    {!! \BsForm::checkboxes('doctors[]', 'Doctor', $doctorsModelClass::pluck($doctorsModel->displayField, $doctorsModel->getKeyName()), isset($model)?$model->doctors->pluck('id')->toArray():null) !!}
            
        
                    @php
            $specialitiesModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['specialities'];
            $specialitiesModel = app($specialitiesModelClass);
        @endphp
                    {!! \BsForm::checkboxes('specialities[]', 'Speciality', $specialitiesModelClass::pluck($specialitiesModel->displayField, $specialitiesModel->getKeyName()), isset($model)?$model->specialities->pluck('id')->toArray():null) !!}
            
        
    
                
        {!! BsForm::fileupload('featured', 'featured', isset($model)?$model->featured:NULL, [
        'id' => 'featured',
        'multiple' => false,
        'alt' => true,
        'initiateVue'   =>  true
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'hospitals',
                'uploadable_id' => isset($model)?$model->getKey():NULL
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            [
            'type' => 'featured',
             'media_type' => 'image'
             ]) !!}
        
        {!! BsForm::fileupload('images', 'images', isset($model)?$model->images:NULL, [
        'id' => 'images',
        'multiple' => true,
        'alt' => true,
        'initiateVue'   =>  true
        ],
        route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'hospitals',
                'uploadable_id' => isset($model)?$model->getKey():NULL
                ]),
            url(config('auth.defaults.guard').'/media/media/delete'),
            [
            'type' => 'image',
             'media_type' => 'image'
             ]) !!}
        
        
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection