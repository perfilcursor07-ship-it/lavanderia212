<?php

namespace App\Http\Controllers;

use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NivelAcessoController extends Controller
{
    /**
     * Cria um novo nível de acesso personalizado (modal do cadastro de usuários).
     */
    public function store(Request $request)
    {
        $dados = $this->validar($request);

        $nivel = NivelAcesso::create([
            'nome' => trim($dados['nome']),
            'descricao' => $dados['descricao'] ?? null,
            'permissoes' => $this->normalizarPermissoes($dados['permissoes']),
            'ativo' => true,
            'personalizado' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nível de acesso criado com sucesso!',
            'nivel' => $nivel->paraModal(),
        ], 201);
    }

    /**
     * Atualiza um nível de acesso existente. O Administrador não pode ser editado
     * e os níveis do sistema mantêm o nome.
     */
    public function update(Request $request, $id)
    {
        $nivel = NivelAcesso::findOrFail($id);

        if ($nivel->ehAdministrador()) {
            return response()->json([
                'message' => 'O nível Administrador não pode ser editado.',
            ], 403);
        }

        if ($nivel->ehDoSistema()) {
            // O nome desses níveis é usado no código; só as permissões mudam
            $request->merge(['nome' => $nivel->nome]);
        }

        $dados = $this->validar($request, $nivel->id);

        $nivel->update([
            'nome' => trim($dados['nome']),
            'descricao' => $dados['descricao'] ?? null,
            'permissoes' => $this->normalizarPermissoes($dados['permissoes']),
            // Depois de editado, menu e acesso do nível seguem só os módulos marcados
            'personalizado' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nível de acesso atualizado com sucesso!',
            'nivel' => $nivel->fresh()->paraModal(),
        ]);
    }

    private function validar(Request $request, ?int $ignorarId = null): array
    {
        return $request->validate([
            'nome' => [
                'required', 'string', 'max:50',
                Rule::unique('niveis_acesso', 'nome')->ignore($ignorarId),
                Rule::notIn([NivelAcesso::ADMINISTRADOR]),
            ],
            'descricao' => 'nullable|string|max:255',
            'permissoes' => 'required|array|min:1',
            'permissoes.*' => ['string', Rule::in(NivelAcesso::permissoesDisponiveis())],
        ], [
            'nome.required' => 'Informe o nome do nível de acesso.',
            'nome.max' => 'O nome pode ter no máximo 50 caracteres.',
            'nome.unique' => 'Já existe um nível de acesso com esse nome.',
            'nome.not_in' => 'Esse nome é reservado.',
            'permissoes.required' => 'Selecione pelo menos um módulo.',
            'permissoes.min' => 'Selecione pelo menos um módulo.',
            'permissoes.*.in' => 'Permissão inválida.',
        ]);
    }

    /**
     * Garante "visualizar" em todo módulo com alguma ação e ordena pela lista de módulos.
     */
    private function normalizarPermissoes(array $permissoes): array
    {
        $permissoes = array_values(array_unique($permissoes));

        foreach ($permissoes as $permissao) {
            $modulo = explode('.', $permissao)[0];
            if (!in_array("{$modulo}.visualizar", $permissoes)) {
                $permissoes[] = "{$modulo}.visualizar";
            }
        }

        return array_values(array_intersect(NivelAcesso::permissoesDisponiveis(), $permissoes));
    }
}
