<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    // Exibe a tela de cadastro e a lista de alunos
    public function cadastroTurmaAluno()
    {
        $alunos = Aluno::with('turma')->get();

        return view('alunos.index', compact('alunos'));
    }

    // Salva o novo aluno e atribui a turma
    public function storeAluno(Request $request)
    {
        $request->validate([
            'nome'            => 'required|string|max:255',
            'idade'           => 'required|integer',
            'data_nascimento' => 'required|date',
            'rg_cpf'          => 'required|string|max:255',
            'nome_turma'      => 'required|string|max:255',
        ]);

        // Busca a turma pelo nome digitado. 
        // Se não existir, cria definindo também o campo 'ano' obrigatório!
        $turma = Turma::firstOrCreate(
            ['nome' => trim($request->nome_turma)],
            ['ano'  => date('Y')] // Define o ano atual (ex: 2026) se for criar a turma
        );

        // Cria o registro do aluno com a turma vinculada
        Aluno::create([
            'nome'            => $request->nome,
            'idade'           => $request->idade,
            'data_nascimento' => $request->data_nascimento,
            'rg_cpf'          => $request->rg_cpf,
            'turma_id'        => $turma->id,
        ]);

        return redirect()->back()->with('success', 'Aluno cadastrado e inserido na turma com sucesso!');
    }

    // Exclui o aluno
    public function destroyAluno($id)
    {
        $aluno = Aluno::findOrFail($id);
        $aluno->delete();

        return redirect()->back()->with('success', 'Aluno excluído com sucesso!');
    }
}