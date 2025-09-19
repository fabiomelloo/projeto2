<?php
namespace App\Http\Controllers;

use App\Models\Indicador;
use Illuminate\Http\Request;

class IndicadorController extends Controller
{
    // Listar / Pesquisar
    public function index(Request $request)
    {
        $search = $request->input('search');
        $indicadores = Indicador::when($search, function($query, $search) {
            return $query->where('nome', 'like', "%{$search}%");
        })->paginate(10);

        return view('indicadores.index', compact('indicadores', 'search'));
    }

    // Formulário de cadastro
    public function create()
    {
        return view('indicadores.create');
    }

    // Salvar
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        Indicador::create($request->all());

        return redirect()->route('indicadores.index')->with('success', 'Indicador cadastrado com sucesso!');
    }

    // Formulário de edição
    public function edit(Indicador $indicadores)
    {
        return view('indicadores.edit', compact('indicadores'));
    }

    // Atualizar
    public function update(Request $request, Indicador $indicadores)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $indicadores->update($request->all());

        return redirect()->route('indicadores.index')->with('success', 'Indicador atualizado com sucesso!');
    }

    // Excluir
    public function destroy(Indicador $indicadores)
    {
        $indicadores->delete();

        return redirect()->route('indicadores.index')->with('success', 'Indicador excluído com sucesso!');
    }
}
