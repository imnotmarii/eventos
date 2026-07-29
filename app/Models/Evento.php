<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'nome',
        'capacidade',
        'data',
        'local',
        'horario',
    ];

    // Relacionamento com os Alunos (MUITOS PARA MUITOS)
    public function alunos()
    {
        return $this->belongsToMany(Aluno::class, 'aluno_evento', 'evento_id', 'aluno_id')->withTimestamps();
    }
}