<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    // 1. Mostrar a lista e fazer a pesquisa
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        if ($pesquisa) {
            // Se digitou algo na busca, filtra pelo nome
            $alunos = Aluno::where('nome', 'like', "%{$pesquisa}%")->get();
        } else {
            // Se não, mostra todos
            $alunos = Aluno::all();
        }

        return view('alunos.index', compact('alunos', 'pesquisa'));
    }

    // 2. Salvar novo aluno no banco
    public function store(Request $request)
    {
        // TRAVA DE SEGURANÇA: Só instrutor pode cadastrar
        if (auth()->user()->tipo !== 'instrutor') {
            abort(403, 'Acesso Negado: Apenas instrutores podem cadastrar alunos.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:alunos,email',
            'telefone' => 'nullable|string',
            'data_nascimento' => 'required|date',
            'curso' => 'required|string',
            'matricula' => 'required|string|unique:alunos,matricula',
        ]);

        Aluno::create($request->all());

        return redirect()->route('alunos.index')->with('success', 'Aluno cadastrado com sucesso!');
    }

    // 3. Atualizar dados do aluno
    public function update(Request $request, Aluno $aluno)
    {
        // Só instrutor pode editar
        if (auth()->user()->tipo !== 'instrutor') {
            abort(403, 'Acesso Negado: Apenas instrutores podem editar alunos.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:alunos,email,' . $aluno->id,
            'telefone' => 'nullable|string',
            'data_nascimento' => 'required|date',
            'curso' => 'required|string',
            'matricula' => 'required|string|unique:alunos,matricula,' . $aluno->id,
        ]);

        $aluno->update($request->all());

        return redirect()->route('alunos.index')->with('success', 'Aluno atualizado com sucesso!');
    }

    // 4. Excluir aluno
    public function destroy(Aluno $aluno)
    {
        // TRAVA DE SEGURANÇA: Só instrutor pode deletar
        if (auth()->user()->tipo !== 'instrutor') {
            abort(403, 'Acesso Negado: Apenas instrutores podem excluir alunos.');
        }

        $aluno->delete();

        return redirect()->route('alunos.index')->with('success', 'Aluno excluído com sucesso!');
    }
}