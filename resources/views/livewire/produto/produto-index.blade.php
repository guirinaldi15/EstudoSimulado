<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Lista de Produtos</h4>
            <a href="{{ url('/produtos/create') }}" class="btn btn-success btn-sm">Novo Produto</a>
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Buscar produto" wire:model="busca">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Estoque mínimo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produtos as $produto)
                            <tr>
                                <td>{{ $produto->id }}</td>
                                <td>{{ $produto->nome }}</td>
                                <td>{{ $produto->descricao }}</td>
                                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                                <td>{{ $produto->quantidade_estoque }}</td>
                                <td>{{ $produto->estoque_minimo }}</td>
                                <td>
                                    <a href="{{ url('/produtos/edit/' . $produto->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <button wire:click="delete({{ $produto->id }})" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Deseja excluir este produto?')">
                                        Excluir
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Nenhum produto encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
