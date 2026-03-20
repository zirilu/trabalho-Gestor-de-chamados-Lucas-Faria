@extends('layouts.app')
@section('title', 'Editar Técnico')
@section('header', 'Lista de Técnicos')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-8 sm:p-10 bg-white border-b border-gray-200">
            <h2 class="text-2xl font-semibold text-gray-800 mb-8">Editar Técnico</h2>

            <form method="POST" action="{{ route('tecnicos.update', $tecnico) }}" class="space-y-8">
                @csrf
                @method('PUT')
                @include('tecnicos._form', ['tecnico' => $tecnico])
                
                <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-100 mt-8">
                    <a href="{{ route('tecnicos.index') }}" class="btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-primary">
                        Atualizar Técnico
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection