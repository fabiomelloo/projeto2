@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Alterar Indicador</h1>

    <form action="{{ route('indicadores.update', $indicadore->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Indicador</label>
            <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $indicadore->nome) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
