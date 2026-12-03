<?php

namespace App\Http\Middleware;

use App\Helpers\DatabaseHelper;
use App\Traits\Database\DatabaseTrait;
use Closure;
use Illuminate\Http\Request;

class FacilityDatabaseSwitcher
{
    use DatabaseTrait;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $facility = auth('api')
            ->user()
            ?->loadMissing([
                'currentFacility',
            ])
            ->currentFacility;

        if (is_null($facility)) {
            return $next($request);
        }

        if ($this->databaseExists($facility->database_name)) {
            DatabaseHelper::switchDatabase('tenant', $facility->database_name);
        }

        return $next($request);
    }
}
