<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    /**
     * Tampilkan daftar user yang menunggu approval admin.
     */
    public function index(): View
    {
        $pendingUsers = User::where('role', 'user')
            ->where('is_active', false)
            ->latest()
            ->get();

        return view('users.approvals.index', compact('pendingUsers'));
    }

    /**
     * Approve akun user.
     */
    public function approve(User $user): RedirectResponse
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'Hanya akun user yang bisa di-approve.');
        }

        $user->update(['is_active' => true]);

        return back()->with('success', 'Akun user berhasil diaktifkan.');
    }

    /**
     * Tolak akun user (hapus akun pending).
     */
    public function reject(User $user): RedirectResponse
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'Hanya akun user yang bisa ditolak.');
        }

        $user->delete();

        return back()->with('success', 'Akun user berhasil ditolak dan dihapus.');
    }
}
