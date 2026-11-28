# Snippet untuk `resources/views/components/layouts/app.blade.php`

Paket ini **tidak menimpa** layout. Sisipkan dua potongan berikut secara manual.

## 1. Pratinjau tautan (OpenGraph)

Di dalam `<head>`, tepat **sebelum** baris `@vite([...])`:

```blade
    @stack('meta')
```

Tanpa baris ini halaman tetap berfungsi, tetapi tag `og:*` tidak muncul dan `ProductionReadinessTest` untuk OpenGraph akan gagal.

## 2. Tautan legal di footer

Di dalam `<footer>`, setelah paragraf yang berisi tautan "Daftar sebagai mitra", tambahkan:

```blade
        <p class="flex flex-wrap gap-x-4 gap-y-1">
            <a href="{{ route('legal.terms') }}" class="hover:underline">Syarat &amp; Ketentuan</a>
            <a href="{{ route('legal.privacy') }}" class="hover:underline">Kebijakan Privasi</a>
            <a href="{{ route('legal.refund') }}" class="hover:underline">Kebijakan Refund</a>
        </p>
```

Setelah itu: `php artisan view:clear`.
