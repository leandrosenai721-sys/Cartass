@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <form enctype="multipart/form-data" method="POST">
                        <h1>Create Post</h1>
                        @csrf
 
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                     <ul>
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                          @endforeach
                                    </ul>
                                 </div>
                            @endif

                          <div class="mb-3">
                            <label for="name" class="form-label">
                                 @lang('Nome da Carta')</label>
                             <input type="text" class="form-control" id="name" name="name" value='{{old('nome') }}'>
                          </div>

                          <div class="mb-3">
                            <label for="height" class="form-label">
                                 @lang('Altura')</label>
                            <input type="text" class="form-control" id="height"  name="height" value='{{old('height') }}'>
                          </div>

                          <div class="mb-3">
                            <label for="weight" class="form-label">
                                @lang('Peso')</label>
                            <input type="text" class="form-control" id="weight" name="weight" value='{{old('weight') }}'>
                          </div>

                          <div class="mb-3">
                              <label for="sorcery" class="form-label">
                                 @lang('Magia')</label>
                            <input type="number" class="form-control" id="sorcery" name="sorcery" value='{{old('sorcery') }}'>
                          </div>

                        <div class="mb-3">  
                        <label for="formFile" class="form-label">Default file input example</label>
                        <input class="form-control" type="file" id="formFile">
                        </div>
                           
        <button type="submit" class="btn btn-primary">@lang('Salvar')</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
