@extends('layouts.app-master')

<title>Cadastro de Cliente</title>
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
                    <h1>Cadastro de demanda</h1>
                    <form method="post" action="{{ route('clientes.create') }}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <div class="mb-3">
                            <label for="data_solicitacao" class="form-label">Data da Solicitação</label>
                            <input type="date" name="data_solicitacao" id="data_solicitacao"
                                class="form-control" value="{{ old('data_solicitacao') }}" required>
                        </div>
                        <!-- Demanda -->
                        <div class="mb-3">
                            <label for="demanda" class="form-label">Demanda</label>
                            <textarea name="demanda" id="demanda"
                               class="form-control" value="{{ old('demanda') }}" required>
                            </textarea>                           
                        </div>
                        <div class="form-group">
                            <label for="email">Responsável</label>
                            <input type="email" class="form-control" name="email" placeholder="Responsável pelo atendimento">
                        </div>
                        <div class="form-group">
                            <label for="indicador">Telefone</label>
                            <input type="tel" class="form-control" name="indicador" placeholder="Digite o telefone do cliente">
                        </div>
                        <div class="form-group">
                            <label for="endereco">Endereço</label>
                            <textarea class="form-control" name="endereco"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="endereco">Observação</label>
                            <textarea class="form-control" name="anotacao"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>


</div>
</div>
@endsection