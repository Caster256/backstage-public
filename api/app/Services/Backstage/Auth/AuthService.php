<?php

namespace App\Services\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Models\User;
use Illuminate\Support\Collection;
use Laravel\Passport\Bridge\AccessTokenRepository;
use Laravel\Passport\Bridge\RefreshTokenRepository;
use Laravel\Passport\Token;

class AuthService
{
    /**
     * 登入
     *
     * @param \Illuminate\Support\Collection $data
     * @param bool $mfaEnabled
     *
     * @return array{0: \App\Models\User|null, 1: \Illuminate\Support\Collection, 2: \App\Enums\Http\ResponseStatus|null} 使用者、token 資料、登入失敗的原因
     */
    public function login(Collection $data, bool $mfaEnabled) : array
    {
        $user = User::query()
            ->where('account', $data['account'])
            ->get()
            ->first();

        if (is_null($user) || ! $user->validateForPassportPasswordGrant($data['password'])) {
            return [$user, collect(), ResponseStatus::INVALID_USER];
        }

        $restriction = $this->findLoginRestriction($user);

        if (! is_null($restriction)) {
            return [$user, collect(), $restriction];
        }

        $scope = $mfaEnabled ? Scope::MFA : Scope::ALL;

        return [$user, $this->createPersonalToken($scope, $user), null];
    }

    /**
     * 取得使用者不能登入的原因，可以登入時回傳 null
     *
     * 啟用日期與終止日期當天皆可登入，未設定則不限制
     *
     * @param \App\Models\User $user
     *
     * @return \App\Enums\Http\ResponseStatus|null
     */
    public function findLoginRestriction(User $user): ?ResponseStatus
    {
        $today = today();

        return match (true) {
            ! $user->is_enabled => ResponseStatus::USER_IS_DISABLED,
            $user->enable_date?->isAfter($today) ?? false => ResponseStatus::USER_IS_NOT_YET_ACTIVE,
            $user->disable_date?->isBefore($today) ?? false => ResponseStatus::USER_IS_EXPIRED,
            default => null,
        };
    }

    /**
     * 刷新 access token
     *
     * @param string $refreshToken
     * @return void
     */
    public function refreshToken(string $refreshToken) : void
    {

    }

    /**
     * 建立個人 token
     *
     * @param \App\Enums\Passport\Scope $scope
     * @param \App\Models\User|null $user
     *
     * @return \Illuminate\Support\Collection
     */
    public function createPersonalToken(Scope $scope, ?User $user = null): Collection
    {
        $user ??= request()?->user();

        // 註銷舊的 token
        $this->revokeTokens($user);

        // 建立新 token
        $newToken = $user?->createToken($scope->description(), [$scope->value]);

        return collect([
            "token_type" => "Bearer",
            'expires_in' => now()->diffInSeconds($newToken?->token->expires_at),
            "access_token" => $newToken?->accessToken,
        ]);
    }

    /**
     * 註銷使用者所有的 token
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function revokeTokens(User $user): void
    {
        $user->loadMissing([
            'tokens',
            'tokens.refreshToken',
        ]);

        $user->tokens->each(function (Token $token) {
            $token->revoke();
            $token->refreshToken?->revoke();
        });
    }

    /**
     * 登出
     *
     * @return void
     */
    public function logout() : void
    {
        $user = auth('api')->user();
        $tokenId = $user->token()->id;

        $AccesstokenRepository = app(AccessTokenRepository::class);
        $refreshTokenRepository = app(RefreshTokenRepository::class);

        $AccesstokenRepository->revokeAccessToken($tokenId);
        $refreshTokenRepository->revokeRefreshTokensByAccessTokenId($tokenId);
    }
}
