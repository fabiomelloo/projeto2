<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprestimo;
use App\Models\Cliente;

class EmprestimoController extends Controller
{

    public function index()
    {
        //$emprestimos = Emprestimo::all();
        $emprestimos = Emprestimo::with('clientes')->get();
        return view('emprestimos/emprestimos', ['emprestimos' => $emprestimos], compact($emprestimos));
    }

    public function create()
    {

        return view('emprestimos/cadastrar_emprestimo');
    }

    public function store(Request $request)
    {
        $emprestimo  = Emprestimo::create($request->all());
        $cliente = Cliente::find($request->id_cliente);
        $emprestimo->clientes()->attach($cliente);
        return redirect()->route('emprestimos.create')->with('success', 'Empréstimo realizado com sucesso');
    }

    public function show(Emprestimo $emprestimo)
    {
        $emprestimoRecuperado = Emprestimo::findOrFail($emprestimo->id);
        return view('emprestimos/show_emprestimo', ['emprestimo' => $emprestimoRecuperado]);
    }

    public function edit(Emprestimo $emprestimo)
    {
        return view('emprestimos/editar_emprestimo', compact('emprestimo'));
    }

    public function update(Request $request, Emprestimo $emprestimo)
    {
        $request->validate([
            'nome' => 'required',
            'telefone' => 'required',
        ]);

        $emprestimo->update($request->all());

        return redirect()->route('emprestimos.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Emprestimo $emprestimo)
    {
        $emprestimo->delete();
        return redirect()->route('emprestimos.index')
            ->with('success', 'Cliente deletado com sucesso!');
    }
}
