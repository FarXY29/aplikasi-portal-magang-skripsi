<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DatabaseBackup extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by',
        'type',
        'filename',
        'stored_path',
        'file_size_bytes',
        'checksum_sha256',
        'status',
        'error_message',
        'completed_at',
        'expires_at',
    ];

    protected $casts = [
        'file_size_bytes' => 'integer',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isDownloadable(): bool
    {
        return $this->status === 'completed'
            && ! $this->isExpired()
            && ! empty($this->stored_path)
            && Storage::disk('private')->exists($this->stored_path);
    }

    public function getFileSizeAttribute(): ?string
    {
        $bytes = $this->file_size_bytes;

        if ($bytes === null && $this->stored_path && Storage::disk('private')->exists($this->stored_path)) {
            $bytes = Storage::disk('private')->size($this->stored_path);
        }

        if ($bytes === null) {
            return null;
        }

        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 2).' MB';
    }
}
