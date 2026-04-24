<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('requested_by_user_id')->nullable()->after('book_id')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('return_date');
            $table->timestamp('rejected_at')->nullable()->after('approved_at');
            $table->foreignId('processed_by_user_id')->nullable()->after('rejected_at')->constrained('users')->nullOnDelete();
        });

        // Data pinjaman lama (sebelum fitur approval) dianggap sudah disetujui.
        DB::table('loans')
            ->where('status', 'borrowed')
            ->whereNull('approved_at')
            ->update([
                'approved_at' => DB::raw('created_at'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('requested_by_user_id');
            $table->dropConstrainedForeignId('processed_by_user_id');
            $table->dropColumn(['approved_at', 'rejected_at']);
        });
    }
};
