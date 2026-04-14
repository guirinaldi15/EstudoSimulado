<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Cadastro de Usuário</h4>
                </div>

                <div class="card-body">

                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" wire:model="name" class="form-control">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" wire:model="email" class="form-control">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" wire:model="password" class="form-control">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar Senha</label>
                        <input type="password" wire:model="password_confirmation" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button wire:click="register" class="btn btn-success">
                            Cadastrar
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="/login">Já tem conta? Fazer login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>