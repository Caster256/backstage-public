<?php

namespace App\Services\Backstage\User;

use App\Models\User;
use App\Services\Backstage\Auth\AuthService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use OTPHP\TOTP;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class UserService
{
    /**
     * 列表每頁筆數
     */
    private const PER_PAGE = 10;

    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * 取得使用者列表
     */
    public function list(): LengthAwarePaginator
    {
        return QueryBuilder::for(User::class)
            ->select(['id', 'account', 'name', 'gender', 'birth'])
            ->allowedFilters(
                AllowedFilter::scope('search'),
            )
            ->allowedSorts(
                AllowedSort::field('account'),
                // name 為加密欄位，改用 name_sortable 排序
                AllowedSort::field('name', 'name_sortable'),
                AllowedSort::field('gender'),
                AllowedSort::field('birth'),
            )
            // 預設排序，同時避免排序值相同時分頁資料重複或遺漏
            ->orderByDesc('id')
            ->jsonPaginate(self::PER_PAGE, self::PER_PAGE);
    }

    /**
     * 新增使用者
     */
    public function create(Collection $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::query()->create([
                ...$this->toAttributes($data),
                'otp_secret' => TOTP::generate()->getSecret(),
            ]);

            $this->createPasswordHistory($user);

            // 取得資料庫預設值
            return $user->refresh();
        });
    }

    /**
     * 修改使用者，變更密碼或停用時會註銷該使用者的 token
     */
    public function update(User $user, Collection $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->fill($this->toAttributes($data));

            $isPasswordChanged = filled($data->get('password'));
            $isDisabled = $user->isDirty('is_enabled') && ! $user->is_enabled;

            $user->save();

            if ($isPasswordChanged) {
                $this->createPasswordHistory($user);
            }

            if ($isPasswordChanged || $isDisabled) {
                $this->authService->revokeTokens($user);
            }

            return $user;
        });
    }

    /**
     * 將驗證後的資料轉為資料表欄位
     *
     *
     * @return array<string, mixed>
     */
    private function toAttributes(Collection $data): array
    {
        $attributes = $data->only([
            'account',
            'name',
            'gender',
            'birth',
            'enable_date',
            'disable_date',
            'is_enabled',
            'is_super_admin',
            'remark',
        ]);

        // name 為加密欄位，同步明文供排序與搜尋使用
        $attributes->put('name_sortable', $data['name']);

        if (filled($data->get('password'))) {
            $attributes->put('re486', $data['password']);
        }

        return $attributes->all();
    }

    /**
     * 新增密碼紀錄
     */
    private function createPasswordHistory(User $user): void
    {
        $user->passwordHistories()->create([
            're486' => $user->re486,
        ]);
    }
}
