<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Berikan akses penuh kepada Super Admin Kota untuk semua aksi.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasPortalRole('admin_kota')) {
            return true;
        }

        return null;
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail lamaran/peserta magang ini.
     */
    public function view(User $user, Application $application): bool
    {
        if ($user->hasPortalRole('peserta')) {
            return (int) $user->id === (int) $application->user_id;
        }

        if ($user->hasPortalRole('pembimbing_lapangan')) {
            return $application->pembimbing_lapangan_id !== null
                && (int) $user->id === (int) $application->pembimbing_lapangan_id;
        }

        if ($user->hasPortalRole('admin_instansi')) {
            $instansiId = $application->position?->instansi_id;

            return $instansiId !== null
                && $user->instansi_id !== null
                && (int) $user->instansi_id === (int) $instansiId;
        }

        if ($user->hasPortalRole('pembimbing')) {
            return $application->user
                && $application->user->pembimbing_sekolah_id !== null
                && (int) $user->id === (int) $application->user->pembimbing_sekolah_id;
        }

        return false;
    }

    /**
     * Tentukan apakah pembimbing lapangan diizinkan melakukan penilaian akhir (grading) mahasiswa magang ini.
     */
    public function grade(User $user, Application $application): bool
    {
        return $user->hasPortalRole('pembimbing_lapangan')
            && $user->hasPortalPermission('input-grading')
            && $application->pembimbing_lapangan_id !== null
            && (int) $user->id === (int) $application->pembimbing_lapangan_id
            && in_array($application->status_value, ['diterima', 'selesai'], true);
    }

    /**
     * Tentukan apakah admin instansi diizinkan mengelola peserta aktif (assign mentor, keluarkan, selesaikan).
     */
    public function manageActiveIntern(User $user, Application $application): bool
    {
        $instansiId = $application->position?->instansi_id;

        return $user->hasPortalRole('admin_instansi')
            && $user->hasPortalPermission('approve-lamaran')
            && $instansiId !== null
            && $user->instansi_id !== null
            && (int) $user->instansi_id === (int) $instansiId;
    }

    /**
     * Tentukan apakah pengguna dapat memvalidasi logbook atau absensi peserta ini.
     */
    public function validateRecords(User $user, Application $application): bool
    {
        if ($user->hasPortalRole('pembimbing_lapangan')) {
            return $user->hasPortalPermission('batch-approve-logbook')
                && $user->hasPortalPermission('verify-attendance')
                && $application->pembimbing_lapangan_id !== null
                && (int) $user->id === (int) $application->pembimbing_lapangan_id;
        }

        if ($user->hasPortalRole('admin_instansi')) {
            $instansiId = $application->position?->instansi_id;

            return $user->hasPortalPermission('batch-approve-logbook')
                && $user->hasPortalPermission('verify-attendance')
                && $instansiId !== null
                && $user->instansi_id !== null
                && (int) $user->instansi_id === (int) $instansiId;
        }

        return false;
    }
}
