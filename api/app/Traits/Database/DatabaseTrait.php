<?php

namespace App\Traits\Database;

use App\Models\Schemata;
use App\Models\Tables;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

trait DatabaseTrait
{
    /**
     * Determine if the database exists.
     *
     * @param string $databaseName
     * @return bool
     */
    public function databaseExists(string $databaseName): bool
    {
        return Schemata::where('SCHEMA_NAME', $databaseName)->exists();
    }

    /**
     * Get config database name.
     *
     * @param string $connection
     * @return string
     */
    public function getConfigDatabaseName(string $connection = 'default'): string
    {
        return config("database.connections.{$connection}.database");
    }

    /**
     * Get existing database names.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getExistingDatabaseNames(): Collection
    {
        return Schemata::pluck('SCHEMA_NAME');
    }

    /**
     * Create database
     *
     * @param string $databaseName
     * @return void
     */
    public function createDatabase(string $databaseName): void
    {
        Schema::createDatabase($databaseName);
    }

    /**
     * Get table name
     *
     * @param string $databaseName
     * @return \Illuminate\Support\Collection
     */
    public function getTableNames(string $databaseName): Collection
    {
        return Tables::where('TABLE_SCHEMA', $databaseName)
            ->whereNot('TABLE_NAME', 'migrations')
            ->pluck('TABLE_NAME');
    }

    /**
     * Get table schema
     *
     * @param string $databaseName
     * @param \Illuminate\Support\Collection $tableNames
     * @return array
     */
    public function getTableSchema(string $databaseName, Collection $tableNames): array
    {
        switch_database('payroll_entity', $databaseName);

        $fieldName = 'Create Table';
        $tableSchemas = [];
        foreach ($tableNames as $table) {
            $row = DB::connection('payroll_entity')->select("show create table $table");
            $tableSchemas[$table] = $row[0]->$fieldName;
        }

        return $tableSchemas;
    }

    /**
     * Rename table
     *
     * @param string $destinationDatabaseName
     * @param \Illuminate\Support\Collection $tableNames
     * @param string|null $sourceDatabaseName
     * @return void
     */
    public function renameTable(
        string $destinationDatabaseName,
        Collection $tableNames,
        string|null $sourceDatabaseName = null
    ): void {
        $sourceDatabaseName = $sourceDatabaseName ?? $destinationDatabaseName;
        foreach ($tableNames as $tableName) {
            Schema::rename("$sourceDatabaseName.$tableName", "$destinationDatabaseName.$tableName");
        }
    }

    /**
     * Create table by like
     *
     * @param string $destinationDatabaseName
     * @param \Illuminate\Support\Collection $tableNames
     * @param string $sourceDatabaseName
     * @return void
     */
    public function createTableByLike(
        string $destinationDatabaseName,
        Collection $tableNames,
        string $sourceDatabaseName
    ): void {
        foreach ($tableNames as $tableName) {
            $query = "CREATE TABLE $destinationDatabaseName.$tableName LIKE $sourceDatabaseName.$tableName;";
            DB::statement($query);
        }
    }

    /**
     * Create table by schema
     *
     * @param string $databaseName
     * @param array $tableSchemas
     * @return void
     */
    public function createTableBySchema(string $databaseName, array $tableSchemas): void
    {
        switch_database('payroll_entity', $databaseName);

        foreach ($tableSchemas as $tableSchema) {
            DB::connection('payroll_entity')->statement($tableSchema);
        }
    }

    /**
     * Create table by migrate
     *
     * @param string $databaseName
     * @param string $path
     * @return void
     */
    public function createTableByMigrate(string $databaseName, string $path): void
    {
        Artisan::call("migrate --database=facility --path=$path --force");
        Schema::dropIfExists("$databaseName.migrations");
    }

    /**
     * Drop database
     *
     * @param string $databaseName
     * @return void
     */
    public function dropDatabase(string $databaseName): void
    {
        Schema::dropDatabaseIfExists($databaseName);
    }
}
