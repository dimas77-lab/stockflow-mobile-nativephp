<?php

namespace App\Http\Middleware;

use App\Services\Stockflow\ApiClient;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStockflowAuth
{
    public function __construct(protected ApiClient $api) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->api->authenticated() && ! $request->is('login')) {
            return redirect()->to('/login');
        }

        return $next($request);
    }
}
