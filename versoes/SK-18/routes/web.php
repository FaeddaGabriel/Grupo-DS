<?php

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

//Route do cadastro normal

//Route::get('/Cadastro', function () {
//    return view('Cadastro');
//});
Route::get('/Form', function () {
    return view('Form');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/NavBar', function () {
    return view('NavBar');
});

Route::get('/Loja', function () {
    return view('Loja');
});

Route::get('/Nome','App\Http\Controllers\NomeController@index');

Route::get('/Nome-view','App\Http\Controllers\NomeController@exibirNome');

Route::post('/Nome/inserir','App\Http\Controllers\NomeController@store');

Route::get('/Cadastro','App\Http\Controllers\CadastroController@exibirCadastro');

Route::post('/Cadastro/inserir','App\Http\Controllers\CadastroController@store');