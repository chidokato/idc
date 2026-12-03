<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = array_keys(config('app.supported_locales', ['vi' => []]));
        $firstSegment = $request->segment(1);

        if ($firstSegment && $firstSegment !== 'vi' && in_array($firstSegment, $supported, true)) {
            App::setLocale($firstSegment);
            Session::put('locale', $firstSegment);

            if ($request->route() && $request->route()->hasParameter('locale')) {
                $request->route()->forgetParameter('locale');
            }
        } else {
            $nonFrontendPrefixes = ['admin', 'ajax', 'api', 'sanctum'];
            if (!$firstSegment || !in_array($firstSegment, $nonFrontendPrefixes, true)) {
                App::setLocale('vi');
                Session::put('locale', 'vi');
            } else {
                App::setLocale(Session::get('locale', 'vi'));
            }
        }

        return $next($request);
    }
}
