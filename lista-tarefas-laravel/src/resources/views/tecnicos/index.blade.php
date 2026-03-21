@extends('layouts.app')

@section('title', 'Técnicos')
@section('header', 'Lista de Técnicos')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="space-y-10">
        <div class="flex justify-between items-center bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h2 class="text-xl font-medium text-gray-900">Gerenciar Técnicos</h2>
            <a href="{{ route('tecnicos.create') }}" class="btn-primary">
                + Novo Técnico
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($tecnicos as $tecnico)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 flex flex-col">
                <div class="p-8 flex-1">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="bg-blue-100 rounded-full h-14 w-14 flex items-center justify-center text-blue-600 font-bold text-2xl uppercase">
                            {{ substr($tecnico->nome, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $tecnico->nome }}</h3>
                            <p class="text-base text-gray-500">{{ $tecnico->especialidade }}</p>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-6 mt-4">
                        <div class="flex items-center text-sm text-gray-600 mb-2">
                            <svg class="h-5 w-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:{{ $tecnico->email }}" class="hover:text-blue-600 text-base">{{ $tecnico->email }}</a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 flex justify-end space-x-4 rounded-b-lg">
                    <a href="{{ route('tecnicos.show', $tecnico) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium hover:underline">Ver</a>
                    <a href="{{ route('tecnicos.edit', $tecnico) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium hover:underline">Editar</a>
                    
                    <form method="POST" action="{{ route('tecnicos.destroy', $tecnico) }}" onsubmit="return confirm('Remover este técnico?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:text-red-800 text-sm font-medium hover:underline bg-transparent border-none cursor-pointer">Remover</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-white rounded-lg border border-dashed border-gray-300">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="mt-4 text-base font-medium text-gray-900">Nenhum técnico cadastrado</h3>
                <div class="mt-8">
                    <a href="{{ route('tecnicos.create') }}" class="btn-primary">
                        Criar Técnico
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
