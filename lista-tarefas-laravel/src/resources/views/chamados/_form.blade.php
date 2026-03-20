<div class="space-y-6">
    <!-- Informações Principais -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <!-- Título -->
            <div class="sm:col-span-4">
                <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                    Título do Chamado
                </label>
                <div class="relative rounded-md shadow-sm">
                    <input type="text" name="titulo" id="titulo" 
                           value="{{ old('titulo', $chamado->titulo ?? '') }}" 
                           class="block w-full rounded-md border-gray-300 pl-3 pr-10 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150 py-2.5"
                           placeholder="Ex: Computador não liga" required>
                </div>
                @error('titulo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
    
            <!-- Categoria -->
            <div class="sm:col-span-2">
                <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Categoria
                </label>
                <select name="categoria_id" id="categoria_id" 
                        class="block w-full rounded-md border-gray-300 py-2.5 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150" required>
                    <option value="">Selecione...</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ old('categoria_id', $chamado->categoria_id ?? '') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
    
            <!-- Descrição -->
            <div class="sm:col-span-6">
                <label for="descricao" class="block text-sm font-medium text-gray-700 mb-1">
                    Descrição Detalhada
                </label>
                <div class="mt-1">
                    <textarea name="descricao" id="descricao" rows="5" 
                              class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150 py-2.5"
                              placeholder="Descreva o problema com o máximo de detalhes possível..." required>{{ old('descricao', $chamado->descricao ?? '') }}</textarea>
                </div>
                <p class="mt-2 text-sm text-gray-500">Forneça detalhes que ajudem no diagnóstico rápido do problema.</p>
                @error('descricao')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
             <!-- Prioridade -->
             <div class="sm:col-span-2">
                <label for="prioridade" class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                <div class="relative">
                    <select name="prioridade" id="prioridade" class="block w-full rounded-md border-gray-300 py-2.5 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150" required>
                        <option value="baixa" {{ old('prioridade', $chamado->prioridade ?? '') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('prioridade', $chamado->prioridade ?? 'media') == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('prioridade', $chamado->prioridade ?? '') == 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="critica" {{ old('prioridade', $chamado->prioridade ?? '') == 'critica' ? 'selected' : '' }}>Crítica</option>
                    </select>
                </div>
                @error('prioridade')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Área Técnica -->
    <div class="bg-blue-50 p-6 rounded-lg border border-blue-100">
        <div class="flex items-center mb-4">
            <h3 class="text-lg font-semibold text-blue-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Área Técnica
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <!-- Status -->
            <div class="sm:col-span-3">
                <label for="status" class="block text-sm font-medium text-blue-900 mb-1">Status</label>
                <select name="status" id="status" class="block w-full rounded-md border-blue-200 py-2.5 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150 bg-white text-gray-900">
                    <option value="aberto" {{ old('status', $chamado->status ?? 'aberto') == 'aberto' ? 'selected' : '' }}>Aberto</option>
                    <option value="em_atendimento" {{ old('status', $chamado->status ?? '') == 'em_atendimento' ? 'selected' : '' }}>Em Atendimento</option>
                    <option value="resolvido" {{ old('status', $chamado->status ?? '') == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                    <option value="fechado" {{ old('status', $chamado->status ?? '') == 'fechado' ? 'selected' : '' }}>Fechado</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Técnico -->
            <div class="sm:col-span-3">
                <label for="tecnico_id" class="block text-sm font-medium text-blue-900 mb-1">Técnico Responsável</label>
                <select name="tecnico_id" id="tecnico_id" class="block w-full rounded-md border-blue-200 py-2.5 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm transition ease-in-out duration-150 bg-white text-gray-900">
                    <option value="">-- Não atribuído --</option>
                    @foreach($tecnicos as $tecnico)
                        <option value="{{ $tecnico->id }}" {{ old('tecnico_id', $chamado->tecnico_id ?? '') == $tecnico->id ? 'selected' : '' }}>
                            {{ $tecnico->nome }}
                        </option>
                    @endforeach
                </select>
                @error('tecnico_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>
