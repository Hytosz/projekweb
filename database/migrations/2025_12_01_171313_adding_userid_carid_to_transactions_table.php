<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingUseridCaridToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // pastikan kolom belum ada
            if (! Schema::hasColumn('transactions', 'user_id')) {
                // unsignedBigInteger agar cocok dengan id default laravel users table
                $table->unsignedBigInteger('user_id')->nullable()->after('id')->index();
            }

            if (! Schema::hasColumn('transactions', 'car_id')) {
                $table->unsignedBigInteger('car_id')->nullable()->after('user_id')->index();
            }

            // jika ingin menambah kolom status/proof/review/rating juga, pastikan sebelumnya
            if (! Schema::hasColumn('transactions', 'status')) {
                $table->string('status')->default('pending')->index()->after('car_id');
            }

            if (! Schema::hasColumn('transactions', 'proof_filename')) {
                $table->string('proof_filename')->nullable()->after('status');
            }

            if (! Schema::hasColumn('transactions', 'review')) {
                $table->text('review')->nullable()->after('proof_filename');
            }

            if (! Schema::hasColumn('transactions', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('review');
            }
        });

        // optional: tambahkan foreign key (jika tabel users/cars pakai unsignedBigInteger sebagai id)
        // letakkan di migration terpisah jika ingin aman; contoh di bawah cuma jika Anda yakin:
        /*
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('car_id')->references('id')->on('cars')->cascadeOnDelete();
        });
        */
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions','rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('transactions','review')) {
                $table->dropColumn('review');
            }
            if (Schema::hasColumn('transactions','proof_filename')) {
                $table->dropColumn('proof_filename');
            }
            if (Schema::hasColumn('transactions','status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('transactions','car_id')) {
                $table->dropColumn('car_id');
            }
            if (Schema::hasColumn('transactions','user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
}
