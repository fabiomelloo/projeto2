<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'endereco',
        'anotacao'
    ];

    public function emprestimos()
    {
        return $this->belongsToMany(Emprestimo::class, 'emprestimos_clientes', 'emprestimo_id', 'cliente_id');
    }
}
