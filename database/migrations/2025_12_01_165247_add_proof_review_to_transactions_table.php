<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProofReviewToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration is idempotent: it checks Schema::hasColumn before adding a column,
     * so it will not fail if column already exists.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // proof_filename (bukti pembayaran)
            if (!Schema::hasColumn('transactions', 'proof_filename')) {
                $table->string('proof_filename')->nullable();
            }

            // review (text) dari user
            if (!Schema::hasColumn('transactions', 'review')) {
                $table->text('review')->nullable()->after('proof_filename');
            }

            // rating (1-5)
            if (!Schema::hasColumn('transactions', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('review');
            }

            // status (pending/proses/dikirim/selesai/...) — hanya tambahkan jika belum ada
            if (!Schema::hasColumn('transactions', 'status')) {
                $table->string('status')->default('pending')->index()->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Note: the down() tries to drop columns if they exist. Be careful if other migrations
     * or app code rely on these columns — adapt if necessary.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('transactions', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('transactions', 'review')) {
                $table->dropColumn('review');
            }
            if (Schema::hasColumn('transactions', 'proof_filename')) {
                $table->dropColumn('proof_filename');
            }
        });
    }
}
