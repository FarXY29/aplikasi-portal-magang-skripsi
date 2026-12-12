<?php

declare(strict_types=1);

namespace App\Http\Requests\AdminKota;

use App\Models\User;
use App\Support\AuditEventCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuditLogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPortalRole('admin_kota');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'],
            'preset' => ['nullable', 'string', Rule::in(['all', 'security', 'fraud', 'changes', 'critical'])],
            'category' => ['nullable', 'string', Rule::in(array_keys(AuditEventCatalog::categories()))],
            'severity' => ['nullable', 'string', Rule::in(array_keys(AuditEventCatalog::severities()))],
            'action' => ['nullable', 'string', 'max:120'],
            'model_type' => ['nullable', 'string', 'max:160'],
            'role' => ['nullable', 'string', Rule::in(User::PORTAL_ROLES)],
            'user_id' => ['nullable', 'integer', 'min:1'],
            'ip' => ['nullable', 'string', 'max:45'],
            'auditable_id' => ['nullable', 'string', 'max:64'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'string', Rule::in(['latest', 'oldest', 'severity'])],
            'per_page' => ['nullable', 'integer', Rule::in([15, 20, 50, 100])],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $validated = $this->validated();

        return [
            'search' => isset($validated['search']) ? trim((string) $validated['search']) : '',
            'preset' => (string) ($validated['preset'] ?? 'all'),
            'category' => (string) ($validated['category'] ?? ''),
            'severity' => (string) ($validated['severity'] ?? ''),
            'action' => (string) ($validated['action'] ?? ''),
            'model_type' => (string) ($validated['model_type'] ?? ''),
            'role' => (string) ($validated['role'] ?? ''),
            'user_id' => isset($validated['user_id']) ? (int) $validated['user_id'] : null,
            'ip' => isset($validated['ip']) ? trim((string) $validated['ip']) : '',
            'auditable_id' => isset($validated['auditable_id']) ? trim((string) $validated['auditable_id']) : '',
            'date_from' => (string) ($validated['date_from'] ?? ''),
            'date_to' => (string) ($validated['date_to'] ?? ''),
            'sort' => (string) ($validated['sort'] ?? 'latest'),
            'per_page' => (int) ($validated['per_page'] ?? 20),
        ];
    }
}
