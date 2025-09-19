@extends('layouts.app-master')

<title>Novo Recebimento</title>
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
                    <h1>Nova Categoria</h1>
                    <form method="post" action="{{ route('categorias.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="nome" class="form-label">Nome da Categoria</label>
                            <input type="text" name="nome" id="nome" class="form-control" required value="{{ old('nome') }}">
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