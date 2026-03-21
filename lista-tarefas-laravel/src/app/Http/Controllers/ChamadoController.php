<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use App\Models\Categoria;
use App\Models\Tecnico;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Chamado::with(['tecnico', 'categoria']);

        if ($request->has('prioridade') && $request->prioridade !== '') {
            $query->where('prioridade', $request->prioridade);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $chamados = $query->orderByRaw("FIELD(prioridade, 'alta', 'media', 'baixa')")
            ->latest('data_abertura')
            ->paginate(10);
        return view('chamados.index', compact('chamados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        $tecnicos = Tecnico::all();
        return view('chamados.create', compact('categorias', 'tecnicos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:80'],
            'descricao' => ['nullable', 'string'],
            'prioridade' => ['required', 'in:baixa,media,alta'],
            'status' => ['required', 'in:aberto,em_atendimento,resolvido,fechado'],
            'tecnico_id' => ['nullable', 'exists:tecnicos,id'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        Chamado::create($dados);

        return redirect()->route('chamados.index')->with('ok', 'Chamado criado!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chamado $chamado)
    {
        return view('chamados.show', compact('chamado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chamado $chamado)
    {
        $categorias = Categoria::all();
        $tecnicos = Tecnico::all();
        return view('chamados.edit', compact('chamado', 'categorias', 'tecnicos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chamado $chamado)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:80'],
            'descricao' => ['nullable', 'string'],
            'prioridade' => ['required', 'in:baixa,media,alta'],
            'status' => ['required', 'in:aberto,em_atendimento,resolvido,fechado'],
            'tecnico_id' => ['nullable', 'exists:tecnicos,id'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        // Regra de negócio: Permitir fechar apenas se o status for "resolvido"
        if ($request->input('status') === 'fechado' && $chamado->status !== 'resolvido') {
            return back()->withErrors(['status' => 'Não é possível fechar um chamado que não esteja com status "resolvido".'])->withInput();
        }

        $chamado->update($dados);

        return redirect()->route('chamados.index')->with('ok', 'Chamado atualizado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chamado $chamado)
    {
        $chamado->delete();
        return redirect()->route('chamados.index')->with('ok', 'Chamado removido!');
    }
}
