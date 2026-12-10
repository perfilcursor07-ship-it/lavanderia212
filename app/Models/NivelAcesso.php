<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelAcesso extends Model
{
    use HasFactory;

    protected $table = 'niveis_acesso';

    protected $fillable = [
        'nome',
        'descricao',
        'permissoes',
        'ativo',
        'personalizado'
    ];

    protected $casts = [
        'permissoes' => 'array',
        'ativo' => 'boolean',
        'personalizado' => 'boolean'
    ];

    /**
     * Módulos do sistema que podem ser liberados para um nível personalizado.
     *
     * - acoes: permissões do módulo (a primeira, "visualizar", libera a entrada no módulo)
     * - rotas: prefixos de nome de rota pertencentes ao módulo
     * - inicio: rota usada como página inicial quando o nível tem o módulo
     */
    public const MODULOS = [
        'painel' => [
            'nome' => 'Dashboard e Acompanhamento',
            'descricao' => 'Visão geral e acompanhamento das coletas',
            'acoes' => ['visualizar' => 'Visualizar'],
            'rotas' => ['painel', 'acompanhar-coletas', 'acompanhar-coleta'],
            'inicio' => 'painel',
        ],
        'estabelecimentos' => [
            'nome' => 'Estabelecimentos',
            'descricao' => 'Cadastro de clientes e preços',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar', 'excluir' => 'Excluir'],
            'rotas' => ['estabelecimentos.'],
            'inicio' => 'estabelecimentos.index',
        ],
        'coletas' => [
            'nome' => 'Coletas',
            'descricao' => 'Agendar e gerenciar coletas',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar', 'cancelar' => 'Cancelar'],
            'rotas' => ['coletas.'],
            'inicio' => 'coletas.index',
        ],
        'pesagem' => [
            'nome' => 'Pesagem',
            'descricao' => 'Controle de peso das coletas',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar'],
            'rotas' => ['pesagem.'],
            'inicio' => 'pesagem.index',
        ],
        'empacotamento' => [
            'nome' => 'Empacotamento',
            'descricao' => 'Finalizar e etiquetar pedidos',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar', 'confirmar_entrega' => 'Confirmar entrega'],
            'rotas' => ['empacotamento.'],
            'inicio' => 'empacotamento.index',
        ],
        'motorista' => [
            'nome' => 'Entregas',
            'descricao' => 'Saída e entrega dos pedidos',
            'acoes' => ['visualizar' => 'Visualizar'],
            'rotas' => ['motorista.', 'entrega.'],
            'inicio' => 'motorista.dashboard',
        ],
        'relatorios' => [
            'nome' => 'Relatórios',
            'descricao' => 'Análises e exportações',
            'acoes' => ['visualizar' => 'Visualizar', 'exportar' => 'Exportar'],
            'rotas' => ['relatorios.'],
            'inicio' => 'relatorios.index',
        ],
        'tipos' => [
            'nome' => 'Tipos de Peças',
            'descricao' => 'Cadastro de tipos de peças',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar', 'excluir' => 'Excluir'],
            'rotas' => ['tipos.'],
            'inicio' => 'tipos.index',
        ],
        'usuarios' => [
            'nome' => 'Usuários',
            'descricao' => 'Cadastro de usuários e níveis de acesso',
            'acoes' => ['visualizar' => 'Visualizar', 'criar' => 'Criar', 'editar' => 'Editar', 'excluir' => 'Excluir'],
            'rotas' => ['usuarios.'],
            'inicio' => 'usuarios.index',
        ],
        'qrcodes' => [
            'nome' => 'QR Codes',
            'descricao' => 'Rastreio de peças e pedidos por QR Code',
            'acoes' => ['visualizar' => 'Visualizar'],
            'rotas' => ['qrcodes.'],
            'inicio' => null,
        ],
    ];

    /**
     * Nível com acesso total: não pode ser editado pela tela.
     */
    public const ADMINISTRADOR = 'Administrador';

    /**
     * Níveis cujo nome é usado no código (menu, layout do motorista, listas de motoristas).
     * As permissões deles podem ser editadas, o nome não.
     */
    public const NIVEIS_SISTEMA = ['Administrador', 'Gestor', 'Operador', 'Motorista', 'Pesagem', 'Empacotamento', 'Visualizador'];

    public function ehAdministrador(): bool
    {
        return $this->nome === self::ADMINISTRADOR;
    }

    public function ehDoSistema(): bool
    {
        return in_array($this->nome, self::NIVEIS_SISTEMA, true);
    }

    /**
     * Dados do nível usados pelo modal de níveis de acesso.
     */
    public function paraModal(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'permissoes' => array_values($this->permissoes ?? []),
            'editavel' => !$this->ehAdministrador(),
            'nomeFixo' => $this->ehDoSistema(),
        ];
    }

    /**
     * Lista plana de todas as permissões válidas (ex.: "coletas.criar").
     */
    public static function permissoesDisponiveis(): array
    {
        $lista = [];
        foreach (self::MODULOS as $chave => $modulo) {
            foreach (array_keys($modulo['acoes']) as $acao) {
                $lista[] = "{$chave}.{$acao}";
            }
        }
        return $lista;
    }

    /**
     * Módulo ao qual um nome de rota pertence, ou null se a rota não é de nenhum módulo.
     */
    public static function moduloDaRota(?string $rota): ?string
    {
        if (!$rota) {
            return null;
        }

        foreach (self::MODULOS as $chave => $modulo) {
            foreach ($modulo['rotas'] as $prefixo) {
                if (str_ends_with($prefixo, '.') ? str_starts_with($rota, $prefixo) : $rota === $prefixo) {
                    return $chave;
                }
            }
        }

        return null;
    }

    /**
     * Verifica se o nível pode entrar no módulo (tem a permissão "visualizar").
     */
    public function temModulo(string $modulo): bool
    {
        return $this->temPermissao("{$modulo}.visualizar");
    }

    /**
     * Primeira página que o nível pode acessar, seguindo a ordem dos módulos.
     */
    public function rotaInicial(): ?string
    {
        foreach (self::MODULOS as $chave => $modulo) {
            if ($modulo['inicio'] && $this->temModulo($chave)) {
                return $modulo['inicio'];
            }
        }

        return null;
    }

    /**
     * Relacionamento com usuários
     */
    public function usuarios()
    {
        return $this->hasMany(Usuario::class);
    }

    /**
     * Verifica se o nível tem uma permissão específica
     */
    public function temPermissao($permissao)
    {
        return in_array($permissao, $this->permissoes ?? []);
    }

    /**
     * Scope para níveis ativos
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
}
