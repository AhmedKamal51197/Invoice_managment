<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !$user->tenant_id) {
            return ApiResponse::error('unauthorized', 401);
        }

        app()->instance(TenantContext::class, new TenantContext($user->tenant_id));
        return $next($request);
    }
}
