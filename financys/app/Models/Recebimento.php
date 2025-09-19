<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recebimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'valor',
        'data_recebimento',
        'anotacao'
    ];


    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public function emprestimo()
    {
        return $this->hasOne(Emprestimo::class);
    }
}
