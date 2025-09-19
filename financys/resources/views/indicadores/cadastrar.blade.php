@extends('layouts.app-master')

@section('content')
<div class="container">
    <h1>Cadastrar Indicador</h1>

    <form action="{{ route('indicadores.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Indicador</label>
            <input type="text" name="nome" id="nome" class="form-control" required value="{{ old('nome') }}">
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
