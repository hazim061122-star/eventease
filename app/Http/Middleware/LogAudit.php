<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAudit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check() && $request->isMethod('GET') && $response->getStatusCode() < 400) {
            $route = $request->route();
            $name = $route?->getName() ?? 'unnamed';
            $resource = explode('.', $name)[0];
            $recordId = null;

            foreach (($route?->parameters() ?? []) as $parameter) {
                if ($parameter instanceof \Illuminate\Database\Eloquent\Model) {
                    $recordId = $parameter->getKey();
                    break;
                }
            }

            // Event detail already records a richer READ entry in its controller.
            if ($name !== 'events.show') {
                AuditLog::record('READ', $resource, $recordId, null, ['route' => $name]);
            }
        }

        return $response;
    }
}
