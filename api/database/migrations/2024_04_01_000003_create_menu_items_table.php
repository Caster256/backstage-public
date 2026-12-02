<?php

use App\Traits\Database\Migration\AuthorColumnsTrait;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    use AuthorColumnsTrait;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $permissionTableNames = config('permission.table_names');

        Schema::create('menu_items', function (Blueprint $table) use ($permissionTableNames) {
            $table->id();
            $table
                ->foreignId('menu_id')
                ->comment('menus.id')
                ->constrained('menu')
                ->cascadeOnDelete();
            $table->foreignId('permission_id')
                ->nullable()
                ->comment("{$permissionTableNames['permissions']}.id")
                ->constrained($permissionTableNames['permissions']);
            $table->string('name', 50)->nullable()->comment('name');
            $table->string('icon', 30)->nullable()->comment('icon');
            $table->string('key')->nullable()->comment('key');
            $table->string('url')->nullable()->comment('url');
            $table->tinyInteger('is_external')->default(0)->comment('是否為外部');
            $table->tinyInteger('is_new_page')->default(0)->comment('是否為新頁面');
            $table->tinyInteger('is_show')->default(1)->comment('是否顯示');
            $table->tinyInteger('is_enabled')->default(0)->comment('是否啟用');
            $table->unsignedInteger('lft')->default(0)->comment('left value');
            $table->unsignedInteger('rgt')->default(0)->comment('right value');
            $table->unsignedBigInteger('parent_id')->nullable()->comment('parent menu items id');

            self::authorColumns($table, true);

            $table->index(['lft', 'rgt', 'parent_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu_items');
    }
};
