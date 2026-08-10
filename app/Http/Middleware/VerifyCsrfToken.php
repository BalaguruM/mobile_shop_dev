<?php

namespace App\Http\Middleware;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Symfony\Component\HttpFoundation\Cookie;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        //
        '/api/*',
        // Keycloak POSTs the signed SAMLResponse here directly — it can't carry
        // a Laravel CSRF token, same reasoning as the /api/* exception above.
        '/saml/acs',
    ];

    // public function addCookieToResponse($request, $response)
    // {
        
    // }
}
