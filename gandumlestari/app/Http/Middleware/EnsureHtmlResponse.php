<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHtmlResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Pastikan response adalah HTML, bukan file download
        if ($response->headers->has('Content-Disposition')) {
            $response->headers->remove('Content-Disposition');
        }

        // Set content type ke HTML jika kosong
        if (!$response->headers->has('Content-Type')) {
            $response->headers->set('Content-Type', 'text/html; charset=UTF-8');
        }

        return $response;
    }
}
