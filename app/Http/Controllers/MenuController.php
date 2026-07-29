<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function home() {
        return view('paginas.home', ['titulo' => 'Página Inicial']);
    }

    public function cadastroEvento() {
        return view('paginas.cadastro-evento', ['titulo' => 'Cadastro de Evento']);
    }

    public function cadastroTurmaAluno() {
        return view('paginas.cadastro-turma-aluno', ['titulo' => 'Cadastro de Turma e Aluno']);
    }
}