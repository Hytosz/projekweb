<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds columns only if they don't already exist, so it's safe to run.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // user_id
            if (! Schema::hasColumn('transactions', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id')->index();
            }

            // car_id
            if (! Schema::hasColumn('transactions', 'car_id')) {
                $table->unsignedBigInteger('car_id')->nullable()->after('user_id')->index();
            }

            // amount (numeric)
            if (! Schema::hasColumn('transactions', 'amount')) {
                // decimal with 2 decimals, adjust precision as needed
                $table->decimal('amount', 15, 2)->default(0)->after('car_id');
            }

            // status
            if (! Schema::hasColumn('transactions', 'status')) {
                $table->string('status')->default('pending')->after('amount')->index();
            }

            // proof filename (uploaded file path)
            if (! Schema::hasColumn('transactions', 'proof_filename')) {
                $table->string('proof_filename')->nullable()->after('status');
            }

            // review & rating
            if (! Schema::hasColumn('transactions', 'review')) {
                $table->text('review')->nullable()->after('proof_filename');
            }
            if (! Schema::hasColumn('transactions', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('review');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops columns if they exist. Adjust if you do not want dropping.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('transactions', 'review')) {
                $table->dropColumn('review');
            }
            if (Schema::hasColumn('transactions', 'proof_filename')) {
                $table->dropColumn('proof_filename');
            }
            if (Schema::hasColumn('transactions', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('transactions', 'amount')) {
                $table->dropColumn('amount');
            }
            if (Schema::hasColumn('transactions', 'car_id')) {
                $table->dropColumn('car_id');
            }
            if (Schema::hasColumn('transactions', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
}
