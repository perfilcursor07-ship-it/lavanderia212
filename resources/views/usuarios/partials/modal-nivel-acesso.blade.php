{{--
    Modal para criar um nível de acesso personalizado.
    Uso: incluir no formulário de usuário e ter um <select id="nivel_acesso_id">.
--}}
@php
    $modulosNivel = \App\Models\NivelAcesso::MODULOS;
@endphp

<div id="modalNivelAcesso" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modalNivelAcessoTitulo">
    <div class="absolute inset-0 bg-gray-900/50" data-fechar-modal-nivel></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-2xl bg-white rounded-xl shadow-xl flex flex-col max-h-[90vh]">
            <!-- Cabeçalho -->
            <div class="flex items-start justify-between px-6 py-4 border-b border-gray-200">
                <div>
                    <h2 id="modalNivelAcessoTitulo" class="text-lg font-semibold text-gray-900">Novo nível de acesso</h2>
                    <p class="text-sm text-gray-500">Escolha os módulos que esse nível vai acessar</p>
                </div>
                <button type="button" class="p-1 text-gray-400 hover:text-gray-600 rounded-lg" data-fechar-modal-nivel title="Fechar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Corpo -->
            <div class="px-6 py-4 space-y-5 overflow-y-auto">
                <div id="nivelAcessoErros" class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nivel_nome" class="block text-sm font-medium text-gray-700 mb-2">Nome do nível *</label>
                        <input type="text" id="nivel_nome" maxlength="50" placeholder="Ex.: Recepção"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="nivel_descricao" class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                        <input type="text" id="nivel_descricao" maxlength="255" placeholder="Opcional"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="block text-sm font-medium text-gray-700">Módulos *</span>
                        <div class="flex items-center gap-3 text-sm">
                            <button type="button" id="nivelMarcarTodos" class="text-blue-600 hover:text-blue-800">Marcar todos</button>
                            <span class="text-gray-300">|</span>
                            <button type="button" id="nivelDesmarcarTodos" class="text-gray-500 hover:text-gray-700">Limpar</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($modulosNivel as $chave => $modulo)
                            <div class="nivel-modulo rounded-lg border border-gray-200 p-3 transition-colors" data-modulo="{{ $chave }}">
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input type="checkbox" class="nivel-modulo-toggle mt-0.5 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                           value="{{ $chave }}.visualizar">
                                    <span>
                                        <span class="block text-sm font-semibold text-gray-900">{{ $modulo['nome'] }}</span>
                                        <span class="block text-xs text-gray-500">{{ $modulo['descricao'] }}</span>
                                    </span>
                                </label>

                                @php $acoesExtras = array_diff_key($modulo['acoes'], ['visualizar' => true]); @endphp
                                @if(count($acoesExtras))
                                    <div class="nivel-modulo-acoes mt-2 ml-7 flex flex-wrap gap-x-4 gap-y-1">
                                        @foreach($acoesExtras as $acao => $rotulo)
                                            <label class="inline-flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer">
                                                <input type="checkbox" class="nivel-acao w-3.5 h-3.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                                       value="{{ $chave }}.{{ $acao }}" disabled>
                                                {{ $rotulo }}
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Marcar o módulo libera a visualização. As opções abaixo de cada módulo liberam as ações dentro dele.</p>
                </div>
            </div>

            <!-- Rodapé -->
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200">
                <button type="button" data-fechar-modal-nivel
                        class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Cancelar
                </button>
                <button type="button" id="nivelSalvar"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 disabled:opacity-60">
                    Salvar nível
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const modal = document.getElementById('modalNivelAcesso');
    const abrir = document.getElementById('btnNovoNivelAcesso');
    const select = document.getElementById('nivel_acesso_id');
    const erros = document.getElementById('nivelAcessoErros');
    const nome = document.getElementById('nivel_nome');
    const descricao = document.getElementById('nivel_descricao');
    const salvar = document.getElementById('nivelSalvar');
    if (!modal || !abrir || !select) return;

    const cards = modal.querySelectorAll('.nivel-modulo');

    function atualizarCard(card) {
        const ativo = card.querySelector('.nivel-modulo-toggle').checked;
        card.classList.toggle('border-blue-400', ativo);
        card.classList.toggle('bg-blue-50', ativo);
        card.querySelectorAll('.nivel-acao').forEach(function (acao) {
            acao.disabled = !ativo;
            if (!ativo) acao.checked = false;
        });
    }

    function marcarTodos(valor) {
        cards.forEach(function (card) {
            card.querySelector('.nivel-modulo-toggle').checked = valor;
            atualizarCard(card);
            card.querySelectorAll('.nivel-acao').forEach(function (acao) { acao.checked = valor; });
        });
    }

    function mostrarErros(lista) {
        erros.innerHTML = '';
        if (!lista.length) { erros.classList.add('hidden'); return; }
        const ul = document.createElement('ul');
        ul.className = 'list-disc pl-5 space-y-1';
        lista.forEach(function (msg) {
            const li = document.createElement('li');
            li.textContent = msg;
            ul.appendChild(li);
        });
        erros.appendChild(ul);
        erros.classList.remove('hidden');
    }

    function abrirModal() {
        nome.value = '';
        descricao.value = '';
        marcarTodos(false);
        mostrarErros([]);
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setTimeout(function () { nome.focus(); }, 50);
    }

    function fecharModal() {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    abrir.addEventListener('click', abrirModal);
    modal.querySelectorAll('[data-fechar-modal-nivel]').forEach(function (el) {
        el.addEventListener('click', fecharModal);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) fecharModal();
    });
    cards.forEach(function (card) {
        card.querySelector('.nivel-modulo-toggle').addEventListener('change', function () { atualizarCard(card); });
    });
    document.getElementById('nivelMarcarTodos').addEventListener('click', function () { marcarTodos(true); });
    document.getElementById('nivelDesmarcarTodos').addEventListener('click', function () { marcarTodos(false); });
    // Enter no nome salva, sem enviar o formulário de usuário
    nome.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); salvar.click(); }
    });

    salvar.addEventListener('click', async function () {
        const permissoes = Array.from(modal.querySelectorAll('.nivel-modulo-toggle:checked, .nivel-acao:checked'))
            .map(function (el) { return el.value; });

        const locais = [];
        if (!nome.value.trim()) locais.push('Informe o nome do nível de acesso.');
        if (!permissoes.length) locais.push('Selecione pelo menos um módulo.');
        if (locais.length) { mostrarErros(locais); return; }

        salvar.disabled = true;
        salvar.textContent = 'Salvando...';
        try {
            const resposta = await fetch(@json(route('usuarios.niveis-acesso.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ nome: nome.value.trim(), descricao: descricao.value.trim(), permissoes: permissoes })
            });
            const dados = await resposta.json().catch(function () { return {}; });

            if (!resposta.ok) {
                const lista = dados.errors ? Object.values(dados.errors).flat() : [dados.message || 'Não foi possível salvar o nível de acesso.'];
                mostrarErros(lista);
                return;
            }

            const opcao = new Option(dados.nivel.nome, dados.nivel.id, true, true);
            // Mantém a lista em ordem alfabética, depois de "Selecione um nível"
            const depois = Array.from(select.options).find(function (o) {
                return o.value && o.text.localeCompare(dados.nivel.nome, 'pt-BR') > 0;
            });
            select.add(opcao, depois || null);
            select.value = String(dados.nivel.id);
            select.dispatchEvent(new Event('change'));
            fecharModal();
        } catch (e) {
            mostrarErros(['Erro de conexão. Tente novamente.']);
        } finally {
            salvar.disabled = false;
            salvar.textContent = 'Salvar nível';
        }
    });
})();
</script>
@endpush
