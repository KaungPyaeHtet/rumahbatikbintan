<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSiteLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');
        if ($request->is('api/*')) {
            $locale = $request->header('X-Site-Locale', config('site-languages.default'));
            foreach (config('site-languages.supported') as $code => $language) {
                if ($language['html'] === $locale) {
                    $locale = $code;
                    break;
                }
            }
        }
        app()->setLocale(array_key_exists((string) $locale, config('site-languages.supported')) ? $locale : config('site-languages.default'));

        app('translator')->setFallback(config('site-languages.default'));
        $response = $next($request);
        if (! $request->is('admin*')) {
            $response->headers->set('Content-Language', config('site-languages.supported.'.app()->getLocale().'.html'));
        }

        return $response;
    }
}
