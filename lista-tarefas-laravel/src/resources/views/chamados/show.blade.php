@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex mb-10" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('chamados.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Chamados
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">Chamado #{{ $chamado->id }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                    <div class="flex items-start justify-between">
                        <div class="w-full">
                            <h1 class="text-2xl font-bold text-gray-900 leading-tight">{{ $chamado->titulo }}</h1>
                            <div class="flex items-center gap-2 mt-2 text-sm text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>Aberto em {{ $chamado->data_abertura->format('d/m/Y') }} às {{ $chamado->data_abertura->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Descrição do Problema</h3>
                    <div class="text-gray-700 leading-relaxed bg-blue-50/30 p-6 rounded-lg border border-blue-50/50">
                        {!! nl2br(e($chamado->descricao)) !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Detalhes do Status</h3>
                
                <div class="space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 block mb-1">Status Atual</span>
                        @php
                            $statusConfig = [
                                'aberto' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100'],
                                'em_atendimento' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-100'],
                                'resolvido' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-100'],
                                'fechado' => ['bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-100'],
                            ];
                            $config = $statusConfig[$chamado->status] ?? $statusConfig['aberto'];
                        @endphp
                        <span class="inline-flex w-full justify-center items-center px-4 py-2 rounded-lg text-sm font-medium border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                            {{ ucfirst(str_replace('_', ' ', $chamado->status)) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Prioridade</span>
                            @php
                                $priorityColors = [
                                    'baixa' => 'text-gray-700 bg-gray-100',
                                    'media' => 'text-yellow-700 bg-yellow-50',
                                    'alta' => 'text-orange-700 bg-orange-50',
                                    'critica' => 'text-red-700 bg-red-50',
                                ];
                                $pColor = $priorityColors[$chamado->prioridade] ?? 'text-gray-700 bg-gray-100';
                            @endphp
                            <span class="inline-flex w-full justify-center items-center px-2 py-1.5 rounded-md text-xs font-semibold {{ $pColor }}">
                                {{ ucfirst($chamado->prioridade) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Prazo SLA</span>
                             @if($chamado->categoria && $chamado->categoria->sla_horas)
                                <span class="inline-flex w-full justify-center items-center px-2 py-1.5 rounded-md text-xs font-medium bg-gray-50 text-gray-700 border border-gray-200">
                                    {{ $chamado->categoria->sla_horas }}h
                                </span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technician & Category Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="mb-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Responsável</h3>
                    @if($chamado->tecnico)
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-sm">
                                {{ substr($chamado->tecnico->nome, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $chamado->tecnico->nome }}</p>
                                <p class="text-xs text-gray-500">{{ $chamado->tecnico->email ?? 'Técnico' }}</p>
                            </div>
                        </div>
                    @else
                         <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-sm text-gray-500 italic">Nenhum técnico atribuído</span>
                         </div>
                    @endif
                </div>

                <div class="pt-6 border-t border-gray-100">
                     <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Categoria</h3>
                     <span class="inline-flex items-center gap-1.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        {{ $chamado->categoria->nome ?? 'Geral' }}
                     </span>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Ações</h3>
                <div class="space-y-3">
                    <a href="{{ route('chamados.edit', $chamado) }}" class="btn-primary w-full justify-center text-center block">
                        Editar Chamado
                    </a>
                    
                    <form method="POST" action="{{ route('chamados.destroy', $chamado) }}" onsubmit="return confirm('Tem certeza que deseja remover este chamado? esta ação é irreversível.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-red-600 uppercase tracking-widest hover:bg-red-50 hover:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                            Excluir Chamado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
