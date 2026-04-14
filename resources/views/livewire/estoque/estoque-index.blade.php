<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Gestão de Estoque</h4>
        </div>

        <div class="card-body">

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session()->has('warning'))
                <div class="alert alert-warning">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Produto</label>
                    <select wire:model="produto_id" class="form-select">
                        <option value="">Selecione um produto</option>
                        @foreach ($produtos as $produto)
                            <option value="{{ $produto->id }}">
                                {{ $produto->nome }} | Estoque atual: {{ $produto->quantidade_estoque }}
                            </option>
                        @endforeach
                    </select>
                    @error('produto_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo de movimentação</label>
                    <select wire:model="tipo" class="form-select">
                        <option value="">Selecione</option>
                        <option value="entrada">Entrada</option>
                        <option value="saida">Saída</option>
                    </select>
                    @error('tipo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantidade</label>
                    <input type="number" wire:model="quantidade" class="form-control" min="1">
                    @error('quantidade')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Data da movimentação</label>
                    <input type="date" wire:model="data_movimentacao" class="form-control">
                    @error('data_movimentacao')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button wire:click="salvar" class="btn btn-success">
                    Salvar movimentação
                </button>

                <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                    Voltar
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Histórico de Movimentações</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Produto</th>
                            <th>Usuário</th>
                            <th>Tipo</th>
                            <th>Quantidade</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movimentacoes as $movimentacao)
                            <tr>
                                <td>{{ $movimentacao->id }}</td>
                                <td>{{ $movimentacao->produto->nome ?? 'Produto não encontrado' }}</td>
                                <td>{{ $movimentacao->usuario->name ?? 'Usuário não encontrado' }}</td>
                                <td>
                                    @if ($movimentacao->tipo === 'entrada')
                                        <span class="badge bg-success">Entrada</span>
                                    @else
                                        <span class="badge bg-danger">Saída</span>
                                    @endif
                                </td>
                                <td>{{ $movimentacao->quantidade }}</td>
                                <td>{{ \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Nenhuma movimentação registrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>