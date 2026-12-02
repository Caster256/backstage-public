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
        Schema::create('tenant_details', function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId('tenant_id')
                ->constrained('tenants')
                ->cascadeOnDelete();
            $table->string('database_name')->comment('資料庫名稱');
            $table->string('host')->nullable()->comment('主機位置');
            $table->string('port')->nullable()->comment('port');
            $table->string('username')->nullable()->comment('帳號');
            $table->string('re486')->nullable()->comment('密碼');
            $table->boolean('is_enabled')->default(true)->comment('是否啟用');

            self::authorColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_details');
    }
};
