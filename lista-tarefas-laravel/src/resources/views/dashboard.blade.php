@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight mb-8">Dashboard</h2>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-8 text-gray-900">
                <p class="text-lg">Bem-vindo ao TaskFlow!</p>
                <p class="mt-4 text-gray-600">Utilize o menu acima para navegar entre os módulos do sistema.</p>
                
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('chamados.index') }}" class="group block p-6 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors border border-blue-100">
                        <span class="text-blue-600 font-semibold group-hover:underline">Gerenciar Chamados &rarr;</span>
                        <p class="text-sm text-blue-800 mt-2">Acesse a lista completa de solicitações.</p>
                    </a>
                    <a href="{{ route('categorias.index') }}" class="group block p-6 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors border border-purple-100">
                        <span class="text-purple-600 font-semibold group-hover:underline">Categorias &rarr;</span>
                        <p class="text-sm text-purple-800 mt-2">Configure as categorias de atendimento.</p>
                    </a>
                    <a href="{{ route('tecnicos.index') }}" class="group block p-6 bg-green-50 rounded-lg hover:bg-green-100 transition-colors border border-green-100">
                        <span class="text-green-600 font-semibold group-hover:underline">Técnicos &rarr;</span>
                        <p class="text-sm text-green-800 mt-2">Gerencie a equipe de suporte.</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
