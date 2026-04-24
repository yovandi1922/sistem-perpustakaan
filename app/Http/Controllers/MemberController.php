<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // Tampilkan daftar anggota
    public function index()
    {
        $members = Member::with('user')->get();
        return view('members.index', compact('members'));
    }

    // Tampilkan form tambah anggota
    public function create()
    {
        return view('members.create');
    }

    // Simpan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
                'is_active' => true,
            ]);

            Member::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
            ]);
        });

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    // Tampilkan detail anggota
    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    // Tampilkan form edit anggota
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // Update data anggota
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($member->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($member, $validated) {
            $user = $member->user;

            if (! $user) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password'] ?? 'password123'),
                    'role' => 'user',
                    'is_active' => true,
                ]);

                $member->user_id = $user->id;
            } else {
                $user->name = $validated['name'];
                $user->email = $validated['email'];

                if (! empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();
            }

            $member->update([
                'user_id' => $member->user_id,
                'name' => $validated['name'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
            ]);
        });

        return redirect()->route('members.index')->with('success', 'Anggota berhasil diupdate!');
    }

    // Hapus anggota
    public function destroy(Member $member)
    {
        DB::transaction(function () use ($member) {
            $user = $member->user;
            $member->delete();

            // Jika anggota terkait akun user, hapus akun agar tidak jadi data yatim.
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
