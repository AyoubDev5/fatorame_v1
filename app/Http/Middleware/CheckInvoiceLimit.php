<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInvoiceLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if (!$user) return redirect()->route('login');

        if (!$user->canCreateInvoice()) {
            return redirect()->route('billing.upgrade')->with('error', 'Reached invoice limit for your plan.');
        }
        return $next($request);
    }
}
