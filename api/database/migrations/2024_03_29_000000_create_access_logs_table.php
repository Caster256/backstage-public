<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('model');
            $table->string('account', 100)->comment('帳號');
            $table->ipAddress()->nullable()->comment('ip 位址');
            $table->text('user_agent')->nullable()->comment('使用者代理');
            $table->text('context')->nullable()->comment('登入資訊');
            $table->boolean('success')->default(0)->comment('是否登入成功，0: 否、1: 是');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
