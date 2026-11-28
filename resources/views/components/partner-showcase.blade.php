{{-- Etalase identitas mitra (arsitek/developer) dari partner_profiles. Dipakai di detail properti & portofolio. --}}
@props(['profile' => null, 'fallbackName' => null, 'label' => 'Mitra'])
@php
    $name = $profile?->business_name ?? $fallbackName;
    $isArchitect = $profile?->partner_type?->value === 'architect';
    $logo = $profile?->logo_url ?? \App\Support\AvatarGenerator::dataUri((string) $name);

    // Hanya tautan http(s) yang ditampilkan (data lama bisa berisi skema lain).
    $externalUrl = $profile?->portfolio_url;
    $externalUrl = $externalUrl && preg_match('#^https?://#i', $externalUrl) ? $externalUrl : null;
@endphp
@if ($name)
    <div {{ $attributes->merge(['class' => 'rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm']) }}>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>

        <div class="mt-4 flex items-start gap-4">
            <img src="{{ $logo }}" alt="Logo {{ $name }}" loading="lazy" class="h-16 w-16 shrink-0 rounded-2xl bg-slate-50 object-contain ring-1 ring-slate-200">
            <div class="min-w-0">
                <h3 class="truncate text-lg font-bold text-slate-900">{{ $name }}</h3>
                <p class="text-sm text-slate-500">{{ $isArchitect ? 'Studio arsitek' : 'Developer / agen properti' }}</p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    @if ($profile?->isApproved())
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                            <x-icon name="shield" class="h-3.5 w-3.5" /> Terverifikasi
                        </span>
                    @endif
                    @if ($profile?->city)
                        <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-500"><x-icon name="pin" class="h-3.5 w-3.5" /> {{ $profile->city }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if ($profile?->license_number)
            <div class="mt-4 rounded-2xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $isArchitect ? 'No. IAI / Registrasi' : 'No. Izin Usaha' }}</p>
                <p class="mt-0.5 font-mono text-sm font-medium text-slate-800">{{ $profile->license_number }}</p>
            </div>
        @endif

        @if ($profile?->description)
            <div class="mt-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $isArchitect ? 'Filosofi studio' : 'Profil developer' }}</p>
                <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($profile->description, 420) }}</p>
            </div>
        @endif

        @if ($externalUrl)
            <a href="{{ $externalUrl }}" target="_blank" rel="noopener noreferrer nofollow"
               class="mt-5 inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Lihat portofolio eksternal <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        @endif
    </div>
@endif
