<?php

namespace Database\Seeders;

use App\Enums\Menu\Type;
use App\Models;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Type::names()->each(function ($name) {
            Models\Menu::firstOrCreate(
                [
                    'name' => $name
                ],
            );
        });
    }
}
