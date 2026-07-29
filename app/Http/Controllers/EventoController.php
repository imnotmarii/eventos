<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Turma;
use App\Models\Aluno;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with('alunos.turma')->get();
        $turmas = Turma::all();
        $alunos = Aluno::with('turma')->get();

        return view('eventos.index', compact('eventos', 'turmas', 'alunos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'       => 'required|string|max:255',
            'capacidade' => 'required|integer',
            'data'       => 'required|date',
            'local'      => 'required|string|max:255',
            'horario'    => 'required',
        ]);

        Evento::create([
            'nome'       => $request->nome,
            'capacidade' => $request->capacidade,
            'data'       => $request->data,
            'local'      => $request->local,
            'horario'    => $request->horario,
        ]);

        return redirect()->route('eventos.index')->with('success', 'Evento cadastrado com sucesso!');
    }

    // Método principal de vinculação
    public function vincularAlunos(Request $request, $id)
    {
        $evento = Evento::findOrFail($id);

        // Se selecionou uma turma inteira
        if ($request->filled('turma_id')) {
            $alunosDaTurma = Aluno::where('turma_id', $request->turma_id)->pluck('id');
            $evento->alunos()->syncWithoutDetaching($alunosDaTurma);
        }

        // Se selecionou um aluno individual
        if ($request->filled('aluno_id')) {
            $evento->alunos()->syncWithoutDetaching([$request->aluno_id]);
        }

        return redirect()->route('eventos.index')->with('success', 'Vínculo realizado com sucesso!');
    }

    // Alias para manter compatibilidade
    public function vincular(Request $request, $id)
    {
        return $this->vincularAlunos($request, $id);
    }

    public function relatorio($id)
    {
        $evento = Evento::with('alunos')->findOrFail($id);
        $turmas = Turma::all();

        return view('eventos.relatorio', compact('evento', 'turmas'));
    }

    public function destroy($id)
    {
        $evento = Evento::findOrFail($id);
        $evento->delete();

        return redirect()->route('eventos.index')->with('success', 'Evento excluído com sucesso!');
    }
}