@extends('layouts.app')
@section('title', 'Detalhes do Técnico')
@section('header', 'Detalhes do Técnico')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex mb-10" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('tecnicos.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Técnicos
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">#{{ $tecnico->id }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
        <div class="p-8 sm:p-10">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $tecnico->nome }}</h1>
                    <div class="flex items-center text-gray-500 space-x-4">
                        <span class="flex items-center">
                            <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            {{ $tecnico->email }}
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium capitalize">
                            {{ $tecnico->especialidade }}
                        </span>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn-secondary text-sm">Editar</a>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-8">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Chamados Atribuídos</h3>
                <div class="space-y-4">
                    @forelse($tecnico->chamados as $chamado)
                    <div class="border border-gray-200 rounded-lg p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-base font-semibold text-gray-900 mb-1">
                                    <a href="{{ route('chamados.show', $chamado) }}" class="hover:text-blue-600">
                                        {{ $chamado->titulo }}
                                    </a>
                                </h4>
                                <div class="text-sm text-gray-500 space-x-2">
                                    <span>{{ $chamado->categoria->nome }}</span>
                                    <span>&bull;</span>
                                    <span class="capitalize">{{ $chamado->prioridade }}</span>
                                </div>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                {{ str_replace('_', ' ', $chamado->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 italic">Nenhum chamado atribuído a este técnico.</p>
                    @endforelse
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('tecnicos.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">&larr; Voltar para a lista</a>
            </div>
        </div>
    </div>
</div>
@endsection
    </div>
</div>
@endsection