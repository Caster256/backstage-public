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
        Schema::create('communications', function (Blueprint $table) {
            $table->id();
            $table->morphs('model');
            $table->tinyInteger('method')->comment('通訊方式');
            $table->text('identifier')->comment('通訊識別碼');
            $table->boolean('is_primary')->default(0)->comment('是否為主要的，0: 否、1: 是');
            $table->dateTime('verified_at')->nullable()->comment('驗證時間');

            self::authorColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
};
