<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{

    public function index()
    {
        $clientes = Cliente::all();
        
        return view('clientes/clientes', ['clientes' => isset($clientes) ?  $clientes : []]);

    }

    public function create()
    {
        return view('clientes/cadastrar_cliente');
    }

    public function store(Request $request)
    {
        Cliente::create($request->all());
        return redirect()->route('clientes.create')->with('success', 'Cliente cadastrado com sucesso');
    }

    public function show(Cliente $cliente)
    {
        $clienteRecuperado = Cliente::findOrFail($cliente->id);
        return view('clientes/show_cliente', ['cliente' => $clienteRecuperado]);
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes/editar_cliente', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nome' => 'required',
            'telefone' => 'required',
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente deletado com sucesso!');
    }

    // métodos de API
    public function pesquisarClientePeloNome(Request $request)
    {

        if ($request->ajax()) {
            $clientes = Cliente::all();
            if ($request->keyword != '') {
                $clientes = Cliente::where('nome', 'LIKE', '%' . $request->keyword . '%')->get();
            }
            // return response()->json([
            //     'clientes' => $clientes
            // ]);

            echo json_encode($clientes);
        }
    }
}
