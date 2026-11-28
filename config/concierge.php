<?php

return [

    // Nomor WhatsApp resmi admin: format internasional tanpa "+" (mis. 6281234567890).
    'admin_wa_number' => env('ADMIN_WA_NUMBER'),

    'lead_prefix' => 'LEAD',

    // Rilis dana otomatis: transaksi desain yang tautan berkasnya sudah dikirim mitra tetapi tidak dikonfirmasi pembeli
    // dilepas otomatis setelah sekian hari sejak tautan dikirim. Transaksi bertanda "perlu ditinjau" tidak ikut dilepas.
    'escrow_auto_release_days' => (int) env('ESCROW_AUTO_RELEASE_DAYS', 7),

    // Panel pencairan admin memberi peringatan bila rekening mitra diubah dalam N hari terakhir.
    'bank_change_alert_days' => (int) env('BANK_CHANGE_ALERT_DAYS', 7),

    // Gambar bawaan pratinjau tautan (OpenGraph) bila halaman tidak punya foto. Kosongkan bila tidak dipakai.
    'og' => [
        'default_image' => env('OG_DEFAULT_IMAGE'),
    ],

    // Identitas pada halaman legal (/syarat-ketentuan, /kebijakan-privasi, /kebijakan-refund).
    // Isi lewat .env. draft_notice=true menampilkan penanda "draf" sampai teks ditinjau penasihat hukum.
    'legal' => [
        'company_name' => env('LEGAL_COMPANY_NAME'),
        'company_address' => env('LEGAL_COMPANY_ADDRESS'),
        'contact_email' => env('LEGAL_CONTACT_EMAIL'),
        'contact_phone' => env('LEGAL_CONTACT_PHONE'),
        'updated_at' => env('LEGAL_UPDATED_AT', '2026-11-25'),
        'refund_processing_days' => (int) env('LEGAL_REFUND_PROCESSING_DAYS', 14),
        'draft_notice' => (bool) env('LEGAL_DRAFT_NOTICE', true),
    ],

    // Bila true, mitra yang sudah disetujui dan mengubah nama usaha / nomor izin dikembalikan ke status "pending"
    // untuk ditinjau ulang admin (mitra tidak dapat memakai area mitra sampai disetujui lagi). Bawaan: dimatikan.
    'partner_reverify_on_identity_change' => (bool) env('PARTNER_REVERIFY_ON_IDENTITY_CHANGE', false),

    // Foto cadangan kartu portofolio yang belum punya cover (dipilih berdasarkan id agar konsisten).
    // Ganti/tambah URL sesuai kebutuhan; gambar yang gagal dimuat disembunyikan otomatis.
    'fallback_portfolio_images' => [
        'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
    ],

    // Kartu portofolio menampilkan rentang RAB = estimasi ± persen ini (0 = tampilkan angka tunggal).
    'rab_range_percent' => (float) env('CONCIERGE_RAB_RANGE_PERCENT', 10),

    // true  = tampilan lama masih ada: menu "Arsitek (konsultasi)", tombol "Chat penjual" dan "Bayar booking fee"
    //         langsung di detail properti, serta layanan arsitek di beranda.
    // false = antarmuka concierge murni: seluruh minat diarahkan ke WhatsApp admin.
    'legacy_ui' => (bool) env('CONCIERGE_LEGACY_UI', true),

    // Komisi platform. Persen arsitek dinegosiasikan admin per transaksi dalam rentang min-max.
    'fees' => [
        'property_percent' => 2.0,        // dari HARGA PROPERTI (management fee)
        'architect_default_percent' => 12.5,
        'architect_min_percent' => 10.0,
        'architect_max_percent' => 15.0,  // dari NILAI INVOICE
    ],

    'invoice' => [
        'max_expiry_hours' => 72,
    ],

    // Tautan serah terima berkas hanya boleh ke host berikut (anti-phishing). Tambahkan cloud lain bila perlu.
    'deliverable_hosts' => [
        'drive.google.com',
        'docs.google.com',
        'drive.usercontent.google.com',
    ],
];
