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
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique()->comment('名稱');
            $table->smallInteger('type')->comment('類型');
            $table->string('code')->nullable()->comment('代碼');
            $table->boolean('is_enabled')->default(true)->comment('是否啟用');

            self::authorColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
