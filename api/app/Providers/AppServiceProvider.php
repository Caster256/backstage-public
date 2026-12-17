<?php

namespace App\Providers;

use App\Enums\Passport\Scope;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use OwenIt\Auditing\Models\Audit;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->configureSuperAdmin();

        $this->configureTelescope();

        $this->configureTokenLifetimes();

        $this->configureAuditDatabase();

        $this->configureExcelHeadingRowFormatter();

        // 開發環境預防 N + 1
        Model::preventLazyLoading(!$this->app->isProduction());
    }

    /**
     * 設定速率限制
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(1000)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('backstage_forgot_password', function (Request $request) {
            return Limit::perMinutes(
                config('rate-limiter.backstage.forgot_password.interval'),
                config('rate-limiter.backstage.forgot_password.max_attempts')
            )->by($request->ip());
        });

        RateLimiter::for('backstage_send_email_verification', function (Request $request) {
            return Limit::perMinutes(
                config('rate-limiter.backstage.send_email_verification.interval'),
                config('rate-limiter.backstage.send_email_verification.max_attempts')
            )->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('backstage_send_cell_phone_verification', function (Request $request) {
            return Limit::perMinutes(
                config('rate-limiter.backstage.send_cell_phone_verification.interval'),
                config('rate-limiter.backstage.send_cell_phone_verification.max_attempts')
            )->by($request->user()?->id ?: $request->ip());
        });
    }

    /**
     * 設定管理員不判斷權限
     *
     * @return void
     */
    private function configureSuperAdmin(): void
    {
        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function (User $user, $ability) {
            $isSuperAdmin = $user->is_super_admin;

            if ($isSuperAdmin) {
                return true;
            }

            // TODO: User 加上 tenantUsers 關聯後再啟用租戶管理員的判斷
            // $user->loadMissing([
            //     'tenantUsers',
            // ]);

            // $isAdmin = $user->tenantUsers
            //     ->where('is_admin', true)
            //     ->where('tenant_id', $user->current_tenant_id)
            //     ->isNotEmpty();

            // return $isAdmin ? true : null;

            return null;
        });
    }

    /**
     * 設定 telescope
     *
     * @return void
     */
    private function configureTelescope(): void
    {
        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     *  Configure the token lifetimes.
     */
    private function configureTokenLifetimes(): void
    {
        // Token Lifetime
        Passport::tokensExpireIn(now()->addMinutes(+config('passport.access_token_lifetime')));
        Passport::refreshTokensExpireIn(now()->addMinutes(+config('passport.refresh_token_lifetime')));

        Passport::personalAccessTokensExpireIn(now()->addMinutes(+config('passport.access_token_lifetime')));

        // scope
        Passport::tokensCan(Scope::names()->toArray());
    }

    /**
     * Configure the audit database
     *
     * @return void
     */
    private function configureAuditDatabase(): void
    {
        Audit::creating(function (Audit $audit) {
            dump(1);
            $this->setAuditConnection($audit);
        });

        Audit::updating(function (Audit $audit) {
            dump(2);
            $this->setAuditConnection($audit);
        });

        Audit::deleting(function (Audit $audit) {
            dump(3);
            $this->setAuditConnection($audit);
        });
    }

    /**
     * 設定 audit 的資料庫連線
     *
     * @param \OwenIt\Auditing\Models\Audit $audit
     * @return void
     */
    private function setAuditConnection(Audit $audit): void
    {
        // 確保 auditable 是模型
        if ($audit->auditable instanceof Model) {
            // 動態取得模型的資料庫連線
            $connection = $audit->auditable->getConnectionName();

            // 設定對應的資料庫連線
            if ($connection) {
                $audit->setConnection($connection);
            }
        }
    }

    /**
     * 設定 excel 取得 head 的格式
     *
     * @return void
     */
    private function configureExcelHeadingRowFormatter(): void
    {
        HeadingRowFormatter::extend('custom', function ($value, $key) {
            return $value;
        });
    }
}
