<?php
namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Listar / Pesquisar
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categorias = Categoria::when($search, function($query, $search) {
            return $query->where('nome', 'like', "%{$search}%");
        })->paginate(10);

        return view('categorias.index', compact('categorias', 'search'));
    }

    // Formulário de cadastro
    public function create()
    {
        return view('categorias.cadastrar');
    }

    // Salvar
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        Categoria::create($request->all());

        return redirect()->route('categorias.index')->with('success', 'Categoria cadastrado com sucesso!');
    }

    // Formulário de edição
    public function edit(Categoria $categorias)
    {
        return view('categorias.edit', compact('categorias'));
    }

    // Atualizar
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $categoria->update($request->all());

        return redirect()->route('categorias.index')->with('success', 'Categorias atualizado com sucesso!');
    }

    // Excluir
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('categoria.index')->with('success', 'Categorias excluído com sucesso!');
    }
}
