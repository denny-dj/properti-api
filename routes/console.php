<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ---------- Tugas terjadwal (butuh cron: * * * * * php artisan schedule:run) ----------

// Transaksi pending yang melewati batas waktu -> expired (melepas tahanan properti)
Schedule::command('concierge:expire-transactions')->everyFifteenMinutes()->withoutOverlapping();

// Dana desain yang tidak dikonfirmasi pembeli dilepas otomatis setelah ESCROW_AUTO_RELEASE_DAYS hari sejak tautan dikirim.
Schedule::command('concierge:auto-release-escrow')->hourly()->withoutOverlapping();

// Kebersihan data
Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('sanctum:prune-expired --hours=24')->daily();
Schedule::command('auth:clear-resets')->daily();
