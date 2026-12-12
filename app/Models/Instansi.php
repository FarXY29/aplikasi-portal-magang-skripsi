<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Instansi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_dinas',
        'singkatan',
        'kode_unit_kerja',
        'alamat',
        'contact_whatsapp',
        'email',
        'nama_pejabat',
        'nip_pejabat',
        'jabatan_pejabat',
        'max_total_quota',
        'jam_mulai_masuk',
        'jam_mulai_pulang',
        'latitude',
        'longitude',
        'radius_absen',
        'qr_absensi_enabled',
        'kiosk_token',
        'ttd_kepala', // Kolom Tanda Tangan Kepala Dinas
    ];

    protected $casts = [
        'qr_absensi_enabled' => 'boolean',
        'radius_absen' => 'integer',
    ];

    /**
     * Pastikan instansi memiliki kiosk_token rahasia untuk display Kiosk publik/lobi.
     */
    public function ensureKioskToken(): string
    {
        if (empty($this->kiosk_token)) {
            $this->kiosk_token = Str::random(32);
            $this->save();
        }

        return $this->kiosk_token;
    }

    /**
     * Dapatkan singkatan dinas resmi, dengan fallback akronim nama dinas.
     */
    public function getSingkatanAttribute($value): string
    {
        if (! empty($value)) {
            return strtoupper($value);
        }

        $nama = trim($this->nama_dinas ?? '');
        if (empty($nama)) {
            return 'INSTANSI';
        }

        $words = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', '', $nama));
        $acronym = '';
        foreach ($words as $w) {
            if (strlen($w) > 0 && ! in_array(strtolower($w), ['dan', 'di', 'ke', 'dari', 'kota', 'pemerintah'])) {
                $acronym .= strtoupper($w[0]);
            }
        }

        return ! empty($acronym) ? substr($acronym, 0, 15) : 'INSTANSI';
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($instansi) {
            if (! $instansi->isForceDeleting()) {
                return;
            }

            $instansi->users()->withTrashed()->get()->each->forceDelete();
            $instansi->positions()->withTrashed()->get()->each->forceDelete();
        });
    }

    /**
     * Cek apakah instansi memiliki peserta magang aktif atau sertifikat aktif yang tidak boleh dihapus.
     */
    public function hasProtectedRecords(): bool
    {
        $positionIds = $this->positions()->withTrashed()->pluck('id');
        if ($positionIds->isEmpty()) {
            return false;
        }

        return Application::query()
            ->whereIn('internship_position_id', $positionIds)
            ->where(function ($query) {
                $query->where('status', 'diterima')
                    ->orWhereHas('certificate', fn ($c) => $c->where('status', 'active'));
            })
            ->exists();
    }

    // Relasi: Satu INSTANSI punya banyak Posisi Magang
    public function positions()
    {
        return $this->hasMany(InternshipPosition::class);
    }

    // Relasi: Satu INSTANSI punya banyak User (Admin Dinas/Pembimbing Lapangan)
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function applications()
    {
        // Menghubungkan INSTANSI langsung ke Application melewati InternshipPosition
        return $this->hasManyThrough(
            Application::class,
            InternshipPosition::class,
            'instansi_id',                // Foreign key di tabel internship_positions
            'internship_position_id', // Foreign key di tabel applications
            'id',                     // Local key di tabel instansis
            'id'                      // Local key di tabel internship_positions
        );
    }
}
