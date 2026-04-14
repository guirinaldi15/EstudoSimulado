<?php

namespace App\Livewire\Estoque;

use Livewire\Component;
use App\Models\Produtos;
use App\Models\Movimentacoes;
use Illuminate\Support\Facades\Auth;

class EstoqueIndex extends Component
{
    public $produto_id = '';
    public $tipo = '';
    public $quantidade = '';
    public $data_movimentacao = '';
    public $alertaEstoque = '';

    protected $rules = [
        'produto_id' => 'required|exists:produtos,id',
        'tipo' => 'required|in:entrada,saida',
        'quantidade' => 'required|integer|min:1',
        'data_movimentacao' => 'required|date',
    ];

    protected $messages = [
        'produto_id.required' => 'Selecione um produto.',
        'produto_id.exists' => 'Produto inválido.',
        'tipo.required' => 'Selecione o tipo de movimentação.',
        'tipo.in' => 'O tipo deve ser entrada ou saída.',
        'quantidade.required' => 'Informe a quantidade.',
        'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
        'quantidade.min' => 'A quantidade deve ser maior que zero.',
        'data_movimentacao.required' => 'Informe a data da movimentação.',
        'data_movimentacao.date' => 'Informe uma data válida.',
    ];

    public function mount()
    {
        $this->data_movimentacao = date('Y-m-d');
    }

    public function salvar()
    {
        $this->validate();

        $produto = Produtos::findOrFail($this->produto_id);

        if ($this->tipo === 'saida' && $this->quantidade > $produto->quantidade_estoque) {
            session()->flash('error', 'A quantidade de saída é maior que o estoque disponível.');
            return;
        }

        if ($this->tipo === 'entrada') {
            $produto->quantidade_estoque += (int) $this->quantidade;
        } else {
            $produto->quantidade_estoque -= (int) $this->quantidade;
        }

        $produto->save();

        Movimentacoes::create([
            'produto_id' => $produto->id,
            'user_id' => 1,//Auth::id(),
            'tipo' => $this->tipo,
            'quantidade' => $this->quantidade,
            'data_movimentacao' => $this->data_movimentacao,
        ]);

        if ($produto->quantidade_estoque < $produto->estoque_minimo) {
            session()->flash('warning', 'Atenção: o estoque do produto "' . $produto->nome . '" ficou abaixo do mínimo.');
        } else {
            session()->flash('success', 'Movimentação registrada com sucesso.');
        }

        $this->reset(['produto_id', 'tipo', 'quantidade']);
        $this->data_movimentacao = date('Y-m-d');
    }

    public function render()
    {
        $produtos = Produtos::orderBy('nome', 'asc')->get();

        $movimentacoes = Movimentacoes::with(['produto', 'usuario'])
            ->orderBy('data_movimentacao', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.estoque.estoque-index', [
            'produtos' => $produtos,
            'movimentacoes' => $movimentacoes,
        ]);
    }
}