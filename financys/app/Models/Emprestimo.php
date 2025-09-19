<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;

    protected $fillable = [
        'valor',
        'parcelas',
        'taxa_juros',
        'data_vencimento',
        'primeiro_vencimento',
        'dia_vencimento',
    ];


    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'emprestimos_clientes', 'cliente_id', 'emprestimo_id');
    }

    public function recebimentos(){
        return $this->hasMany(Recebimento::class);
    }
}
