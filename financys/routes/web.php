<?php

use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\IndicadorController;
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::post('/login', function () {
//     return view('area_trabalho');
// });

// Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes');
// Route::get('/clientes/criar', [ClienteController::class, 'create'])->name('criar');



Route::group(['middleware' => ['web']], function () {

    Route::group(['middleware' => ['auth']], function () {
        Route::get('/logout', [LogoutController::class, 'perform'])->name('logout.perform');

        Route::get('/cadastrar_cliente', [ClienteController::class, 'create'])->name('clientes.create');
        Route::post('/clientes_store', [ClienteController::class, 'store'])->name('clientes.store');
        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
        Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.show');
        Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
        Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
        Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

        Route::post('/pesquisarClientePeloNome', [ClienteController::class, 'pesquisarClientePeloNome'])->name('clientes.pesquisarClientePeloNome');


        Route::get('/emprestimos', [EmprestimoController::class, 'index'])->name('emprestimos.index');
        Route::get('/emprestimos_novo', [EmprestimoController::class, 'create'])->name('emprestimos.create');
        Route::post('/emprestimos_store', [EmprestimoController::class, 'store'])->name('emprestimos.store');

        Route::get('/emprestimos/{emprestimo}', [EmprestimoController::class, 'show'])->name('emprestimos.show');
        Route::get('/emprestimos/{emprestimo}/edit', [EmprestimoController::class, 'edit'])->name('emprestimos.edit');
        Route::put('/emprestimos/{emprestimo}', [EmprestimoController::class, 'update'])->name('emprestimos.update');
        Route::delete('/emprestimos/{emprestimo}', [EmprestimoController::class, 'destroy'])->name('emprestimos.destroy');




        Route::resource('indicadores', IndicadorController::class);
        Route::resource('categorias', CategoriaController::class);
    });

    // routes that require user to be authenticated
    Route::get('/', [HomeController::class, 'index'])->name('home.index');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
    Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::get('/login', [LoginController::class, 'show'])->name('login.show');
    Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
});
