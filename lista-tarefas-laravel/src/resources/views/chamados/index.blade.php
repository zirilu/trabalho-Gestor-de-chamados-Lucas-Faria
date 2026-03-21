@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-10 gap-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Chamados</h1>
            <p class="text-gray-500 mt-1">Gerencie e acompanhe as solicitações de suporte.</p>
        </div>
        <a href="{{ route('chamados.create') }}" class="btn-primary shadow-lg shadow-blue-500/20 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Novo Chamado
        </a>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-shadow">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total de Chamados</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $chamados->total() }}</p>
            </div>
            <div class="p-3 bg-blue-50 rounded-full text-blue-600 group-hover:bg-blue-100 transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('chamados.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="search" class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Buscar</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" id="search" placeholder="Buscar por título, ID..." value="{{ request('search') }}" class="form-input w-full pl-10 py-2.5 bg-gray-50 border-gray-200 focus:bg-white text-sm">
                </div>
            </div>
            
            <div class="md:col-span-3">
                <label for="status" class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Status</label>
                <select name="status" id="status" class="form-select w-full py-2.5 bg-gray-50 border-gray-200 focus:bg-white text-sm text-gray-700">
                    <option value="">Todos os status</option>
                    <option value="aberto" {{ request('status') == 'aberto' ? 'selected' : '' }}>Aberto</option>
                    <option value="em_atendimento" {{ request('status') == 'em_atendimento' ? 'selected' : '' }}>Em Atendimento</option>
                    <option value="resolvido" {{ request('status') == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                    <option value="fechado" {{ request('status') == 'fechado' ? 'selected' : '' }}>Fechado</option>
                </select>
            </div>
            
            <div class="md:col-span-2">
                <label for="prioridade" class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Prioridade</label>
                <select name="prioridade" id="prioridade" class="form-select w-full py-2.5 bg-gray-50 border-gray-200 focus:bg-white text-sm text-gray-700">
                    <option value="">Todas</option>
                    <option value="baixa" {{ request('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                    <option value="media" {{ request('prioridade') == 'media' ? 'selected' : '' }}>Média</option>
                    <option value="alta" {{ request('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
                    <option value="critica" {{ request('prioridade') == 'critica' ? 'selected' : '' }}>Crítica</option>
                </select>
            </div>
            
            <div class="md:col-span-2 flex gap-2">
                 <button type="submit" class="btn-primary w-full justify-center py-2.5 text-sm">
                    Filtrar
                </button>
                <a href="{{ route('chamados.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 border border-gray-200 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors w-auto" title="Limpar Filtros">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            </div>
        </form>
    </div>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Chamado</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Categoria</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Prioridade</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Técnico</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($chamados as $chamado)
                        <tr class="group hover:bg-gray-50/80 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                        <a href="{{ route('chamados.show', $chamado) }}">
                                            {{ $chamado->titulo }}
                                        </a>
                                    </span>
                                    <span class="text-xs text-gray-500">#{{ $chamado->id }} • {{ $chamado->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $chamado->categoria->nome ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusConfig = [
                                        'aberto' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100'],
                                        'em_atendimento' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-100'],
                                        'resolvido' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-100'],
                                        'fechado' => ['bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-100'],
                                    ];
                                    $config = $statusConfig[$chamado->status] ?? $statusConfig['aberto'];
                                @endphp
                                <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-medium rounded-full border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                                    {{ ucfirst(str_replace('_', ' ', $chamado->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $priorityLabel = [
                                        'baixa' => 'text-gray-600',
                                        'media' => 'text-yellow-600',
                                        'alta' => 'text-orange-600',
                                        'critica' => 'text-red-600 font-bold',
                                    ];
                                    $pLabel = $priorityLabel[$chamado->prioridade] ?? 'text-gray-600';
                                @endphp
                                <span class="text-sm {{ $pLabel }}">{{ ucfirst($chamado->prioridade) }}</span>
                            </td>
                             <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($chamado->tecnico)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600 uppercase">
                                            {{ substr($chamado->tecnico->nome, 0, 2) }}
                                        </div>
                                        <span class="truncate max-w-[100px]">{{ $chamado->tecnico->nome }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">--</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('chamados.show', $chamado) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Visualizar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('chamados.edit', $chamado) }}" class="text-gray-400 hover:text-indigo-600 transition-colors" title="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h4.5M16 3h5v5M16 3l5 5M19.098 8.196l-3.235 3.235 5.56 5.56 3.235-3.235L19.098 8.196z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.9 14.1l-6.8 6.8c-1.3 1.3-3.4 1.3-4.7 0l2.6-2.6 4.7 4.7 2.6-2.6-4.7-4.7 2.6-2.6 6.8 6.8c1.3-1.3 1.3-3.4 0-4.7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="text-lg font-medium text-gray-900">Nenhum chamado encontrado</p>
                                    <p class="mt-1 text-sm text-gray-500">Tente ajustar os filtros ou crie um novo chamado.</p>
                                    <div class="mt-6">
                                         <a href="{{ route('chamados.create') }}" class="btn-primary shadow-lg shadow-blue-500/20 inline-flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            Criar Chamado
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-sm text-gray-500">
            {{ $chamados->links() }}
        </div>
    </div>
</div>
@endsection

