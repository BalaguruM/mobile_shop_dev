<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateHost
{
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
     
        // Get the current host from the request
        $host = $request->getHost();
    
        $allowedHosts = env('ALLOWED_HOSTS') ? explode(',', env('ALLOWED_HOSTS')) : ['localhost','127.0.0.1','192.168.0.184','3.109.61.37','192.168.0.182','invoices.aparajitha.com','aparajitha.com','192.168.0.137'];
        
        // Check if the host is in the allowed list
        if (!in_array($host, $allowedHosts)) {
            // dd("sdf",$host, $allowedHosts);
            // Return a 403 Forbidden response if host is not allowed
            return response()->json([
                'message' => 'Invaild host address.Please try again..!'
            ], 429);
        }
    
        return $next($request);
    }
}
