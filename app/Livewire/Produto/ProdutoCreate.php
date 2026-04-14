<?php

namespace App\Livewire\Produto;

use Livewire\Component;
use App\Models\Produtos;

class ProdutoCreate extends Component
{
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade_estoque;
    public $estoque_minimo;

    public function salvar()
    {
        $this->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ]);

        Produtos::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade_estoque' => $this->quantidade_estoque,
            'estoque_minimo' => $this->estoque_minimo,
        ]);

        session()->flash('success', 'Produto cadastrado com sucesso.');

        return redirect()->to('/produtos');
    }

    public function render()
    {
        return view('livewire.produtos.produtos-create');
    }
}