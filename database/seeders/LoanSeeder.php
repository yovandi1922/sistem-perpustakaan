<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Loan;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        // Dummy: pinjam buku id 1 oleh member id 1 dan sesuaikan stok.
        DB::transaction(function () {
            Loan::create([
                'member_id' => 1,
                'book_id' => 1,
                'loan_date' => now()->subDays(2),
                'due_date' => now()->addDays(5),
                'return_date' => null,
                'status' => 'borrowed',
                'approved_at' => now()->subDays(2),
            ]);

            Book::whereKey(1)->decrement('stock');
        });
    }
}
