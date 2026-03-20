@extends('layouts.app')
@section('title', 'Editar Categoria')
@section('header', 'Categorias')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-8 sm:p-10 bg-white border-b border-gray-200">
            <h2 class="text-2xl font-semibold text-gray-800 mb-8">Editar Categoria</h2>

            <form method="POST" action="{{ route('categorias.update', $categoria) }}" class="space-y-8">
                @csrf
                @method('PUT')
                @include('categorias._form', ['categoria' => $categoria])
                
                <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-100 mt-8">
                    <a href="{{ route('categorias.index') }}" class="btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-primary">
                        Atualizar Categoria
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
