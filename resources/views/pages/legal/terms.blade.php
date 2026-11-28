@php
    $legal = (array) config('concierge.legal', []);
    $company = $legal['company_name'] ?: config('app.name');
    $platform = config('app.name');
@endphp
<x-legal-page title="Syarat & Ketentuan" subtitle="Aturan penggunaan platform jual beli properti dan konsultasi arsitektur.">
    <section>
        <h2 class="text-lg font-bold text-slate-900">1. Definisi dan penerimaan</h2>
        <p class="mt-2">"Platform" adalah situs dan layanan {{ $platform }} yang diselenggarakan oleh {{ $company }} ("Kami"). "Pengguna" adalah setiap orang yang mengakses atau mendaftar di Platform. "Mitra" adalah developer, agen properti, atau arsitek yang telah diverifikasi dan menawarkan properti atau jasa desain. "Admin Concierge" adalah tim Kami yang mendampingi proses konsultasi dan pembayaran. Dengan mengakses atau menggunakan Platform, Anda menyatakan telah membaca dan menyetujui ketentuan ini.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">2. Peran Platform</h2>
        <p class="mt-2">Platform adalah penyedia layanan perantara dan pendampingan (concierge). Jual beli properti dan perjanjian jasa desain terjadi antara Pengguna dan Mitra. Kami tidak menjadi pihak dalam perjanjian tersebut, tetapi berupaya menyaring Mitra dan listing, mendampingi komunikasi, serta memproses pembayaran melalui kanal resmi. Informasi listing berasal dari Mitra; Kami meninjau listing sebelum tayang, tetapi Pengguna tetap dianjurkan memeriksa dokumen, legalitas, dan kondisi fisik sebelum bertransaksi.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">3. Akun Pengguna</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Anda wajib memberikan data yang benar dan menjaga kerahasiaan kata sandi.</li>
            <li>Anda bertanggung jawab atas seluruh aktivitas yang terjadi melalui akun Anda.</li>
            <li>Beberapa layanan membutuhkan email yang sudah diverifikasi.</li>
            <li>Segera hubungi Kami bila Anda menduga akun disalahgunakan.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">4. Layanan Properti</h2>
        <p class="mt-2">Pengguna dapat mencari listing, berkonsultasi dengan Admin Concierge melalui WhatsApp, meminta jadwal survei, dan membayar booking fee atau tanda jadi melalui tautan pembayaran resmi. Ketersediaan unit dan harga dapat berubah sewaktu-waktu sampai transaksi dikonfirmasi. Booking fee menahan unit sesuai ketentuan yang diinformasikan pada tagihan dan pada <a href="{{ route('legal.refund') }}" class="font-semibold text-blue-700 hover:underline">Kebijakan Refund</a>.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">5. Layanan Arsitek dan Desain</h2>
        <p class="mt-2">Platform menyediakan dua jalur: (A) pembelian paket desain siap bangun dengan berkas final yang diserahkan melalui tautan penyimpanan cloud, dan (B) desain custom atau survei dengan pembayaran tanda jadi di awal. Estimasi RAB yang ditampilkan bersifat indikatif dan dapat berubah menurut lokasi, material, dan spesifikasi; angka final ditetapkan setelah survei dan kesepakatan tertulis. Dana pembayaran desain dilepas ke Mitra setelah Pengguna mengonfirmasi penerimaan berkas atau sesuai ketentuan rilis otomatis pada Kebijakan Refund.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">6. Simulasi KPR dan Pengajuan Pembiayaan</h2>
        <p class="mt-2">Simulasi KPR bersifat perkiraan dan bukan penawaran, persetujuan, atau jaminan dari bank. Persetujuan kredit sepenuhnya merupakan kewenangan bank. Bila Anda mengajukan minat KPR, Anda menyetujui data yang Anda berikan diteruskan kepada bank rekanan sebagaimana dijelaskan pada <a href="{{ route('legal.privacy') }}" class="font-semibold text-blue-700 hover:underline">Kebijakan Privasi</a>.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">7. Pembayaran</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Pembayaran diproses oleh penyedia layanan pembayaran pihak ketiga (Midtrans) melalui metode yang tersedia, seperti virtual account, kartu, dan dompet digital.</li>
            <li>Bayarlah hanya melalui tautan resmi yang dikirim oleh Platform atau Admin Concierge. Jangan mentransfer ke rekening pribadi Mitra atau pihak mana pun; pembayaran di luar Platform tidak mendapat perlindungan dari Kami.</li>
            <li>Tagihan memiliki batas waktu bayar dan menjadi tidak berlaku setelah kedaluwarsa.</li>
            <li>Pembayaran dianggap diterima setelah status lunas tercatat pada Platform.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">8. Biaya dan komisi</h2>
        <p class="mt-2">Pengguna tidak dikenai biaya tambahan di luar nominal yang tercantum pada tagihan. Kami menerima komisi atau management fee dari Mitra atas transaksi yang diproses melalui Platform, sesuai kesepakatan dengan Mitra.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">9. Kewajiban Mitra</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li>Menyediakan data usaha, legalitas, dan listing yang benar, lengkap, dan terkini.</li>
            <li>Menyerahkan berkas desain atau properti sesuai yang dijanjikan dan memperbarui profil bila ada perubahan.</li>
            <li>Tidak mengalihkan pembayaran ke luar Platform untuk transaksi yang berasal dari Platform.</li>
            <li>Menjaga komunikasi yang sopan dan tidak menyesatkan.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">10. Larangan</h2>
        <p class="mt-2">Dilarang memberikan informasi palsu, menyalahgunakan akun atau tautan pembayaran, mengunggah konten yang melanggar hukum atau hak pihak lain, mengganggu keamanan sistem, menyalin data Platform secara massal tanpa izin, atau menggunakan Platform untuk penipuan.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">11. Konten dan hak kekayaan intelektual</h2>
        <p class="mt-2">Pengguna dan Mitra tetap memiliki hak atas konten yang diunggah, dan memberi Kami lisensi terbatas untuk menampilkannya di Platform dan materi promosinya. Merek, tampilan, dan perangkat lunak Platform adalah milik Kami atau pemberi lisensinya. Desain yang dibeli tunduk pada ketentuan lisensi penggunaan yang disepakati dengan Mitra.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">12. Batas tanggung jawab</h2>
        <p class="mt-2">Sejauh diizinkan hukum, Kami tidak bertanggung jawab atas kerugian tidak langsung, ketidakakuratan informasi yang bersumber dari Mitra, atau gangguan layanan di luar kendali wajar Kami. Hal ini tidak membatasi hak Pengguna sebagai konsumen berdasarkan peraturan perundang-undangan yang berlaku.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">13. Penangguhan dan penghentian</h2>
        <p class="mt-2">Kami dapat menangguhkan atau menutup akun, serta menurunkan listing, bila terdapat pelanggaran ketentuan, indikasi penipuan, atau permintaan dari pihak berwenang. Pengguna dapat meminta penutupan akun kapan saja melalui kontak di bawah, dengan memperhatikan transaksi yang masih berjalan.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">14. Hukum yang berlaku dan penyelesaian sengketa</h2>
        <p class="mt-2">Ketentuan ini tunduk pada hukum Republik Indonesia. Perselisihan diselesaikan terlebih dahulu secara musyawarah. Bila tidak tercapai kesepakatan, perselisihan diselesaikan melalui pengadilan negeri yang berwenang, tanpa mengurangi hak Pengguna untuk mengajukan pengaduan kepada lembaga perlindungan konsumen.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">15. Perubahan ketentuan</h2>
        <p class="mt-2">Kami dapat memperbarui ketentuan ini dari waktu ke waktu. Perubahan material akan diberitahukan melalui Platform atau email. Penggunaan Platform setelah perubahan berlaku berarti Anda menyetujui ketentuan terbaru.</p>
    </section>
</x-legal-page>
