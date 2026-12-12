<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Services\AuditLogService;
use App\Support\AuditEventCatalog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;

class RecordAuthAuditLog
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    public function handleLogin(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditLogService->record(
            action: 'auth.login',
            auditable: $event->user,
            metadata: [
                'email' => $event->user->email,
                'role' => $event->user->getPrimaryPortalRole() ?? $event->user->role,
                'guard' => $event->guard,
                'remember' => $event->remember,
            ],
            userId: (int) $event->user->getKey(),
        );
    }

    public function handleFailed(Failed $event): void
    {
        $user = $event->user instanceof User ? $event->user : null;
        $email = is_array($event->credentials) ? ($event->credentials['email'] ?? null) : null;

        $this->auditLogService->record(
            action: 'auth.login_failed',
            auditable: $user,
            metadata: array_filter([
                'email' => is_scalar($email) ? (string) $email : null,
                'guard' => $event->guard,
                'user_found' => $user !== null,
            ], fn (mixed $v): bool => $v !== null),
            userId: $user ? (int) $user->getKey() : null,
            severity: AuditEventCatalog::SEVERITY_WARNING,
        );
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditLogService->record(
            action: 'auth.logout',
            auditable: $event->user,
            metadata: [
                'email' => $event->user->email,
                'guard' => $event->guard,
            ],
            userId: (int) $event->user->getKey(),
        );
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditLogService->record(
            action: 'auth.password_reset',
            auditable: $event->user,
            metadata: [
                'email' => $event->user->email,
            ],
            userId: (int) $event->user->getKey(),
            severity: AuditEventCatalog::SEVERITY_WARNING,
        );
    }

    public function handleRegistered(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditLogService->record(
            action: 'auth.registered',
            auditable: $event->user,
            metadata: [
                'email' => $event->user->email,
                'role' => $event->user->getPrimaryPortalRole() ?? $event->user->role,
            ],
            userId: (int) $event->user->getKey(),
        );
    }

    /**
     * @return array<class-string, string>
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'handleLogin',
            Failed::class => 'handleFailed',
            Logout::class => 'handleLogout',
            PasswordReset::class => 'handlePasswordReset',
            Registered::class => 'handleRegistered',
        ];
    }
}
