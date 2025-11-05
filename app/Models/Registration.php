<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome_completo',
        'cpf',
        'telefone',
        'numero_pis',
        'nome_departamento',
    ];
}
