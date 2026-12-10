{{--
    Campo "Nível de Acesso" com botões para editar o nível selecionado e criar um novo.
    Parâmetros: $niveisAcesso, $selecionado (id do nível selecionado ou null)
--}}
<label for="nivel_acesso_id" class="block text-sm font-medium text-gray-700 mb-2">
    Nível de Acesso *
</label>
<div class="flex gap-2">
    <select id="nivel_acesso_id"
            name="nivel_acesso_id"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nivel_acesso_id') border-red-500 @enderror"
            required>
        <option value="">Selecione um nível</option>
        @foreach($niveisAcesso as $nivel)
            <option value="{{ $nivel->id }}" {{ $selecionado == $nivel->id ? 'selected' : '' }}>
                {{ $nivel->nome }}
            </option>
        @endforeach
    </select>
    <button type="button" id="btnEditarNivelAcesso" disabled
            class="shrink-0 w-11 flex items-center justify-center border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 hover:border-gray-400 transition-colors duration-200 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent"
            title="Editar nível selecionado" aria-label="Editar nível selecionado">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
    </button>
    <button type="button" id="btnNovoNivelAcesso"
            class="shrink-0 w-11 flex items-center justify-center border border-gray-300 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-400 transition-colors duration-200"
            title="Novo nível de acesso" aria-label="Novo nível de acesso">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
    </button>
</div>
<p id="nivelAcessoAviso" class="mt-1 text-xs text-gray-500 hidden">O nível Administrador tem acesso total e não pode ser editado.</p>
@error('nivel_acesso_id')
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
