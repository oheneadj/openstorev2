<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $user = Auth::user();

        // 1. Redirect to current business if set
        if ($user->current_business_id && $user->currentBusiness) {
            return redirect()->route('dashboard', ['tenant' => $user->currentBusiness->slug]);
        }

        // 2. Fallback to any business they belong to
        $firstBusiness = $user->businesses()->first();
        if ($firstBusiness) {
            $user->current_business_id = $firstBusiness->id;
            $user->save();
            return redirect()->route('dashboard', ['tenant' => $firstBusiness->slug]);
        }

        // 3. Fallback to user tenant_id (legacy/admin support) BUT check if it exists as business
        if ($user->tenant_id) {
            $business = \App\Models\Business::where('slug', $user->tenant_id)->first();
            if ($business) {
                return redirect()->route('dashboard', ['tenant' => $business->slug]);
            }
        }

        // 4. Default: Redirect to business creation if they have NO business
        return redirect()->route('businesses.create');
    }
}
