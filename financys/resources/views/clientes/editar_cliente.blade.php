@extends('layouts.app-master')

<title>Alteração de Cliente</title>
@section('content')

<div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
    <div class="flex justify-center pt-8 sm:justify-start sm:pt-0">
        @csrf
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
        @endif
    </div>

    <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg">
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <h1>Atualização de Cliente</h1>
                    <form method="post" action="{{ route('clientes.update',$cliente->id) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <div class="form-group">
                            <label for="nome">Nome</label>
                            <input type="text" class="form-control" name="nome" value="{{ $cliente->nome }}" />
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" class="form-control" name="email" value="{{ $cliente->email }}" />
                        </div>
                        <div class=" form-group">
                            <label for="telefone">Telefone</label>
                            <input type="tel" class="form-control" name="telefone" value="{{ $cliente->telefone }}" />
                        </div>
                        <div class=" form-group">
                            <label for="endereco">Endereço</label>
                            <textarea class="form-control" name="endereco">{{ $cliente->endereco }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="endereco">Anotação</label>
                            <textarea class="form-control" name="anotacao">{{ $cliente->anotacao }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Alterar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>


</div>
</div>
@endsection