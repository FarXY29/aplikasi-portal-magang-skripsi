<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminInstansi\PembimbingLapanganRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PembimbingLapanganController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    public function indexPembimbingLapangan()
    {
        $instansiId = Auth::user()->instansi_id;
        $pembimbing_lapangan = User::where('instansi_id', $instansiId)
            ->portalRole('pembimbing_lapangan')
            ->get();

        return view('admin_instansi.pembimbing_lapangan.index', compact('pembimbing_lapangan'));
    }

    public function storePembimbingLapangan(PembimbingLapanganRequest $request)
    {
        $pembimbing_lapangan = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pembimbing_lapangan',
            'instansi_id' => Auth::user()->instansi_id,
            'nik' => $request->nip,
        ]);
        $pembimbing_lapangan->syncPrimaryRole();

        $this->auditLogService->record('pembimbing_lapangan.created', $pembimbing_lapangan, [
            'target_name' => $pembimbing_lapangan->name,
            'email' => $pembimbing_lapangan->email,
            'instansi_id' => $pembimbing_lapangan->instansi_id,
        ]);

        return back()->with('success', 'Akun Pembimbing Lapangan berhasil dibuat.');
    }

    public function editPembimbingLapangan($id)
    {
        $pembimbing_lapangan = User::where('id', $id)
            ->where('instansi_id', Auth::user()->instansi_id)
            ->portalRole('pembimbing_lapangan')
            ->firstOrFail();

        return view('admin_instansi.pembimbing_lapangan.edit', compact('pembimbing_lapangan'));
    }

    public function updatePembimbingLapangan(PembimbingLapanganRequest $request, $id)
    {
        $pembimbing_lapangan = User::where('id', $id)
            ->where('instansi_id', Auth::user()->instansi_id)
            ->portalRole('pembimbing_lapangan')
            ->firstOrFail();

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'nik' => $request->nip,
        ];

        $before = $pembimbing_lapangan->only(['name', 'email', 'nik']);
        $passwordChanged = $request->filled('password');

        if ($passwordChanged) {
            $data['password'] = Hash::make($request->password);
        }

        $pembimbing_lapangan->update($data);

        $changes = $this->auditLogService->diff($before, $pembimbing_lapangan->only(['name', 'email', 'nik']));
        $this->auditLogService->record('pembimbing_lapangan.updated', $pembimbing_lapangan, array_filter([
            'target_name' => $pembimbing_lapangan->name,
            'email' => $pembimbing_lapangan->email,
            'changes' => $changes,
            'password_changed' => $passwordChanged ?: null,
        ], fn (mixed $v): bool => $v !== null && $v !== []));

        return redirect()->route('dinas.pembimbing_lapangan.index')->with('success', 'Data pembimbing_lapangan berhasil diperbarui.');
    }

    public function destroyPembimbingLapangan($id)
    {
        $user = User::where('id', $id)
            ->where('instansi_id', Auth::user()->instansi_id)
            ->portalRole('pembimbing_lapangan')
            ->firstOrFail();
        if ($user->hasProtectedRecords()) {
            return back()->with('error', 'Pembimbing lapangan tidak dapat dihapus karena masih membimbing peserta magang aktif.');
        }

        $snapshot = [
            'target_name' => $user->name,
            'email' => $user->email,
            'instansi_id' => $user->instansi_id,
        ];
        $deletedMentor = $user;
        $user->delete();

        $this->auditLogService->recordDeleted('pembimbing_lapangan.deleted', $deletedMentor, $snapshot);

        return back()->with('success', 'Akun pembimbing_lapangan dihapus.');
    }
}
