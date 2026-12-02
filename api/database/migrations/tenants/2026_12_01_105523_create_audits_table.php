<?php

use App\Helpers\DatabaseHelper;
use App\Traits\Database\Migration\FacilityDatabaseTrait;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    use FacilityDatabaseTrait;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $table = config('audit.drivers.database.table', 'audits');

        foreach ($this->getExistingFacilityDatabaseNames(true) as $databaseName) {
            DatabaseHelper::switchDatabase('tenant', $databaseName);

            Schema::create($table, function (Blueprint $table) {
                $morphPrefix = config('audit.user.morph_prefix', 'user');

                $table->bigIncrements('id');
                $table->nullableMorphs($morphPrefix);
                $table->string('event');
                $table->morphs('auditable');
                $table->text('old_values')->nullable();
                $table->text('new_values')->nullable();
                $table->text('url')->nullable();
                $table->ipAddress()->nullable();
                $table->string('user_agent', 1023)->nullable();
                $table->string('tags')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $table = config('audit.drivers.database.table', 'audits');

        foreach ($this->getExistingFacilityDatabaseNames(true) as $databaseName) {
            DatabaseHelper::switchDatabase('tenant', $databaseName);

            Schema::drop($table);
        }
    }
};
