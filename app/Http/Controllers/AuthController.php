<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    // Tela principal de Turmas e Alunos
    public function cadastroTurmaAluno()
    {
        // Garante que a Turma A e a Turma B existam no banco
        Turma::firstOrCreate(['nome' => 'Turma A']);
        Turma::firstOrCreate(['nome' => 'Turma B']);

        // Busca as turmas e os alunos cadastrados com o relacionamento da turma
        $turmas = Turma::all();
        $alunos = Aluno::with('turma')->get();

        return view('alunos.index', compact('turmas', 'alunos'));
    }

    // Salva o novo aluno
    public function storeAluno(Request $request)
    {
        $request->validate([
            'nome'            => 'required|string|max:255',
            'idade'           => 'required|integer',
            'data_nascimento' => 'required|date',
            'rg_cpf'          => 'required|string|max:255',
            'turma_id'        => 'required|exists:turmas,id',
        ]);

        Aluno::create([
            'nome'            => $request->nome,
            'idade'           => $request->idade,
            'data_nascimento' => $request->data_nascimento,
            'rg_cpf'          => $request->rg_cpf,
            'turma_id'        => $request->turma_id,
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