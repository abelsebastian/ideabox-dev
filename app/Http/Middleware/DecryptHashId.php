<?php

namespace App\Http\Middleware;

use Closure;
use Hashids\Hashids;
use Illuminate\Http\Request;

class DecryptHashId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $model = null, $type = null)
    {
        $hashids = new Hashids($type, 5);
        $decoded = $hashids->decode(data_get($request, $model));
        $decoded = count($decoded) ? $decoded[0] : null;

        if($decoded) $request->route()->setParameter($model, $decoded);

        return $next($request);
    }
}
