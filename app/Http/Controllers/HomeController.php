<?php
use App\Models\Evento;
use App\Models\Turma;
use App\Models\Aluno;

Route::get('/', function () {
    $totalEventos = Evento::count();
    $totalTurmas = Turma::count();
    $totalAlunos = Aluno::count();
    
    // Pega os eventos com contagem de alunos para o gráfico
    $eventos = Evento::withCount('alunos')->get();

    return view('home', compact('totalEventos', 'totalTurmas', 'totalAlunos', 'eventos'));
})->name('home');