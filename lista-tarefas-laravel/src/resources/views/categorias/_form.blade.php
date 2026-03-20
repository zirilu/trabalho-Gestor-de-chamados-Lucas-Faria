<div class="space-y-8">
    <div>
        <label class="form-label">Nome</label>
        <input name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" class="form-input py-3 px-4 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        @error('nome') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label">Cor (opcional)</label>
        <input name="cor" type="text" maxlength="20" value="{{ old('cor', $categoria->cor ?? '') }}" placeholder="Ex: #3b82f6 ou blue" class="form-input py-3 px-4 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        @error('cor') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label">Descrição (opcional)</label>
        <textarea name="descricao" rows="4" class="form-input py-3 px-4 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
        @error('descricao') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>
