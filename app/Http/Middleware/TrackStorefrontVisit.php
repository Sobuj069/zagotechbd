<?php

namespace App\Http\Middleware;

use App\Services\AnalyticsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackStorefrontVisit
{
    public function __construct(protected AnalyticsService $analyticsService) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->analyticsService->recordPageView($request);
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        if (Auth::check() && Auth::user()?->is_admin) {
            return false;
        }

        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        if ($contentType !== '' && ! str_contains($contentType, 'text/html')) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'deploy/*', 'storage/*', 'images/*', 'build/*', 'sitemap.xml', 'robots.txt', 'cart/summary', 'up')) {
            return false;
        }

        if (preg_match('/\.(png|jpe?g|gif|webp|svg|ico|css|js|map|woff2?|ttf|eot|xml|txt|json|pdf|zip)$/i', $request->path())) {
            return false;
        }

        return true;
    }
}
