@extends('layouts.app-master')

@section('content')
<div class="container">
    <h1>Indicadores</h1>

    <form method="GET" action="{{ route('indicadores.index') }}" class="mb-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Pesquisar indicador..." class="form-control">
    </form>

    <a href="{{ route('indicadores.create') }}" class="btn btn-primary mb-3">Cadastrar Indicador</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($indicadores as $indicador)
                <tr>
                    <td>{{ $indicador->id }}</td>
                    <td>{{ $indicador->nome }}</td>
                    <td>
                        <a href="{{ route('indicadores.edit', $indicador->id) }}" class="btn btn-warning btn-sm">Alterar</a>
                        <form action="{{ route('indicadores.destroy', $indicador->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir este indicador?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $indicadores->links() }}
</div>
@endsection
