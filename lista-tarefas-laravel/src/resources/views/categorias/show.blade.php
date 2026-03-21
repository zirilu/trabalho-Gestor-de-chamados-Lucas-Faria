@extends('layouts.app')
@section('title', 'Detalhes da Categoria')
@section('header', 'Categorias')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
        <div class="p-8 sm:p-10">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $categoria->nome }}</h1>
                    @if($categoria->descricao)
                    <p class="text-gray-600 text-lg mb-4">{{ $categoria->descricao }}</p>
                    @endif
                    <div class="flex items-center space-x-2">
                        @if($categoria->cor)
                        <span class="inline-block w-6 h-6 rounded-full border border-gray-200" style="background-color: {{ $categoria->cor }}"></span>
                        <span class="text-gray-500 font-mono text-sm">{{ $categoria->cor }}</span>
                        @else
                        <span class="text-gray-400 italic text-sm">Sem cor definida</span>
                        @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('categorias.edit', $categoria) }}" class="btn-secondary text-sm">Editar</a>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-8">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Chamados nesta Categoria</h3>
                <div class="space-y-4">
                    @forelse($categoria->chamados as $chamado)
                    <div class="border border-gray-200 rounded-lg p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-center">
                            <h4 class="text-base font-semibold text-gray-900">
                                <a href="{{ route('chamados.show', $chamado) }}" class="hover:text-blue-600">
                                    {{ $chamado->titulo }}
                                </a>
                            </h4>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                {{ str_replace('_', ' ', $chamado->status) }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-500 mt-1">
                            Prioridade: <span class="capitalize">{{ $chamado->prioridade }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 italic">Nenhum chamado nesta categoria.</p>
                    @endforelse
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('categorias.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">&larr; Voltar para a lista</a>
            </div>
        </div>
    </div>
</div>
@endsection
