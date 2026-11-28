@php
    $legal = (array) config('concierge.legal', []);
    $company = $legal['company_name'] ?: config('app.name');
@endphp
<x-legal-page title="Kebijakan Privasi" subtitle="Bagaimana kami mengumpulkan, memakai, dan melindungi data pribadi Anda.">
    <section>
        <h2 class="text-lg font-bold text-slate-900">1. Pengendali data</h2>
        <p class="mt-2">{{ $company }} ("Kami") bertindak sebagai pengendali data pribadi atas data yang diproses melalui Platform. Kebijakan ini disusun dengan memperhatikan Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">2. Data yang kami kumpulkan</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><strong class="text-slate-800">Data akun:</strong> nama, email, nomor HP/WhatsApp, kata sandi (disimpan dalam bentuk hash), dan foto profil bila diunggah.</li>
            <li><strong class="text-slate-800">Data prospek:</strong> nama, nomor HP, anggaran, rencana pembayaran, dan catatan yang Anda berikan saat berkonsultasi atau meminta jadwal survei.</li>
            <li><strong class="text-slate-800">Data pengajuan KPR:</strong> penghasilan bulanan, plafon dan tenor yang diinginkan, hanya bila Anda mengajukannya dan menyetujui pembagian data.</li>
            <li><strong class="text-slate-800">Data transaksi:</strong> kode transaksi, nominal, metode, dan status pembayaran. Data kartu dan kredensial pembayaran diproses oleh penyedia pembayaran dan tidak disimpan di server Kami.</li>
            <li><strong class="text-slate-800">Data Mitra:</strong> nama usaha, nomor izin/registrasi, alamat, logo, tautan portofolio, serta rekening bank untuk pencairan dana.</li>
            <li><strong class="text-slate-800">Data teknis:</strong> alamat IP, jenis perangkat/peramban, dan catatan aktivitas untuk keamanan dan pencegahan penyalahgunaan.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">3. Tujuan dan dasar pemrosesan</h2>
        <p class="mt-2">Kami memakai data untuk: membuat dan mengamankan akun; menghubungkan Anda dengan Admin Concierge dan Mitra; memproses pembayaran dan pencairan; meneruskan pengajuan KPR ke bank rekanan; mengirim email transaksi dan keamanan; mencegah penipuan; serta memenuhi kewajiban hukum. Dasar pemrosesan adalah persetujuan Anda, pelaksanaan perjanjian, kewajiban hukum, dan kepentingan yang sah Kami dalam menjaga keamanan layanan.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">4. Pihak yang menerima data</h2>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><strong class="text-slate-800">Penyedia pembayaran (Midtrans):</strong> untuk memproses transaksi.</li>
            <li><strong class="text-slate-800">Bank rekanan KPR:</strong> hanya bila Anda mengajukan KPR dan memberikan persetujuan eksplisit.</li>
            <li><strong class="text-slate-800">Mitra terkait:</strong> informasi seperlunya agar transaksi dapat dijalankan, misalnya nama pembeli pada pesanan desain.</li>
            <li><strong class="text-slate-800">Penyedia infrastruktur:</strong> hosting, email, dan layanan pesan yang membantu operasional Platform.</li>
            <li><strong class="text-slate-800">Layanan pihak ketiga pada tampilan:</strong> font, peta, dan gambar ilustrasi dapat dimuat dari server pihak ketiga yang menerima alamat IP peramban Anda.</li>
        </ul>
        <p class="mt-2">Kami tidak menjual data pribadi Anda. Pembagian ke pihak lain di luar daftar ini hanya dilakukan atas persetujuan Anda atau permintaan sah dari pihak berwenang.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">5. Data rekening Mitra</h2>
        <p class="mt-2">Rekening bank Mitra hanya digunakan untuk pencairan dana dan dapat dilihat oleh administrator yang berwenang. Perubahan rekening memerlukan konfirmasi kata sandi dan memicu email pemberitahuan kepada pemilik akun.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">6. Foto dan berkas yang Anda unggah</h2>
        <p class="mt-2">Foto profil dan logo diproses ulang saat diunggah: ukuran disesuaikan dan metadata (termasuk data lokasi pada foto ponsel) dihapus. Berkas hasil desain diserahkan lewat tautan penyimpanan cloud milik Mitra dan berada di luar kendali Kami.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">7. Penyimpanan dan penghapusan</h2>
        <p class="mt-2">Data disimpan selama akun aktif dan selama diperlukan untuk tujuan di atas. Data transaksi dapat disimpan lebih lama untuk memenuhi kewajiban pencatatan keuangan dan hukum. Setelah tidak diperlukan, data dihapus atau dianonimkan.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">8. Keamanan</h2>
        <p class="mt-2">Kami menerapkan langkah teknis dan organisasi yang wajar: koneksi terenkripsi, hash kata sandi, pembatasan akses berdasarkan peran, pencatatan aktivitas penting, dan pencabutan token saat kata sandi diganti. Tidak ada sistem yang sepenuhnya bebas risiko; bila terjadi insiden yang berdampak pada data Anda, Kami akan memberi tahu sesuai ketentuan yang berlaku.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">9. Hak Anda</h2>
        <p class="mt-2">Anda berhak mengakses, memperbaiki, melengkapi, meminta salinan, menghapus, serta menarik persetujuan atas pemrosesan data pribadi Anda, dan mengajukan keberatan atas pemrosesan tertentu. Sebagian data dapat diubah sendiri melalui halaman <a href="{{ route('profile') }}" class="font-semibold text-blue-700 hover:underline">Pengaturan Profil</a>; untuk permintaan lain, hubungi kontak di bawah. Penarikan persetujuan tidak memengaruhi pemrosesan yang telah berlangsung dan dapat membatasi layanan tertentu.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">10. Sesi dan cookie</h2>
        <p class="mt-2">Kami memakai cookie sesi dan keamanan yang diperlukan agar Anda tetap masuk dan terlindungi dari penyalahgunaan formulir. Cookie tersebut tidak dipakai untuk iklan lintas situs.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">11. Anak di bawah umur</h2>
        <p class="mt-2">Platform tidak ditujukan bagi anak di bawah 18 tahun. Bila Anda mengetahui anak memberikan data tanpa persetujuan orang tua/wali, hubungi Kami agar data dapat dihapus.</p>
    </section>

    <section>
        <h2 class="text-lg font-bold text-slate-900">12. Perubahan kebijakan</h2>
        <p class="mt-2">Kebijakan ini dapat diperbarui. Tanggal pembaruan terakhir tercantum di bagian atas halaman, dan perubahan material akan diberitahukan melalui Platform atau email.</p>
    </section>
</x-legal-page>
