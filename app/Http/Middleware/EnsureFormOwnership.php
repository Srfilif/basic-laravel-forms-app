<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFormOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $form = $request->route('form');
        
        if ($form && $form->user_id !== auth()->id()) {
            abort(403, 'No tienes permisos para acceder a este formulario.');
        }

        return $next($request);
    }
}