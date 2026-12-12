<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add SoftDeletes (deleted_at) to core domain tables so accidental
     * deletions never cascade-wipe historical internship records or certificates.
     */
    public function up(): void
    {
        foreach (['instansis', 'internship_positions', 'applications', 'users'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->softDeletes();
                    $table->index('deleted_at', "{$tableName}_deleted_at_idx");
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['users', 'applications', 'internship_positions', 'instansis'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasIndex($tableName, "{$tableName}_deleted_at_idx")) {
                        $table->dropIndex("{$tableName}_deleted_at_idx");
                    }
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
