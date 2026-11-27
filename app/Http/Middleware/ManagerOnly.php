<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Le compte "manager" ne voit que la page Exports.
 * Toute autre page le renvoie vers Exports.
 */
class ManagerOnly
{
    /** Routes autorisées pour le manager */
    private const ALLOWED_ROUTES = [
        'exports.index',
        'exports.calc',   // saisie CQ / MT facturé
        // 'suivi.index',   // décommenter pour autoriser aussi le Suivi
        // 'suivi.show',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (session('role') !== 'manager') {
            return $next($request);
        }

        $name = optional($request->route())->getName();
        $path = ltrim($request->path(), '/');

        $isAuthPage = $name !== null && (str_contains($name, 'login') || str_contains($name, 'logout'))
            || str_contains($path, 'login') || str_contains($path, 'logout');

        if ($isAuthPage || in_array($name, self::ALLOWED_ROUTES, true)) {
            return $next($request);
        }

        return redirect()->route('exports.index');
    }
}