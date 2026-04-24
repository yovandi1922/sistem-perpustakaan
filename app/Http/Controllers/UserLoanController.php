<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserLoanController extends Controller
{
    /**
     * Riwayat pinjaman milik user yang sedang login.
     */
    public function index(Request $request): View
    {
        $member = Member::where('user_id', $request->user()->id)->first();

        $loans = collect();
        if ($member) {
            $loans = Loan::with('book')
                ->where('member_id', $member->id)
                ->latest('loan_date')
                ->get();
        }

        return view('user.loans.index', compact('loans'));
    }

    /**
     * Proses peminjaman buku oleh user login.
     */
    public function store(Request $request, Book $book): RedirectResponse
    {
        $member = Member::where('user_id', $request->user()->id)->first();

        if (! $member || trim((string) $member->address) === '' || trim((string) $member->phone) === '') {
            return redirect()->route('user.loans.index')->with('error', 'Profil anggota belum lengkap. Hubungi admin untuk melengkapi alamat dan telepon.');
        }

        DB::transaction(function () use ($request, $book) {
            $lockedBook = Book::whereKey($book->id)->firstOrFail();
            $member = Member::where('user_id', $request->user()->id)->firstOrFail();

            $hasOpenLoan = Loan::where('member_id', $member->id)
                ->where('book_id', $lockedBook->id)
                ->whereNull('return_date')
                ->where(function ($query) {
                    $query->whereNull('rejected_at');
                })
                ->exists();

            if ($hasOpenLoan) {
                throw ValidationException::withMessages([
                    'book' => 'Anda sudah memiliki pengajuan/pinjaman aktif untuk buku ini.',
                ]);
            }

            Loan::create([
                'member_id' => $member->id,
                'book_id' => $lockedBook->id,
                'requested_by_user_id' => $request->user()->id,
                'loan_date' => now(),
                'status' => 'borrowed',
                'approved_at' => null,
                'rejected_at' => null,
            ]);
        });

        return redirect()->route('user.loans.index')->with('success', 'Pengajuan pinjam berhasil dikirim. Menunggu approval admin.');
    }
}
