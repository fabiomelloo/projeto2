@extends('layouts.app-master')

<title>Cadastro de Cliente</title>
@section('content')

<body class="antialiased">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-center pt-8 sm:justify-start sm:pt-0">
            @php
            $i = 0;
            @endphp
        </div>

        <div class="mt-12 bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg">
            <div class="container mt-12">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <h1>Lista de Demandas</h1>
                        <a class="btn btn-primary btn-lg btn-block" href="{{ route('clientes.create') }}">Nova demanda</a>
                    </div>
                    <div class="col-md-8 offset-md-2">
                        @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                        @endif
                        <table class="table table-bordered">
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Details</th>
                                <th width="280px">Action</th>
                            </tr>
                            @foreach ($clientes as $cliente)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>{{ $cliente->nome }}</td>
                                <td>{{ $cliente->telefone }}</td>
                                <td>
                                    <form action="{{ route('clientes.destroy',$cliente->id) }}" method="POST">
                                        <a class="btn btn-info" href="{{ route('clientes.show',$cliente->id) }}">Detalhes</a>
                                        <a class="btn btn-primary" href="{{ route('clientes.edit',$cliente->id) }}">Editar</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </table>

                    </div>
                </div>
            </div>

        </div>


    </div>
    </div>
    @endsection