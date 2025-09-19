@extends('layouts.app-master')

<title>Novo Empréstimo</title>
@section('content')
@push('css')
<link href="{{ url('css/emprestimo.css') }}" rel="stylesheet">
@endpush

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
                    <h1>Novo Empréstimo</h1>
                    <form method="post" action="{{ route('emprestimos.store') }}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <div class="form-group">
                            <label for="nome">Data</label>
                            <input type="date" class="form-control" name="data_emprestimo">
                        </div>
                        <div class="form-group">
                            <label for="nome">Nome</label>
                            <input type="hidden" class="form-control" name="id_cliente" id="id_cliente">
                            <input type="text" class="form-control" name="nome" placeholder="Digite o nome do cliente" autocomplete="off" id="search" />
                            <ul id="opcoes" class="form-control pesquisa campo">
                            </ul>
                        </div>
                        <div class="form-group">
                            <label for="valor">Valor</label>
                            <input class="form-control" name="valor" />
                        </div>
                        <div class="form-group">
                            <label for="valor">Primeiro Vencimento</label>
                            <input class="form-control" name="primeiro_vencimento" type="date" />
                        </div>
                        <div class="form-group">
                            <label for="valor">Dia Vencimento</label>
                            <input class="form-control" name="dia_vencimento" />
                        </div>
                        <div class="form-group">
                            <label for="valor">Parcelas</label>
                            <input class="form-control" name="parcelas" />
                        </div>
                        <div class="form-group">
                            <label for="valor">Taxa de Juros</label>
                            <input class="form-control" name="taxa_juros" />
                        </div>
                        <div class="form-group">
                            <label for="endereco">Anotação</label>
                            <textarea class="form-control" name="anotacao"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        $(document).ready(function() {
            $('#opcoes').on('click', function() {
                $('#opcoes').hide();
            });
        });

        function itemClicado(elemento) {
            // console.log(elemento.firstChild.value);
            $('#search').val(elemento.firstChild.innerHTML);
            $('#id_cliente').val(elemento.firstChild.value);
        }

        $('#opcoes').hide();
        $('#search').on('keyup', function(e) {
            $('#opcoes').html("");
            search();
        });

        function search() {
            console.log("pequisando...");
            var keyword = $('#search').val();

            $.post('{{ route("clientes.pesquisarClientePeloNome") }}', {
                    keyword: keyword,
                    _token: '{{ csrf_token() }}'
                },
                function(data) {
                    table_post_row(data);
                });
        }
        // table row with ajax
        function table_post_row(res) {
            let clientes = JSON.parse(res);
            let htmlView = '';
            if (clientes.length <= 0) {
                htmlView += `<li> Nenhum resultado </li>`;
            } else {
                for (let i = 0; i < clientes.length; i++) {
                    htmlView += `<a href=#` + clientes[i].id + '  style="text-decoration: none" onclick="itemClicado(this)" ><li value=' + clientes[i].id + '>' + clientes[i].nome + ' </li></a>';
                }
            }
            $('#opcoes').html(htmlView);
            $('#opcoes').removeClass("pesquisa");
            $('#opcoes').addClass("depois_pesquisa");
            $('#opcoes').show();
        }
    </script>
</div>
</div>
@endsection