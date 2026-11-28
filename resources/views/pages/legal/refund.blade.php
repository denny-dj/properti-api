@php
    $legal = (array) config('concierge.legal', []);
    $releaseDays = (int) config('concierge.escrow_auto_release_days', 7);
    $refundDays = (int) ($legal['refund_processing_days'] ?? 14);
    $invoiceHours = (int) config('payments.expiry_hours', 24);
@endphp
<x-legal-page title="Kebijakan Refund" subtitle="Pembatalan, pengembalian booking fee, dan pelepasan dana pembayaran desain.">
    <section>
        <h2 class="text-lg font-bold text-slate-900">1. Prinsip umum</h2>
        <p class="mt-2">Semua pembayaran dilakukan melalui tautan resmi Platform dan tercatat atas nama transaksi Anda. Ketentuan khusus (misalnya nominal yang dapat dikembalikan) disampaikan oleh Admin Concierge secara tertulis sebelum Anda membayar, dan dicatat pada tagihan atau percakapan resmi. Kebijakan ini berlaku bersama <a href="{{ route('legal.terms') }}" class="font-semibold text-blue-700 hover:underline">Syarat &amp; Ketentuan</a>.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">2. Tagihan dan masa berlaku</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Tagihan berlaku sekitar {{ $invoiceHours }} jam sejak diterbitkan, kecuali admin menetapkan lain pada tagihan.</li>
            <li>Tagihan yang kedaluwarsa otomatis tidak berlaku dan unit/layanan yang tertahan dilepas kembali.</li>
            <li>Bila Anda terlanjur membayar setelah tagihan kedaluwarsa, hubungi Admin Concierge dengan menyertakan bukti pembayaran agar dapat diaktifkan ulang atau dikembalikan.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">3. Booking fee / tanda jadi properti</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Booking fee menahan unit untuk Anda dan merupakan bagian dari proses transaksi, bukan biaya tambahan.</li>
            <li>Bila transaksi tidak dapat dilanjutkan karena sebab di pihak penjual atau unit tidak lagi tersedia, Anda berhak atas pengembalian sesuai ketentuan yang disampaikan admin sebelum pembayaran.</li>
            <li>Bila Anda membatalkan, nominal yang dikembalikan mengikuti kesepakatan tertulis yang tercatat pada tagihan atau percakapan resmi dengan admin.</li>
            <li>Bila transaksi berlanjut hingga akad, booking fee diperhitungkan sebagai bagian dari pembayaran sesuai kesepakatan.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">4. Paket desain siap bangun dan penahanan dana</h2>
        <p class="mt-2">Pembayaran desain ditahan oleh Platform dan baru dilepas kepada Mitra setelah berkas diserahkan. Alurnya:</p>
        <ol class="mt-2 list-decimal space-y-1 pl-5">
            <li>Anda membayar melalui tautan resmi; Mitra diberi tahu untuk menyerahkan berkas.</li>
            <li>Mitra mengirim tautan berkas (misalnya Google Drive). Anda memeriksa kelengkapan dan kesesuaian berkas.</li>
            <li>Bila sudah sesuai, tekan <em>Konfirmasi Penerimaan Berkas</em>; dana dilepas ke saldo Mitra.</li>
            <li>Bila Anda tidak mengonfirmasi dan tidak mengajukan keberatan dalam <strong class="font-mono text-slate-800">{{ $releaseDays }} hari</strong> sejak tautan dikirim, dana dilepas otomatis kepada Mitra.</li>
            <li>Bila berkas tidak lengkap atau tidak sesuai, hubungi Admin Concierge <strong class="text-slate-800">sebelum batas waktu tersebut</strong>. Transaksi yang sedang ditinjau tidak dilepas otomatis sampai ada keputusan.</li>
        </ol>
        <p class="mt-2">Penahanan dana ini merupakan mekanisme operasional Platform dan bukan layanan rekening bersama (escrow) dari lembaga keuangan terpisah.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">5. Desain custom dan survei</h2>
        <p class="mt-2">Tanda jadi desain custom mengikuti penawaran tertulis. Bila Anda membatalkan sebelum pekerjaan dimulai, pengembalian mengikuti ketentuan penawaran tersebut. Bila pekerjaan sudah berjalan, bagian yang telah dikerjakan dapat diperhitungkan sesuai kesepakatan.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">6. Proses pengembalian dana</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Pengembalian dilakukan melalui metode pembayaran asal bila memungkinkan, atau transfer bank atas nama pembayar.</li>
            <li>Estimasi waktu proses hingga <strong class="font-mono text-slate-800">{{ $refundDays }} hari kerja</strong> setelah pengembalian disetujui; waktu dana tiba dapat bergantung pada bank atau penerbit kartu.</li>
            <li>Biaya yang dikenakan penyedia pembayaran dan tidak dapat ditarik kembali dapat diperhitungkan, dan akan diinformasikan sebelum Anda membayar.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">7. Hal yang tidak dapat dikembalikan</h2>
        <p class="mt-2">Pengembalian dapat ditolak untuk pembayaran yang dilakukan di luar kanal resmi Platform, penyalahgunaan atau penipuan, berkas yang telah dikonfirmasi diterima, serta pembatalan yang tidak sesuai ketentuan yang disepakati.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">8. Cara mengajukan</h2>
        <p class="mt-2">Hubungi Admin Concierge melalui WhatsApp atau kontak di bawah, dengan menyebutkan kode transaksi, alasan, dan bukti pendukung. Kami menanggapi pengajuan secepatnya dan memberi kabar mengenai keputusan beserta estimasi waktu pengembalian.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">9. Penyelesaian sengketa</h2>
        <p class="mt-2">Bila Anda tidak sepakat dengan keputusan, Anda dapat meminta peninjauan ulang oleh admin senior. Penyelesaian lebih lanjut mengikuti bagian penyelesaian sengketa pada Syarat &amp; Ketentuan.</p>
    </section>
</x-legal-page>
