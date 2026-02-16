<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class MonitorPerformance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        $duration = (microtime(true) - $startTime) * 1000;

        // Log requests taking longer than 1000ms (1s)
        if ($duration > 1000) {
            try {
                DB::table('performance_metrics')->insert([
                    'type' => 'request',
                    'endpoint' => $request->fullUrl(),
                    'method' => $request->method(),
                    'duration_ms' => $duration,
                    'context' => json_encode([
                        'user_id' => $request->user()?->id,
                        'ip' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ]),
                    'created_at' => now(),
                ]);
            } catch (\Exception $e) {
                // Fail silently to not impact user experience
            }
        }

        return $response;
    }
}
