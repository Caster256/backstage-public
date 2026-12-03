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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('account', 100)->comment('帳號')->unique();
            $table->string('re486', 255)->comment('密碼');
            $table->string('name', 400)->comment('姓名');
            $table->tinyInteger('gender')->nullable()->comment('性別，0: 男性、1: 女性、2: 其他');
            $table->date('birth')->nullable()->comment('生日');
            $table->date('enable_date')->nullable()->comment('啟用日期');
            $table->date('disable_date')->nullable()->comment('終止日期');
            $table->foreignId('current_tenant_id')->nullable()->comment('目前登入的 tenants.id');
            $table->boolean('is_enabled')->default(true)->comment('是否啟用');
            $table->boolean('is_super_admin')->default(false)->comment('是否為超級管理員');
            $table->text('remark')->nullable()->comment('備註');
            $table->text('otp_secret')->nullable()->comment('OTP 密鑰');
            $table->rememberToken();
            $table->string('name_sortable')->nullable()->index()->comment('名字排序用');

            self::authorColumns($table);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
