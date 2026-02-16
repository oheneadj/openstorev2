<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->is_suspended && !$request->routeIs('suspended') && !$request->is('logout')) {
            return redirect()->route('suspended');
        }

        $slug = $request->route('tenant');

        if (!$slug || $request->routeIs('businesses.create')) {
            return $next($request);
        }

        $user = Auth::user();

        // Resolve Business
        $business = \App\Models\Business::where('slug', $slug)->first();

        if (!$business) {
            // If user has no business, send to create. If they have one, send to their own dashboard.
            /** @var \App\Models\User $user */
            if ($user->businesses()->exists()) {
                 $ownBusiness = $user->businesses()->first();
                 return redirect()->route('dashboard', ['tenant' => $ownBusiness->slug]);
            }
            return redirect()->route('businesses.create');
        }

        // Check Access: User must belong to business or be super admin
        if (!$user->hasBusiness($business->id) && !$user->hasRole('super_admin')) {
             abort(403, 'Unauthorized access to this store.');
        }

        // Set Context (only if changed to save DB writes)
        /** @var \App\Models\User $user */
        if ($user->current_business_id !== $business->id) {
            $user->current_business_id = $business->id;
            $user->save();
        }

        // Share with views
        // We use 'tenant' key to maintain some backward compatibility in views, 
        // but now it is a Business model, not User.
        view()->share('tenant', $business);
        view()->share('currentBusiness', $business);
        
        \Illuminate\Support\Facades\URL::defaults(['tenant' => $business->slug]);

        return $next($request);
    }
}
