<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Harden database_backups table for scheduled backups, compression,
     * file size tracking, and SHA-256 integrity checksums.
     */
    public function up(): void
    {
        if (! Schema::hasTable('database_backups')) {
            return;
        }

        Schema::table('database_backups', function (Blueprint $table) {
            $table->dropForeign(['requested_by']);
        });

        Schema::table('database_backups', function (Blueprint $table) {
            $table->unsignedBigInteger('requested_by')->nullable()->change();
            $table->foreign('requested_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            if (! Schema::hasColumn('database_backups', 'type')) {
                $table->string('type', 20)->default('manual')->after('requested_by');
            }
            if (! Schema::hasColumn('database_backups', 'file_size_bytes')) {
                $table->unsignedBigInteger('file_size_bytes')->nullable()->after('stored_path');
            }
            if (! Schema::hasColumn('database_backups', 'checksum_sha256')) {
                $table->string('checksum_sha256', 64)->nullable()->after('file_size_bytes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('database_backups')) {
            return;
        }

        Schema::table('database_backups', function (Blueprint $table) {
            if (Schema::hasColumn('database_backups', 'checksum_sha256')) {
                $table->dropColumn('checksum_sha256');
            }
            if (Schema::hasColumn('database_backups', 'file_size_bytes')) {
                $table->dropColumn('file_size_bytes');
            }
            if (Schema::hasColumn('database_backups', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
