<?php

use App\Helpers\DatabaseHelper;
use App\Traits\Database\Migration\FacilityDatabaseTrait;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    use FacilityDatabaseTrait;

    public function up(): void
    {
        foreach ($this->getExistingFacilityDatabaseNames(true) as $databaseName) {
            DatabaseHelper::switchDatabase('tenant', $databaseName);

            Schema::create('media', function (Blueprint $table) {
                $table->id();

                $table->morphs('model');
                $table->uuid()->nullable()->unique();
                $table->string('collection_name');
                $table->string('name');
                $table->string('file_name');
                $table->string('mime_type')->nullable();
                $table->string('disk');
                $table->string('conversions_disk')->nullable();
                $table->unsignedBigInteger('size');
                $table->json('manipulations');
                $table->json('custom_properties');
                $table->json('generated_conversions');
                $table->json('responsive_images');
                $table->unsignedInteger('order_column')->nullable()->index();

                $table->nullableTimestamps();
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
        foreach ($this->getExistingFacilityDatabaseNames(true) as $databaseName) {
            DatabaseHelper::switchDatabase('tenant', $databaseName);

            Schema::drop('media');
        }
    }
};
