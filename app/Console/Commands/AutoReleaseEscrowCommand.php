<?php

namespace App\Console\Commands;

use App\Repositories\Contracts\ConciergeTransactionRepositoryInterface;
use App\Services\DeliverableService;
use Illuminate\Console\Command;

/**
 * Melepas dana desain secara otomatis: pembeli tidak mengonfirmasi dalam ESCROW_AUTO_RELEASE_DAYS hari
 * sejak tautan berkas dikirim. Transaksi yang ditandai "perlu ditinjau" (sengketa) selalu dilewati.
 */
class AutoReleaseEscrowCommand extends Command
{
    protected $signature = 'concierge:auto-release-escrow {--dry-run : Tampilkan transaksi yang akan dilepas tanpa menyimpan} {--days= : Timpa ESCROW_AUTO_RELEASE_DAYS}';

    protected $description = 'Lepas otomatis dana desain yang tidak dikonfirmasi pembeli dalam batas hari yang ditentukan';

    public function handle(ConciergeTransactionRepositoryInterface $transactions, DeliverableService $deliverables): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $days = max(1, (int) ($this->option('days') ?: config('concierge.escrow_auto_release_days', 7)));
        $cutoff = now()->subDays($days);
        $count = 0;

        foreach ($transactions->lazyDueForAutoRelease($cutoff) as $transaction) {
            if ($dryRun) {
                $this->line("[dry-run] {$transaction->code} tautan dikirim {$transaction->deliverable_submitted_at->format('d/m/Y H:i')}");
                $count++;

                continue;
            }

            if ($deliverables->autoRelease($transaction, $days)) {
                $count++;
            }
        }

        $this->info($dryRun
            ? "{$count} transaksi akan dilepas otomatis (batas {$days} hari)."
            : "{$count} transaksi dilepas otomatis (batas {$days} hari).");

        return self::SUCCESS;
    }
}
