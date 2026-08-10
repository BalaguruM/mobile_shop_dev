<?php

namespace App\Http\Middleware;

use App\Models\UserActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TrackUserLastActivity
{
    protected $except = [
        'api/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && $this->shouldTrack($request)) {
            $this->updateUserLastActivity();
        }

        return $next($request);
    }

    private function shouldTrack(Request $request): bool
    {
        foreach ($this->except as $route) {
            if ($request->is($route)) {
                return false;
            }
        }

        return true;
    }

    private function updateUserLastActivity(): void
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        // unique key per user + session
        $cacheKey = "last_activity_update_{$userId}_{$sessionId}";

        // update DB only once per 30 seconds
        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, true, now()->addSeconds(30));

            UserActivityLog::where('user_id', $userId)
                ->where('session_id', $sessionId)
                ->whereNull('logout_time')
                ->update([
                    'last_activity_at' => now(),
                ]);
        }
    }
}