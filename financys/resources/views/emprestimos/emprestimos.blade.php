@extends('layouts.app-master')

<title>Cadastro de Empréstimos</title>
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
                        <h1>Lista de Empréstimos</h1>
                        <a class="btn btn-primary btn-lg btn-block" href="{{ route('emprestimos.create') }}">Novo Empréstimo</a>
                    </div>
                    <div class="col-md-8 offset-md-2">
                        @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                        @endif
                        <table class="table table-bordered">
                            <tr>
                                <th>Código</th>
                                <th>valor</th>
                                <th>Nome</th>
                                <th>Parcelas</th>
                                <th width="280px">Action</th>
                            </tr>
                            @foreach ($emprestimos as $emprestimo)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>R$ {{ number_format($emprestimo->valor, 2, ',', '.') }}</td>
                                <td>{{ $emprestimo->clientes[0]->nome }}</td>
                                <td>{{ $emprestimo->parcelas }}</td>
                                <td>
                                    <form action="{{ route('emprestimos.destroy',$emprestimo->id) }}" method="POST">
                                        <a class="btn btn-info" href="{{ route('emprestimos.show',$emprestimo->id) }}">Detalhes</a>
                                        <a class="btn btn-primary" href="{{ route('emprestimos.edit',$emprestimo->id) }}">Editar</a>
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