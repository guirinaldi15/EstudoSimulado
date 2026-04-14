<?php

namespace App\Livewire\Produto;

use Livewire\Component;
use App\Models\Produtos;

class ProdutoEdit extends Component
{
    public $produtoId;
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade_estoque;
    public $estoque_minimo;

    public function mount($id)
    {
        $produto = Produtos::findOrFail($id);

        $this->produtoId = $produto->id;
        $this->nome = $produto->nome;
        $this->descricao = $produto->descricao;
        $this->preco = $produto->preco;
        $this->quantidade_estoque = $produto->quantidade_estoque;
        $this->estoque_minimo = $produto->estoque_minimo;
    }

    public function atualizar()
    {
        $this->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ]);

        $produto = Produtos::findOrFail($this->produtoId);

        $produto->update([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade_estoque' => $this->quantidade_estoque,
            'estoque_minimo' => $this->estoque_minimo,
        ]);

        session()->flash('success', 'Produto atualizado com sucesso.');

        return redirect()->to('/produtos');
    }

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}