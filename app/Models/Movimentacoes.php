<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimentacoes extends Model
{
    protected $table = 'movimentacoes';

    protected $fillable = [
        'produto_id',
        'user_id',
        'tipo',
        'quantidade',
        'data_movimentacao',
    ];

    public function produto()
    {
        return $this->belongsTo(Produtos::class, 'produto_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}