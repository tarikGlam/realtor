<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        } else {
            // Optional: Set default from DB if needed
            // $defaultLang = \App\Models\Language::where('is_default', true)->first();
            // if ($defaultLang) app()->setLocale($defaultLang->code);
        }

        return $next($request);
    }
}
