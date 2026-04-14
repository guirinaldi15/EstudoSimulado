<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Estoque\EstoqueIndex;

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/produtos', ProdutoIndex::class)->name('produtos.index');
    Route::get('/produtos/create', ProdutoCreate::class)->name('produtos.create');
    Route::get('/produtos/edit/{id}', ProdutoEdit::class)->name('produtos.edit');

    Route::get('/estoque', EstoqueIndex::class)->name('estoque.index');

    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});