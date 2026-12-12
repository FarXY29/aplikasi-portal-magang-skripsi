<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('audit_logs', 'category')) {
                $table->string('category', 50)->default('system')->after('action');
            }
            if (! Schema::hasColumn('audit_logs', 'severity')) {
                $table->string('severity', 20)->default('info')->after('category');
            }
            if (! Schema::hasColumn('audit_logs', 'summary')) {
                $table->string('summary', 255)->nullable()->after('severity');
            }
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('created_at', 'audit_logs_created_at_index');
            $table->index(['category', 'created_at'], 'audit_logs_category_created_at_index');
            $table->index(['severity', 'created_at'], 'audit_logs_severity_created_at_index');
            $table->index(['ip_address', 'created_at'], 'audit_logs_ip_created_at_index');
        });

        // Backfill category & severity for pre-existing audit logs
        $this->backfillExistingRows();
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_created_at_index');
            $table->dropIndex('audit_logs_category_created_at_index');
            $table->dropIndex('audit_logs_severity_created_at_index');
            $table->dropIndex('audit_logs_ip_created_at_index');

            $columns = array_filter(
                ['category', 'severity', 'summary'],
                fn (string $column): bool => Schema::hasColumn('audit_logs', $column)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }

    private function backfillExistingRows(): void
    {
        $categoryMappings = [
            'auth.%' => 'auth',
            'user.%' => 'users',
            'profile.%' => 'users',
            'pembimbing_lapangan.%' => 'users',
            'instansi.%' => 'instansi',
            'lowongan.%' => 'lowongan',
            'application.%' => 'application',
            'attendance.%' => 'attendance',
            'daily_log.%' => 'logbook',
            'certificate.%' => 'certificate',
            'major.%' => 'master_data',
            'major_category.%' => 'master_data',
            'system_settings.%' => 'system',
            'database_backup.%' => 'system',
            'audit_trail.%' => 'system',
        ];

        foreach ($categoryMappings as $pattern => $category) {
            DB::table('audit_logs')
                ->where('action', 'like', $pattern)
                ->update(['category' => $category]);
        }

        $criticalActions = [
            'attendance.fraud.blocked',
            'attendance.impossible_travel',
            'certificate.revoked',
            'application.expelled',
            'database_backup.failed',
        ];

        $warningActions = [
            'auth.login_failed',
            'auth.password_changed',
            'auth.password_reset',
            'user.role_changed',
            'user.deleted',
            'instansi.deleted',
            'instansi.kiosk_token_regenerated',
            'attendance.fraud.flagged',
            'attendance.location.anomaly',
            'attendance.request.replayed',
            'attendance.dispute_rejected',
            'application.rejected',
            'application.cancelled',
            'database_backup.downloaded',
            'database_backup.deleted',
            'profile.deleted',
        ];

        DB::table('audit_logs')->whereIn('action', $criticalActions)->update(['severity' => 'critical']);
        DB::table('audit_logs')->whereIn('action', $warningActions)->update(['severity' => 'warning']);
    }
};
