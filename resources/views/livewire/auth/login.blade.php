<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Login</h4>
                </div>

                <div class="card-body">

                    @if (session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" wire:model="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" wire:model="password" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button wire:click="login" class="btn btn-primary">
                            Entrar
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="/register">Criar conta</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>