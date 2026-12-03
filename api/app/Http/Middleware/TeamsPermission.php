<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeamsPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       $user = $request->user();

       /* $teamId = !is_null($request->input('facility_id')) && is_numeric($request->input('facility_id'))
           ? $request->input('facility_id')
           : null;

       $teamId ??= $user?->current_facility_id;*/

        $teamId = $user->current_facility_id;

        if (!is_null($teamId)) {
            setPermissionsTeamId($teamId);
        }

        return $next($request);
    }
}
