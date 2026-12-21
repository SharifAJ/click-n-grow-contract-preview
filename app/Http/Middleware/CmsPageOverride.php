<?php

namespace App\Http\Middleware;

use App\Models\CmsPage;
use App\Support\CmsPageContent;
use Closure;
use Illuminate\Http\Request;

class CmsPageOverride
{
    private const OVERRIDABLE_ROUTES = [
        'home',
        'about',
        'contract',
        'grievance-redressal',
        'privacy-policy',
        'refund-policy',
        'terms-and-conditions',
        'trading-export',
        'services.show',
    ];

    public function handle(Request $request, Closure $next)
    {
        $route = $request->route();
        if (!$request->isMethod('GET') || !$route || !in_array($route->getName(), self::OVERRIDABLE_ROUTES, true)) {
            return $next($request);
        }

        $requestPath = trim($request->decodedPath(), '/');
        $path = $requestPath === '' ? '/' : '/' . $requestPath;
        $page = CmsPage::query()->published()->where('path', $path)->first();

        if ($page && !CmsPageContent::templateForPath($path) && !empty($page->sections)) {
            return response()->view('cms.pages.show', compact('page'));
        }

        return $next($request);
    }
}
