<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Turma;
use App\Models\Aluno;

class ImportacaoController extends Controller
{
    public function index()
    {
        return view('importacao.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'arquivo' => 'required|file',
        ]);

        $arquivo = $request->file('arquivo');
        $conteudo = file_get_contents($arquivo->getRealPath());
        $dados = json_decode($conteudo, true);

        if (!$dados) {
            return redirect()->back()->with('error', 'Formato de arquivo JSON inválido!');
        }

        foreach ($dados as $item) {
            $nomeTurma = $item['turma'] ?? $item['nome_turma'] ?? 'Turma Importada';
            $nomeAluno = $item['aluno'] ?? $item['nome'] ?? $item['nome_aluno'] ?? null;
            $anoTurma  = $item['ano'] ?? date('Y');
            $idadeAluno = $item['idade'] ?? 0;
            $dataNascimento = $item['data_nascimento'] ?? $item['nascimento'] ?? '2000-01-01';
            
            // Pega o RG/CPF do JSON ou usa '000.000.000-00' como padrão
            $rgCpf = $item['rg_cpf'] ?? $item['cpf'] ?? $item['rg'] ?? '000.000.000-00';

            if ($nomeAluno) {
                $turma = Turma::firstOrCreate(
                    ['nome' => $nomeTurma],
                    ['ano'  => $anoTurma]
                );

                Aluno::firstOrCreate(
                    ['nome' => $nomeAluno, 'turma_id' => $turma->id],
                    [
                        'idade'           => $idadeAluno,
                        'data_nascimento' => $dataNascimento,
                        'rg_cpf'          => $rgCpf,
                    ]
                );
            }
        }

        return redirect()->route('cadastro.turma.aluno')->with('success', 'Dados unificados e importados com sucesso!');
    }
}