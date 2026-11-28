<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Rekening pencairan mitra. Aditif dan idempoten; semua kolom nullable. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partner_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('partner_profiles', 'bank_name')) {
                $table->string('bank_name', 100)->nullable();
            }
            if (! Schema::hasColumn('partner_profiles', 'bank_account_number')) {
                $table->string('bank_account_number', 50)->nullable();
            }
            if (! Schema::hasColumn('partner_profiles', 'bank_account_holder')) {
                $table->string('bank_account_holder', 150)->nullable();
            }
            // Kapan rekening terakhir diubah: dipakai admin untuk mewaspadai pengalihan rekening sebelum transfer.
            if (! Schema::hasColumn('partner_profiles', 'bank_account_updated_at')) {
                $table->timestamp('bank_account_updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('partner_profiles', function (Blueprint $table) {
            foreach (['bank_name', 'bank_account_number', 'bank_account_holder', 'bank_account_updated_at'] as $column) {
                if (Schema::hasColumn('partner_profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
