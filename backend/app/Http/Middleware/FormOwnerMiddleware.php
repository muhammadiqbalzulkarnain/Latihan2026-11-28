<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FormOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $form = $request->route('form');
        $userId = $request->user()?->id;

        if (!$form || $form->user_id !== $userId) {
            return response([
                'message' => 'Forbidden access'
            ], 403);
        }

        return $next($request);
    }
}
