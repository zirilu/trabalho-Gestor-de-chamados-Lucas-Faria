@php
$especialidadeOptions = ['redes' => 'Redes', 'infraestrutura' => 'Infraestrutura', 'desenvolvimento' => 'Desenvolvimento', 'suporte' => 'Suporte'];
@endphp

<div class="space-y-8">
    <div>
        <label class="form-label">Nome</label>
        <input name="nome" value="{{ old('nome', $tecnico->nome ?? '') }}" class="form-input py-3 px-4 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        @error('nome') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label">Email</label>
        <input name="email" type="email" value="{{ old('email', $tecnico->email ?? '') }}" class="form-input py-3 px-4 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        @error('email') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label">Especialidade</label>
        <select name="especialidade" class="form-select" required>
            @foreach($especialidadeOptions as $valor => $label)
            <option value="{{ $valor }}"
                @selected(old('especialidade', $tecnico->especialidade ?? '') === $valor)>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('especialidade') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>