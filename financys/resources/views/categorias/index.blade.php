@extends('layouts.app-master')

@section('content')
<div class="container">
    <h1>Lista de Categorias</h1>

    <form method="GET" action="{{ route('categorias.index') }}" class="mb-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Pesquisar indicador..." class="form-control">
    </form>

    <a href="{{ route('categorias.create') }}" class="btn btn-primary mb-3">Cadastrar Categoria</a>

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
            @foreach($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->nome }}</td>
                    <td>
                        <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning btn-sm">Alterar</a>
                        <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta categoria?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categorias->links() }}
</div>
@endsection
