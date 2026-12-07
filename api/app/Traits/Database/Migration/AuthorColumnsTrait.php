<?php

namespace App\Traits\Database\Migration;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

trait AuthorColumnsTrait
{
    /**
     * 加入作者欄位
     *
     * @param \Illuminate\Database\Schema\Blueprint $table
     * @param bool $useSoftDelete
     *
     * @return void
     */
    protected static function authorColumns(Blueprint $table, bool $useSoftDelete = false): void
    {
        $table->foreignId('created_by')->nullable()->comment('建立者');
        $table->foreignId('updated_by')->nullable()->comment('修改者');
        if ($useSoftDelete) {
            $table->foreignId('deleted_by')->nullable()->comment('刪除者');
        }

        $table->timestamp('created_at')->useCurrent()->comment('建立時間');
        $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->comment('修改時間');
        if ($useSoftDelete) {
            $table->timestamp('deleted_at')->nullable()->comment('刪除時間');
        }
    }

    /**
     * 移除作者欄位
     *
     * @param \Illuminate\Database\Schema\Blueprint $table
     * @param bool $useSoftDelete
     *
     * @return void
     */
    protected static function dropAuthorColumns(Blueprint $table, bool $useSoftDelete = false): void
    {
        $table->dropColumn(['created_by', 'updated_by', 'created_at', 'updated_at']);

        if ($useSoftDelete) {
            $table->dropColumn(['deleted_at', 'deleted_by']);
        }
    }
}