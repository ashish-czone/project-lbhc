@extends('layouts.app')
@section('content')
    <h1>{!! !isset($model)?"Add":"Edit"!!} speciality</h1>

    {!! BsForm::open([
        'url' => (isset($model)?'/admin/HealthCare/specialities/update/'.$model->getKey():'/admin/HealthCare/specialities/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

                        {!! \BsForm::text('title') !!}
                        {!! \BsForm::text('slug') !!}
                        {!! \BsForm::editor('description') !!}
                        {!! \BsForm::editor('short_description') !!}

                        {!! BsForm::fileupload('image', 'image', isset($model)?$model->image:NULL, [
                            'id' => 'image',
                            'multiple' => false,
                            'alt' => true,
                            'initiateVue'   =>  true
                            ],
                            route('media.upload', [
                                    'guard' => config('auth.defaults.guard'),
                                    'uploadable_type' => 'specialities',
                                    'uploadable_id' => isset($model)?$model->getKey():NULL
                                    ]),
                                url(config('auth.defaults.guard').'/media/media/delete'),
                                [
                                'type' => 'image',
                                 'media_type' => 'image'
                                 ]) !!}

        
                    @php
            $hospitalsModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['hospitals'];
            $hospitalsModel = app($hospitalsModelClass);
        @endphp
                    {!! \BsForm::checkboxes('hospitals[]', 'Hospital', $hospitalsModelClass::pluck($hospitalsModel->displayField, $hospitalsModel->getKeyName()), isset($model)?$model->hospitals->pluck('id')->toArray():null) !!}
            
        
                    @php
            $doctorsModelClass = \Illuminate\Database\Eloquent\Relations\Relation::$morphMap['doctors'];
            $doctorsModel = app($doctorsModelClass);
        @endphp
                    {!! \BsForm::checkboxes('doctors[]', 'Doctor', $doctorsModelClass::pluck($doctorsModel->displayField, $doctorsModel->getKeyName()), isset($model)?$model->doctors->pluck('id')->toArray():null) !!}
            
        
    
    
    {!! BsForm::submit('Submit') !!}
    {!! BsForm::close() !!}

@endsection