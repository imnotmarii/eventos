<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'turma_id', 'idade', 'data_nascimento', 'rg_cpf'];

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }
}