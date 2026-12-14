<?php

namespace App\Services\Backstage\Auth;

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
     * @return array
     */
    public function login(Collection $data, bool $mfaEnabled) : array
    {
        $user = User::query()
            ->where('account', $data['account'])
            ->get()
            ->first();

        $identity = collect();
        if (!is_null($user) && $user->validateForPassportPasswordGrant($data['password'])) {
            $scope = $mfaEnabled ? Scope::MFA : Scope::ALL;
            $identity = $this->createPersonalToken($scope, $user);
        }

        return [$user, $identity];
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

        $user->loadMissing([
            'tokens',
            'tokens.refreshToken',
        ]);

        // 註銷舊的 token
        $user->tokens->each(function (Token $token) {
            $token->revoke();
            $token->refreshToken?->revoke();
        });

        // 建立新 token
        $newToken = $user?->createToken($scope->description(), [$scope->value]);

        return collect([
            "token_type" => "Bearer",
            'expires_in' => now()->diffInSeconds($newToken?->token->expires_at),
            "access_token" => $newToken?->accessToken,
        ]);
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
