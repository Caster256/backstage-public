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
            // 尚未實作多租戶，tenant_id 固定為 null
            'tenant_id' => null,
            'name' => fake()->unique()->lexify('role-????????'),
            'code' => fake()->unique()->lexify('code-????????'),
            'guard_name' => PermissionService::GUARD_NAME,
            'remarks' => null,
            'is_enabled' => true,
        ];
    }
}
