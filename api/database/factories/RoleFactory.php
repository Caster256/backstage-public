<?php

namespace Database\Factories;

use App\Models\Role;
use App\Services\Backstage\Permission\PermissionService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 啟用多租戶時才有 tenant_id，目前固定為 null
            ...(config('permission.teams') ? ['tenant_id' => null] : []),
            'name' => fake()->unique()->lexify('role-????????'),
            'code' => fake()->unique()->lexify('code-????????'),
            'guard_name' => PermissionService::GUARD_NAME,
            'remarks' => null,
            'is_enabled' => true,
        ];
    }
}
