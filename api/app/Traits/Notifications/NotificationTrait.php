<?php

namespace App\Traits\Notifications;

use App\Enums\Role\Scope;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as DbCollection;
use Illuminate\Support\Collection;

trait NotificationTrait
{
    /**
     * 透過 Code 取得需要通知的對象
     *
     * @param \Illuminate\Database\Eloquent\Collection $notificationTiersForAlerts
     * @param \App\Models\User $employeeUser
     * @param string $timezone
     * @param int $departmentId
     * @param \Illuminate\Support\Collection|null $existedIds
     * @return \Illuminate\Support\Collection
     */
    public function getSendUsers(
        DbCollection $notificationTiersForAlerts, User $employeeUser, string $timezone,
        int $departmentId, $existedIds = null
    ): Collection
    {
        $userData = collect();
        $now = now($timezone);

        $employeeUser->loadMissing([
            'employee'
        ]);

        // 判斷要發給誰
        foreach ($notificationTiersForAlerts as $notificationTiersForAlert) {
            $onlyClockIn = $notificationTiersForAlert->only_clock_in;
            $role = $notificationTiersForAlert->role;

            // 當事人的角色 id
            $employeeRoleIds = $employeeUser->roles()->pluck('id');

            // 發給當事人
            if ($role->scope == Scope::PERSONAL && $employeeRoleIds->contains($role->id)) {
                // 判斷是否有被禁用
                $userIsEnabled = $employeeUser->status;
                $employeeIsEnabled = $employeeUser->employee->status;

                if (
                    ($userIsEnabled && $employeeIsEnabled)
                    && (is_null($existedIds) || $existedIds->search($employeeUser->id) === false)
                ) {
                    $userData->push($employeeUser);
                }
            }

            // 發給同部門的人
            if ($role->scope == Scope::DEPARTMENT && !is_null($departmentId)) {
                // TODO 思考如何查詢時就排除空的 jobCodes
                // 設定的角色有哪些 user
                $roleUsers = $role->users()->with([
                    'employee.jobCodes' => function ($query) use ($departmentId) {
                        $query->where('department_id', $departmentId)
                            ->where('sequence', 0);
                    },
                    'employee.employeeTimecards' => function ($query) use ($now) {
                        $query->whereDate('timecard_date', $now);
                    },
                    'employee.employeeShifts' => function ($query) use ($now) {
                        $query->whereDate('shift_date', $now);
                    },
                    'employee.employeeShifts.shift',
                ])->get();
                foreach ($roleUsers as $roleUser) {
                    // 判斷是否有被禁用
                    $userIsEnabled = $roleUser->status;
                    $employeeIsEnabled = $roleUser->employee?->status;
                    // 判斷是否免打卡
                    $isExempt = $roleUser->employee?->employeeShifts
                        ->where('shift.is_exempt', true)
                        ->isNotEmpty();

                    if (
                        $userIsEnabled
                        && $employeeIsEnabled
                        && $roleUser->employee->jobCodes->isNotEmpty()
                    ) {
                        // 檢查當下是否有打卡資料，若無就不需要發給他
                        if (
                            $onlyClockIn
                            && ($roleUser->employee->employeeTimecards->isEmpty() && !$isExempt)
                        ) {
                            continue;
                        }
                        if (is_null($existedIds) || $existedIds->search($roleUser->id) === false) {
                            $userData->push($roleUser);
                        }
                    }
                }
            }

            // 發給所有人
            if ($role->scope == Scope::FACILITY) {
                $roleUsers = $role->users()->with([
                    'employee.employeeTimecards' => function ($query) use ($now) {
                        $query->whereDate('timecard_date', $now);
                    },
                    'employee.employeeShifts' => function ($query) use ($now) {
                        $query->whereDate('shift_date', $now);
                    },
                    'employee.employeeShifts.shift',
                ])->get();
                foreach ($roleUsers as $roleUser) {
                    // 判斷是否有被禁用
                    $userIsEnabled = $roleUser->status;
                    $employeeIsEnabled = $roleUser->employee?->status;
                    // 判斷是否免打卡
                    $isExempt = $roleUser->employee?->employeeShifts
                        ->where('shift.is_exempt', true)
                        ->isNotEmpty();

                    // 檢查當下是否有打卡資料，若無就不需要發給他
                    if (
                        (!$userIsEnabled || !$employeeIsEnabled)
                        || (
                            $onlyClockIn
                            && ($roleUser->employee->employeeTimecards->isEmpty() && !$isExempt)
                        )
                    ) {
                        continue;
                    }
                    if (is_null($existedIds) || $existedIds->search($roleUser->id) === false) {
                        $userData->push($roleUser);
                    }
                }
            }
        }

        // 排除相同的 id
        return $userData->unique('id');
    }
}
