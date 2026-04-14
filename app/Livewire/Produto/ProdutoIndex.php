<?php

namespace App\Livewire\Produto;

use Livewire\Component;
use App\Models\Produtos;

class ProdutoIndex extends Component
{
    public $busca = '';

    public function delete($id)
    {
        $produto = Produtos::find($id);

        if ($produto) {
            $produto->delete();
            session()->flash('success', 'Produto excluído com sucesso.');
        } else {
            session()->flash('error', 'Produto não encontrado.');
        }
    }

    public function render()
    {
        $produtos = Produtos::where('nome', 'like', '%' . $this->busca . '%')
            ->orderBy('nome', 'asc')
            ->get();

        return view('livewire.produto.produto-index', [
            'produtos' => $produtos
        ]);
    }
}