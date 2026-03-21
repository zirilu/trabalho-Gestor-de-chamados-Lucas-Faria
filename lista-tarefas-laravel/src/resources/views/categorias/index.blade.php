@extends('layouts.app')

@section('title', 'Categorias')
@section('header', 'Categorias')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="space-y-10">
        <div class="flex justify-between items-center bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h2 class="text-xl font-medium text-gray-900">Gerenciar Categorias</h2>
            <a href="{{ route('categorias.create') }}" class="btn-primary">
                + Nova Categoria
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($categorias as $categoria)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">{{ $categoria->nome }}</h3>
                        @if($categoria->cor)
                            <span class="h-8 w-8 rounded-full border border-gray-200 shadow-sm" style="background-color: {{ $categoria->cor }}" title="Cor: {{ $categoria->cor }}"></span>
                        @endif
                    </div>
                    
                    <p class="text-gray-600 mb-6 h-12 overflow-hidden text-base">{{ $categoria->descricao }}</p>

                    <div class="flex justify-end gap-4 pt-6 border-t border-gray-100 mt-6">
                        <a href="{{ route('categorias.show', $categoria) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium hover:underline">Ver</a>
                        <a href="{{ route('categorias.edit', $categoria) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium hover:underline">Editar</a>

                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" onsubmit="return confirm('Remover esta categoria?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800 text-sm font-medium hover:underline bg-transparent border-none cursor-pointer">Remover</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-white rounded-lg border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <h3 class="mt-4 text-base font-medium text-gray-900">Nenhuma categoria cadastrada</h3>
                <div class="mt-8">
                    <a href="{{ route('categorias.create') }}" class="btn-primary">
                        Criar Categoria
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

