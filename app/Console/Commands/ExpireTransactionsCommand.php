<?php

namespace App\Console\Commands;

use App\Enums\TransactionStatus;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Menandai tagihan pending yang sudah melewati batas waktu sebagai expired, satu per satu dengan jejak audit.
 * Memakai pola compare-and-set: baris yang sudah dibayar/berubah di antara pembacaan dan penulisan tidak tersentuh.
 * (Pengganti terjadwal untuk payments:expire-stale, yang tetap tersedia untuk eksekusi manual.)
 */
class ExpireTransactionsCommand extends Command
{
    protected $signature = 'concierge:expire-transactions {--dry-run : Tampilkan transaksi yang akan diubah tanpa menyimpan}';

    protected $description = 'Ubah tagihan pending yang melewati batas waktu menjadi expired (dengan jejak audit)';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $count = 0;

        $query = Transaction::query()
            ->where('status', TransactionStatus::Pending->value)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id');

        foreach ($query->lazyById(200) as $transaction) {
            if ($dryRun) {
                $this->line("[dry-run] {$transaction->code} kedaluwarsa {$transaction->expires_at->format('d/m/Y H:i')}");
                $count++;

                continue;
            }

            $affected = Transaction::query()
                ->whereKey($transaction->id)
                ->where('status', TransactionStatus::Pending->value)
                ->where('expires_at', '<=', now())
                ->update(['status' => TransactionStatus::Expired->value, 'updated_at' => now()]);

            if ($affected === 1) {
                $count++;

                Log::info('transactions.expired', [
                    'code' => $transaction->code,
                    'type' => $transaction->type->value,
                    'buyer_id' => $transaction->user_id,
                    'payee_id' => $transaction->payee_id,
                    'amount' => (float) $transaction->amount,
                    'expires_at' => $transaction->expires_at->toIso8601String(),
                ]);
            }
        }

        $this->info($dryRun ? "{$count} transaksi akan dikedaluwarsakan." : "{$count} transaksi dikedaluwarsakan.");

        return self::SUCCESS;
    }
}
