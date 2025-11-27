@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="table table-striped">
                   <table class="table table-striped">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                            <tr>
                                <th scope="row">
                                    <img height="150" 
                                    src="{{asset('storage/' .$card->filepath)}}" 
                                    alt="{{ $card->name }}">
                                </th>

                                <td>{{ $card-> name }}</td>
                                <td>{{ $card-> height }}</td>
                                <td>{{ $card-> weight }}</td>
                                <td>{{ $card-> strength }}</td>
                                <td>{{ $card-> sorcery }}</td>
                                <td>{{ $card-> active ? 'sim' : 'não' }}</td>
                    
                            </tr>
                            @endforeach
                        </tbody>
                   </table>
                   

                        

                    
        
                    
                    {{ __('nome') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
