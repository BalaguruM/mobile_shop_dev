<?php

namespace App\Http\Middleware;

use App\Models\TblModules;
use Closure;
use Faker\Provider\Uuid;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */


     public function handle($request, Closure $next, ...$guards)
     {
        
        $this->authenticate($request, $guards);        
        return $next($request);
     }

    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}
