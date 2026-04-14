@extends('components.layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-4">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-muted">
            Bem-vindo, {{ auth()->user()->name }}
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Produtos</h5>
                    <p>Gerenciar produtos</p>
                    <a href="{{ route('produtos.index') }}" class="btn btn-primary">
                        Acessar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Estoque</h5>
                    <p>Controlar estoque</p>
                    <a href="{{ route('estoque.index') }}" class="btn btn-success">
                        Acessar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Usuários</h5>
                    <p>Cadastrar usuários</p>
                    <a href="{{ route('register') }}" class="btn btn-warning">
                        Acessar
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>

</div>
@endsection