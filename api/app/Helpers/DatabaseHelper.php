<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class DatabaseHelper
{
    /**
     * 切換資料庫連線
     *
     * @param string $connection
     * @param string $databaseName
     *
     * @return void
     */
    public static function switchDatabase(string $connection, string $databaseName): void
    {
        config(["database.connections.$connection.database" => $databaseName]);

        DB::purge($connection);
        DB::reconnect($connection);
    }
}