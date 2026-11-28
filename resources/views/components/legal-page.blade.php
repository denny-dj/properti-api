{{-- Kerangka halaman legal bergaya editorial. Isi halaman dikirim lewat slot. --}}
@props(['title', 'subtitle' => null])
@php
    $legal = (array) config('concierge.legal', []);
    $links = [['legal.terms', 'Syarat & Ketentuan'], ['legal.privacy', 'Kebijakan Privasi'], ['legal.refund', 'Kebijakan Refund']];
@endphp
<x-layouts.app :title="$title">
    <div class="bg-slate-50/50 py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Legal &amp; Kepatuhan</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-3 text-base text-slate-500">{{ $subtitle }}</p>
            @endif
            <p class="mt-4 text-xs text-slate-400">Terakhir diperbarui: <span class="font-mono">{{ $legal['updated_at'] ?? '-' }}</span></p>

            @if (! empty($legal['draft_notice']))
                <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                    Dokumen ini adalah draf. Teks perlu ditinjau penasihat hukum dan dilengkapi identitas perusahaan sebelum dinyatakan final.
                </div>
            @endif

            <div class="mt-8 space-y-8 rounded-3xl border border-slate-200/80 bg-white p-6 text-sm leading-relaxed text-slate-600 shadow-sm sm:p-10">
                {{ $slot }}
            </div>

            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                @foreach ($links as [$route, $label])
                    <a href="{{ route($route) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-50">{{ $label }}</a>
                @endforeach
            </div>

            <div class="mt-6 rounded-3xl border border-slate-200/80 bg-white p-6 text-sm text-slate-600 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penyelenggara &amp; kontak</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $legal['company_name'] ?: config('app.name') }}</p>
                @if (! empty($legal['company_address']))<p>{{ $legal['company_address'] }}</p>@endif
                @if (! empty($legal['contact_email']))<p>Email: <span class="font-mono">{{ $legal['contact_email'] }}</span></p>@endif
                @if (! empty($legal['contact_phone']))<p>Telepon/WhatsApp: <span class="font-mono">{{ $legal['contact_phone'] }}</span></p>@endif
            </div>
        </div>
    </div>
</x-layouts.app>
