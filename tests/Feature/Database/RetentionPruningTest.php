<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\AttendanceAttempt;
use App\Models\AttendanceFraudEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class RetentionPruningTest extends TestCase
{
    use DatabaseTransactions;

    public function test_attendance_attempt_pruning_only_deletes_old_clean_attempts(): void
    {
        config(['database.prune_clean_attempts_days' => 180]);

        $user = User::factory()->create(['role' => 'peserta']);

        $oldClean = AttendanceAttempt::create([
            'user_id' => $user->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now()->subDays(200),
            'risk_score' => 0,
            'fraud_status' => 'clean',
        ]);
        DB::table('attendance_attempts')->where('id', $oldClean->id)->update(['created_at' => now()->subDays(200)]);

        $recentClean = AttendanceAttempt::create([
            'user_id' => $user->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now()->subDays(10),
            'risk_score' => 0,
            'fraud_status' => 'clean',
        ]);

        $oldFlagged = AttendanceAttempt::create([
            'user_id' => $user->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now()->subDays(200),
            'risk_score' => 80,
            'fraud_status' => 'flagged',
        ]);
        DB::table('attendance_attempts')->where('id', $oldFlagged->id)->update(['created_at' => now()->subDays(200)]);

        $oldWithEvent = AttendanceAttempt::create([
            'user_id' => $user->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now()->subDays(200),
            'risk_score' => 0,
            'fraud_status' => 'clean',
        ]);
        DB::table('attendance_attempts')->where('id', $oldWithEvent->id)->update(['created_at' => now()->subDays(200)]);
        AttendanceFraudEvent::create([
            'attendance_attempt_id' => $oldWithEvent->id,
            'code' => 'IMPOSSIBLE_TRAVEL',
            'severity' => 'high',
            'score_delta' => 40,
        ]);

        $this->artisan('model:prune', ['--model' => [AttendanceAttempt::class]])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('attendance_attempts', ['id' => $oldClean->id]);
        $this->assertDatabaseHas('attendance_attempts', ['id' => $recentClean->id]);
        $this->assertDatabaseHas('attendance_attempts', ['id' => $oldFlagged->id]);
        $this->assertDatabaseHas('attendance_attempts', ['id' => $oldWithEvent->id]);
    }

    public function test_notifications_prune_supports_dry_run_and_preserves_unread_and_recent(): void
    {
        $user = User::factory()->create(['role' => 'peserta']);

        $oldReadId = (string) Str::uuid();
        $recentReadId = (string) Str::uuid();
        $oldUnreadId = (string) Str::uuid();

        DB::table('notifications')->insert([
            [
                'id' => $oldReadId,
                'type' => 'App\\Notifications\\TestNotification',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'data' => json_encode(['msg' => 'old read']),
                'read_at' => now()->subDays(120),
                'created_at' => now()->subDays(120),
                'updated_at' => now()->subDays(120),
            ],
            [
                'id' => $recentReadId,
                'type' => 'App\\Notifications\\TestNotification',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'data' => json_encode(['msg' => 'recent read']),
                'read_at' => now()->subDays(10),
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
            [
                'id' => $oldUnreadId,
                'type' => 'App\\Notifications\\TestNotification',
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'data' => json_encode(['msg' => 'old unread']),
                'read_at' => null,
                'created_at' => now()->subDays(120),
                'updated_at' => now()->subDays(120),
            ],
        ]);

        $this->artisan('notifications:prune', ['--days' => 90, '--dry-run' => true])
            ->assertExitCode(0);
        $this->assertDatabaseHas('notifications', ['id' => $oldReadId]);

        $this->artisan('notifications:prune', ['--days' => 90])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('notifications', ['id' => $oldReadId]);
        $this->assertDatabaseHas('notifications', ['id' => $recentReadId]);
        $this->assertDatabaseHas('notifications', ['id' => $oldUnreadId]);
    }
}
