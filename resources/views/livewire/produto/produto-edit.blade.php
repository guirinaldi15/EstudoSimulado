<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Produto</h4>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" wire:model="nome" class="form-control">
                @error('nome')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea wire:model="descricao" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" wire:model="preco" class="form-control">
                @error('preco')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Quantidade em Estoque</label>
                <input type="number" wire:model="quantidade_estoque" class="form-control">
                @error('quantidade_estoque')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Estoque Mínimo</label>
                <input type="number" wire:model="estoque_minimo" class="form-control">
            </div>

            <div class="d-flex gap-2">
                <button wire:click="atualizar" class="btn btn-warning">Atualizar</button>
                <a href="{{ url('/produtos') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </div>
</div>
