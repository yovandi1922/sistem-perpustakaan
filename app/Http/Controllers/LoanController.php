<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // Tampilkan daftar peminjaman
    public function index()
    {
        $loans = Loan::with(['member', 'book'])->get();
        return view('loans.index', compact('loans'));
    }

    // Tampilkan form peminjaman
    public function create()
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();
        return view('loans.create', compact('members', 'books'));
    }

    // Simpan transaksi peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'loan_days' => 'required|integer|min:1|max:30',
        ]);
        DB::transaction(function () use ($request) {
            $book = Book::whereKey($request->book_id)->lockForUpdate()->firstOrFail();

            if ($book->stock < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku habis, pilih buku lain.',
                ]);
            }

            Loan::create([
                'member_id' => $request->member_id,
                'book_id' => $request->book_id,
                'loan_date' => now(),
                'due_date' => now()->addDays((int) $request->loan_days),
                'status' => 'borrowed',
                'approved_at' => now(),
                'processed_by_user_id' => $request->user()->id,
            ]);

            // Kurangi stok buku
            $book->decrement('stock');
        });
        return redirect()->route('loans.index')->with('success', 'Transaksi peminjaman berhasil!');
    }

    // Approve permintaan pinjaman user
    public function approve(Request $request, Loan $loan)
    {
        if (! $loan->isPendingApproval()) {
            return redirect()->route('loans.index')->with('error', 'Permintaan ini sudah diproses.');
        }

        DB::transaction(function () use ($loan, $request) {
            $book = Book::whereKey($loan->book_id)->lockForUpdate()->firstOrFail();

            if ($book->stock < 1) {
                throw ValidationException::withMessages([
                    'loan' => 'Stok buku habis, tidak bisa approve.',
                ]);
            }

            $loan->update([
                'approved_at' => now(),
                'rejected_at' => null,
                'due_date' => now()->addDays(7),
                'processed_by_user_id' => $request->user()->id,
            ]);

            $book->decrement('stock');
        });

        return redirect()->route('loans.index')->with('success', 'Permintaan pinjaman berhasil di-approve.');
    }

    // Tolak permintaan pinjaman user
    public function reject(Request $request, Loan $loan)
    {
        if (! $loan->isPendingApproval()) {
            return redirect()->route('loans.index')->with('error', 'Permintaan ini sudah diproses.');
        }

        $loan->update([
            'rejected_at' => now(),
            'processed_by_user_id' => $request->user()->id,
        ]);

        return redirect()->route('loans.index')->with('success', 'Permintaan pinjaman ditolak.');
    }

    // Tampilkan detail peminjaman
    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    // Proses pengembalian buku
    public function returnBook(Loan $loan)
    {
        if ($loan->isPendingApproval() || $loan->rejected_at !== null) {
            return redirect()->route('loans.index')->with('error', 'Pinjaman belum aktif atau sudah ditolak.');
        }

        if ($loan->status === 'returned') {
            return redirect()->route('loans.index')->with('error', 'Buku sudah dikembalikan!');
        }
        DB::transaction(function () use ($loan) {
            $loan->update([
                'status' => 'returned',
                'return_date' => now(),
            ]);
            // Tambah stok buku
            $loan->book->increment('stock');
        });
        return redirect()->route('loans.index')->with('success', 'Buku berhasil dikembalikan!');
    }

    // Hapus transaksi peminjaman
    public function destroy(Loan $loan)
    {
        // Jika masih dipinjam dan transaksi dihapus, stok dikembalikan agar konsisten.
        if ($loan->status === 'borrowed' && $loan->approved_at !== null && $loan->rejected_at === null) {
            $loan->book()->increment('stock');
        }

        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
