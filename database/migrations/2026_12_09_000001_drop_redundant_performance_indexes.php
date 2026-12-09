<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop redundant/duplicate B-tree indexes that are already covered by
     * unique constraints or composite leftmost-prefix indexes.
     */
    public function up(): void
    {
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                if (Schema::hasIndex('attendances', 'attendances_application_date_idx')) {
                    $table->dropIndex('attendances_application_date_idx');
                }
                if (Schema::hasIndex('attendances', 'attendances_application_id_date_index')) {
                    $table->dropIndex('attendances_application_id_date_index');
                }
                if (Schema::hasIndex('attendances', 'attendances_date_index')) {
                    $table->dropIndex('attendances_date_index');
                }
            });
        }

        if (Schema::hasTable('daily_logs')) {
            Schema::table('daily_logs', function (Blueprint $table) {
                if (Schema::hasIndex('daily_logs', 'daily_logs_application_id_tanggal_index')) {
                    $table->dropIndex('daily_logs_application_id_tanggal_index');
                }
            });
        }

        if (Schema::hasTable('applications')) {
            Schema::table('applications', function (Blueprint $table) {
                if (Schema::hasIndex('applications', 'applications_status_index')) {
                    $table->dropIndex('applications_status_index');
                }
                if (Schema::hasIndex('applications', 'applications_created_at_idx')) {
                    $table->dropIndex('applications_created_at_idx');
                }
                if (Schema::hasIndex('applications', 'applications_internship_position_id_index')) {
                    $table->dropIndex('applications_internship_position_id_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                if (! Schema::hasIndex('attendances', 'attendances_application_date_idx')) {
                    $table->index(['application_id', 'date'], 'attendances_application_date_idx');
                }
                if (! Schema::hasIndex('attendances', 'attendances_application_id_date_index')) {
                    $table->index(['application_id', 'date'], 'attendances_application_id_date_index');
                }
                if (! Schema::hasIndex('attendances', 'attendances_date_index')) {
                    $table->index('date', 'attendances_date_index');
                }
            });
        }

        if (Schema::hasTable('daily_logs')) {
            Schema::table('daily_logs', function (Blueprint $table) {
                if (! Schema::hasIndex('daily_logs', 'daily_logs_application_id_tanggal_index')) {
                    $table->index(['application_id', 'tanggal'], 'daily_logs_application_id_tanggal_index');
                }
            });
        }

        if (Schema::hasTable('applications')) {
            Schema::table('applications', function (Blueprint $table) {
                if (! Schema::hasIndex('applications', 'applications_status_index')) {
                    $table->index('status', 'applications_status_index');
                }
                if (! Schema::hasIndex('applications', 'applications_created_at_idx')) {
                    $table->index('created_at', 'applications_created_at_idx');
                }
            });
        }
    }
};
