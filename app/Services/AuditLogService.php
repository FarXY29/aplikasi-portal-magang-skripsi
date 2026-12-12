<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Support\AuditEventCatalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class AuditLogService
{
    /**
     * Kunci sensitif yang WAJIB disamarkan (redacted) bila pernah terbawa ke metadata audit.
     *
     * @var array<int, string>
     */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'password_admin',
        'secret',
        'remember_token',
        'kiosk_token',
        'api_key',
        'access_token',
        'refresh_token',
        'csrf_token',
        '_token',
        'auth_token',
        'private_key',
        'authorization',
        'cookie',
    ];

    private const MAX_STRING_LENGTH = 1000;

    /**
     * Rekam satu entri audit trail dengan sanitasi metadata & resolusi kategori/severity otomatis.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        string $action,
        ?Model $auditable = null,
        array $metadata = [],
        ?int $userId = null,
        ?string $severity = null,
        ?string $category = null,
        ?string $summary = null,
        ?string $auditableType = null,
        int|string|null $auditableId = null,
    ): AuditLog {
        $resolvedType = $auditable ? $auditable::class : $auditableType;
        $resolvedId = $auditable ? $auditable->getKey() : $auditableId;
        $sanitizedMetadata = $this->sanitizeMetadata($metadata);
        $meta = AuditEventCatalog::resolve($action);

        $resolvedCategory = $category ?? $meta['category'];
        $resolvedSeverity = $severity ?? $meta['severity'];
        $resolvedSummary = $summary ?? AuditEventCatalog::buildSummary(
            $action,
            $resolvedType,
            $resolvedId,
            $sanitizedMetadata
        );

        return AuditLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'category' => $resolvedCategory,
            'severity' => $resolvedSeverity,
            'summary' => Str::limit($resolvedSummary, 250),
            'auditable_type' => $resolvedType,
            'auditable_id' => $resolvedId,
            'metadata' => $sanitizedMetadata !== [] ? $sanitizedMetadata : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Rekam penghapusan model dengan tetap mempertahankan auditable_type & auditable_id.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function recordDeleted(
        string $action,
        Model $deletedModel,
        array $metadata = [],
        ?int $userId = null,
        ?string $severity = null,
        ?string $summary = null,
    ): AuditLog {
        return $this->record(
            action: $action,
            auditable: null,
            metadata: $metadata,
            userId: $userId,
            severity: $severity,
            summary: $summary,
            auditableType: $deletedModel::class,
            auditableId: $deletedModel->getKey(),
        );
    }

    /**
     * Hitung perubahan terstruktur before -> after untuk kolom yang benar-benar berubah.
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @param  array<int, string>  $only
     * @param  array<int, string>  $ignore
     * @return array<string, array{old: mixed, new: mixed}>
     */
    public function diff(array $before, array $after, array $only = [], array $ignore = []): array
    {
        $defaultIgnore = ['updated_at', 'created_at', 'remember_token', 'password'];
        $ignoredKeys = array_flip(array_merge($defaultIgnore, $ignore));
        $keys = $only !== [] ? $only : array_values(array_unique(array_merge(array_keys($before), array_keys($after))));

        $changes = [];

        foreach ($keys as $key) {
            if (isset($ignoredKeys[$key])) {
                continue;
            }

            $oldVal = $before[$key] ?? null;
            $newVal = $after[$key] ?? null;

            if ($this->normalizeComparable($oldVal) === $this->normalizeComparable($newVal)) {
                continue;
            }

            $changes[$key] = [
                'old' => $this->isSensitiveKey((string) $key) ? '[REDACTED]' : $this->sanitizeValue($oldVal),
                'new' => $this->isSensitiveKey((string) $key) ? '[REDACTED]' : $this->sanitizeValue($newVal),
            ];
        }

        return $changes;
    }

    /**
     * @param  array<string, mixed>  $metadata
     * @return array<string, mixed>
     */
    public function sanitizeMetadata(array $metadata): array
    {
        $result = [];

        foreach ($metadata as $key => $value) {
            $keyStr = (string) $key;

            if ($this->isSensitiveKey($keyStr)) {
                $result[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $result[$key] = $this->sanitizeMetadata($value);

                continue;
            }

            $result[$key] = $this->sanitizeValue($value);
        }

        return $result;
    }

    private function isSensitiveKey(string $key): bool
    {
        $normalized = strtolower($key);

        if (in_array($normalized, self::SENSITIVE_KEYS, true)) {
            return true;
        }

        return str_contains($normalized, 'password') && $normalized !== 'password_changed' && $normalized !== 'password_updated';
    }

    private function sanitizeValue(mixed $value): mixed
    {
        if (is_string($value) && mb_strlen($value) > self::MAX_STRING_LENGTH) {
            return Str::limit($value, self::MAX_STRING_LENGTH, '… [truncated]');
        }

        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        return $value;
    }

    private function normalizeComparable(mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return (string) $value->value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_bool($value)) {
            return $value;
        }

        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (string) (float) $value;
        }

        return is_scalar($value) ? (string) $value : json_encode($value);
    }
}
