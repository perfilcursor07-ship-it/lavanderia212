<?php

namespace App\Http\Controllers;

use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NivelAcessoController extends Controller
{
    /**
     * Cria um novo nível de acesso personalizado (chamado pelo modal do cadastro de usuários).
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:50|unique:niveis_acesso,nome',
            'descricao' => 'nullable|string|max:255',
            'permissoes' => 'required|array|min:1',
            'permissoes.*' => ['string', Rule::in(NivelAcesso::permissoesDisponiveis())],
        ], [
            'nome.required' => 'Informe o nome do nível de acesso.',
            'nome.max' => 'O nome pode ter no máximo 50 caracteres.',
            'nome.unique' => 'Já existe um nível de acesso com esse nome.',
            'permissoes.required' => 'Selecione pelo menos um módulo.',
            'permissoes.min' => 'Selecione pelo menos um módulo.',
            'permissoes.*.in' => 'Permissão inválida.',
        ]);

        $permissoes = array_values(array_unique($dados['permissoes']));

        // Qualquer ação de um módulo exige poder visualizar o módulo
        foreach ($permissoes as $permissao) {
            $modulo = explode('.', $permissao)[0];
            if (!in_array("{$modulo}.visualizar", $permissoes)) {
                $permissoes[] = "{$modulo}.visualizar";
            }
        }

        // A ordem segue a lista de módulos, para ficar legível no banco
        $permissoes = array_values(array_intersect(NivelAcesso::permissoesDisponiveis(), $permissoes));

        $nivel = NivelAcesso::create([
            'nome' => trim($dados['nome']),
            'descricao' => $dados['descricao'] ?? null,
            'permissoes' => $permissoes,
            'ativo' => true,
            'personalizado' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nível de acesso criado com sucesso!',
            'nivel' => [
                'id' => $nivel->id,
                'nome' => $nivel->nome,
            ],
        ], 201);
    }
}
