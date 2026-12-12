<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Support\AuditEventCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request, AuditLogService $auditLogService): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Terminate other active browser sessions on other devices
        Auth::logoutOtherDevices($validated['password']);

        $auditLogService->record(
            action: 'auth.password_changed',
            auditable: $user,
            metadata: [
                'email' => $user->email,
                'other_sessions_terminated' => true,
            ],
            userId: (int) $user->getKey(),
            severity: AuditEventCatalog::SEVERITY_WARNING,
        );

        return back()->with('status', 'password-updated');
    }
}
