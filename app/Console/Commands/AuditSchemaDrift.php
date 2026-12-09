<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Console\Command;

class AuditSchemaDrift extends Command
{
    protected $signature = 'app:audit-schema-drift
        {--fix : Reconcile detected dual-source schema drift automatically}';

    protected $description = 'Audit (and optionally reconcile) drift between canonical tables and legacy dual-source columns';

    public function handle(): int
    {
        $fix = (bool) $this->option('fix');
        $summary = [
            'role_drift' => 0,
            'role_fixed' => 0,
            'certificate_column_drift' => 0,
            'certificate_column_fixed' => 0,
            'certificate_missing_row' => 0,
            'certificate_row_backfilled' => 0,
            'education_label_drift' => 0,
            'education_label_fixed' => 0,
        ];

        // 1. User legacy role vs Spatie roles
        User::query()->with('roles')->chunkById(200, function ($users) use ($fix, &$summary) {
            foreach ($users as $user) {
                if (! in_array($user->role, User::PORTAL_ROLES, true)) {
                    continue;
                }

                $hasSpatieRole = $user->roles->contains(
                    fn ($role) => $role->name === $user->role && $role->guard_name === 'web'
                );

                if (! $hasSpatieRole) {
                    $summary['role_drift']++;
                    if ($fix && $user->syncPrimaryRole()) {
                        $summary['role_fixed']++;
                    }
                }
            }
        });

        // 2. Canonical certificates table vs legacy applications.nomor_sertifikat & token_verifikasi
        Certificate::query()->with('application')->chunkById(200, function ($certificates) use ($fix, &$summary) {
            foreach ($certificates as $certificate) {
                $app = $certificate->application;
                if (! $app) {
                    continue;
                }

                if ($app->nomor_sertifikat !== $certificate->nomor_sertifikat || $app->token_verifikasi !== $certificate->token_verifikasi) {
                    $summary['certificate_column_drift']++;
                    if ($fix) {
                        $app->update([
                            'nomor_sertifikat' => $certificate->nomor_sertifikat,
                            'token_verifikasi' => $certificate->token_verifikasi,
                        ]);
                        $summary['certificate_column_fixed']++;
                    }
                }
            }
        });

        // 3. Applications with legacy nomor_sertifikat but missing canonical certificates row
        Application::query()
            ->whereNotNull('nomor_sertifikat')
            ->where('nomor_sertifikat', '!=', '')
            ->whereDoesntHave('certificate')
            ->chunkById(200, function ($applications) use ($fix, &$summary) {
                foreach ($applications as $app) {
                    $summary['certificate_missing_row']++;
                    if ($fix) {
                        Certificate::create([
                            'application_id' => $app->id,
                            'nomor_sertifikat' => $app->nomor_sertifikat,
                            'token_verifikasi' => $app->token_verifikasi,
                            'status' => 'active',
                            'published_at' => $app->updated_at ?? now(),
                        ]);
                        $summary['certificate_row_backfilled']++;
                    }
                }
            });

        // 4. Master data FKs (major_id / university_id / school_id) vs legacy text columns
        User::query()
            ->with(['majorDetail', 'university', 'school'])
            ->where(function ($query) {
                $query->where(fn ($q) => $q->whereNotNull('major_id')->where(fn ($m) => $m->whereNull('major')->orWhere('major', '')))
                    ->orWhere(fn ($q) => $q->where(fn ($e) => $e->whereNotNull('university_id')->orWhereNotNull('school_id'))->where(fn ($a) => $a->whereNull('asal_instansi')->orWhere('asal_instansi', '')));
            })
            ->chunkById(200, function ($users) use ($fix, &$summary) {
                foreach ($users as $user) {
                    $updates = [];
                    if ($user->major_id && empty($user->major) && $user->majorDetail) {
                        $updates['major'] = $user->majorDetail->name;
                    }
                    if (empty($user->asal_instansi)) {
                        if ($user->university) {
                            $updates['asal_instansi'] = $user->university->name;
                        } elseif ($user->school) {
                            $updates['asal_instansi'] = $user->school->name;
                        }
                    }

                    if (! empty($updates)) {
                        $summary['education_label_drift']++;
                        if ($fix) {
                            $user->update($updates);
                            $summary['education_label_fixed']++;
                        }
                    }
                }
            });

        $this->table(
            ['Check', 'Detected', 'Fixed'],
            [
                ['Users legacy role vs Spatie role', $summary['role_drift'], $summary['role_fixed']],
                ['Certificates vs legacy Application columns', $summary['certificate_column_drift'], $summary['certificate_column_fixed']],
                ['Applications missing canonical Certificate row', $summary['certificate_missing_row'], $summary['certificate_row_backfilled']],
                ['Users master FK vs legacy education labels', $summary['education_label_drift'], $summary['education_label_fixed']],
            ]
        );

        $totalDrift = $summary['role_drift']
            + $summary['certificate_column_drift']
            + $summary['certificate_missing_row']
            + $summary['education_label_drift'];

        if ($totalDrift === 0) {
            $this->info('No schema drift detected.');
        } elseif ($fix) {
            $this->info("Schema drift audit complete. Reconciled detected drift ({$totalDrift} issue(s) inspected).");
        } else {
            $this->warn("Detected {$totalDrift} schema drift issue(s). Run with --fix to reconcile.");
        }

        return self::SUCCESS;
    }
}
