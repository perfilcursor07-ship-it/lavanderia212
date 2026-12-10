<?php

namespace App\Http\Middleware;

use App\Models\NivelAcesso;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRedirects
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $usuario = auth()->user();
        $nivel = $usuario->nivelAcesso->nome ?? null;

        // Níveis criados pelo administrador: o acesso é definido só pelos módulos marcados
        if ($usuario->nivelAcesso && $usuario->nivelAcesso->personalizado) {
            return $this->redirecionarNivelPersonalizado($request, $next, $usuario->nivelAcesso);
        }

        // Administrador e Motorista seguem fluxo padrão
        if (in_array($nivel, ['Administrador', 'Motorista'])) {
            return $next($request);
        }

        $routeName = $request->route()->getName();

        $targets = [
            'Gestor' => 'painel',
            'Pesagem' => 'pesagem.index',
            'Empacotamento' => 'empacotamento.index',
        ];

        if (array_key_exists($nivel, $targets)) {
            $targetRoute = $targets[$nivel];

            $allowedRoutes = [
                'Gestor' => ['painel', 'acompanhar-coletas', 'coletas.*', 'empacotamento.*', 'pesagem.*', 'estabelecimentos.*'],
                'Pesagem' => ['pesagem.*', 'coletas.*'],
                'Empacotamento' => ['empacotamento.*', 'coletas.*'],
            ];

            $isAllowed = false;
            foreach ($allowedRoutes[$nivel] as $allowed) {
                if (str_ends_with($allowed, '.*')) {
                    $prefix = rtrim($allowed, '.*');
                    if (str_starts_with($routeName, $prefix)) {
                        $isAllowed = true;
                        break;
                    }
                } elseif ($routeName === $allowed) {
                    $isAllowed = true;
                    break;
                }
            }

            if (!$isAllowed) {
                return redirect()->route($targetRoute);
            }
        }

        return $next($request);
    }

    /**
     * Bloqueia módulos não liberados para um nível personalizado e leva o usuário
     * para a primeira página que ele pode acessar.
     */
    private function redirecionarNivelPersonalizado(Request $request, Closure $next, NivelAcesso $nivel): Response
    {
        $modulo = NivelAcesso::moduloDaRota($request->route()?->getName());

        if ($modulo === null || $nivel->temModulo($modulo)) {
            return $next($request);
        }

        $rotaInicial = $nivel->rotaInicial();

        if ($rotaInicial === null) {
            abort(403, 'Seu nível de acesso não tem nenhum módulo liberado. Fale com o administrador.');
        }

        return redirect()->route($rotaInicial);
    }
}


