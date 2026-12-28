<?php

namespace Database\Seeders;

use App\Enums\Common\Gender;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use OTPHP\TOTP;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $account = config('auth.super_admin.account');

        if (User::where('account', $account)->exists()) {
            return;
        }

        $password = config('auth.super_admin.re486');

        if (blank($password)) {
            throw new RuntimeException('SUPER_ADMIN_RE486 is not set. Set it in .env before seeding the super admin.');
        }

        DB::beginTransaction();
        try {
            $totp = TOTP::generate();

            // 新增使用者
            $user = User::query()->create([
                'account' => $account,
                're486' => $password,
                'name' => 'Super Admin',
                'gender' => Gender::OTHER,
                'enable_date' => now()->toDateString(),
                'is_super_admin' => true,
                'otp_secret' => $totp->getSecret(),
                'name_sortable' => 'Super Admin',
            ]);

            // 新增密碼紀錄
            $user
                ->passwordHistories()
                ->create([
                    're486' => $user->re486,
                ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            throw $th;
        }
    }
}
