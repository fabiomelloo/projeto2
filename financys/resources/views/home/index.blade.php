@extends('layouts.app-master')

@section('content')
    <div class="bg-light p-5 rounded">
        @auth
        <h1>Área de Trabalho</h1>
        <p class="lead">Only authenticated users can access this section.</p>
        <a class="btn btn-lg btn-primary" href="#" role="button">View more tutorials here &raquo;</a>
        @endauth

        @guest
        <h1>Financys</h1>
        <p class="lead">Controle seus créditos.</p>
        @endguest
    </div>
@endsection