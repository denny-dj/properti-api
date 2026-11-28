<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
    <div class="mb-8 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-500 shadow-2xs">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-900"></span>
            <span>Kemitraan Terkurasi</span>
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Daftar sebagai mitra</h1>
        <p class="mx-auto mt-1.5 max-w-lg text-xs sm:text-sm text-slate-500">
            Akun mitra akan diverifikasi administrator sebelum dapat memposting properti atau layanan.
        </p>
    </div>

    <form wire:submit="register" class="space-y-8 rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
        {{-- Pilihan Jenis Kemitraan --}}
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Saya adalah</p>
            <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border p-3.5 text-xs font-bold transition-all {{ $partner_type === 'seller' ? 'border-slate-900 bg-slate-900 text-white shadow-2xs' : 'border-slate-200 bg-slate-50/50 text-slate-700 hover:border-slate-300 hover:bg-white' }}">
                    <input type="radio" wire:model.live="partner_type" value="seller" class="h-4 w-4 border-slate-300 text-slate-900 focus:ring-slate-900/20">
                    <span>Developer / Agen properti</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border p-3.5 text-xs font-bold transition-all {{ $partner_type === 'architect' ? 'border-slate-900 bg-slate-900 text-white shadow-2xs' : 'border-slate-200 bg-slate-50/50 text-slate-700 hover:border-slate-300 hover:bg-white' }}">
                    <input type="radio" wire:model.live="partner_type" value="architect" class="h-4 w-4 border-slate-300 text-slate-900 focus:ring-slate-900/20">
                    <span>Arsitek</span>
                </label>
            </div>
            @error('partner_type')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="border-t border-slate-100"></div>

        {{-- Bagian 1: Data Akun --}}
        <fieldset class="grid gap-4 sm:grid-cols-2">
            <legend class="mb-3 text-xs font-extrabold uppercase tracking-widest text-slate-400">Data akun</legend>
            @foreach ([
                ['name', 'Nama lengkap', 'text', 'name'],
                ['email', 'Email', 'email', 'email'],
                ['phone', 'Nomor HP', 'tel', 'tel'],
                ['password', 'Password', 'password', 'new-password'],
                ['password_confirmation', 'Ulangi password', 'password', 'new-password'],
            ] as [$field, $label, $type, $auto])
                <div>
                    <label for="{{ $field }}" class="block text-xs font-bold uppercase tracking-wider text-slate-600">{{ $label }}</label>
                    <input id="{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}" autocomplete="{{ $auto }}"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
                    @error($field)<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </fieldset>

        <div class="border-t border-slate-100"></div>

        {{-- Bagian 2: Data Usaha --}}
        <fieldset class="grid gap-4 sm:grid-cols-2">
            <legend class="mb-3 text-xs font-extrabold uppercase tracking-widest text-slate-400">Data usaha</legend>
            <div>
                <label for="business_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                    {{ $partner_type === 'architect' ? 'Nama biro / praktik' : 'Nama perusahaan / agen' }}
                </label>
                <input id="business_name" type="text" wire:model="business_name"
                       class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
                @error('business_name')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="city" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Kota</label>
                <input id="city" type="text" wire:model="city"
                       class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
                @error('city')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
            </div>
            @if ($partner_type === 'architect')
                <div class="sm:col-span-2">
                    <label for="license_number" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Nomor izin / keanggotaan (mis. IAI)</label>
                    <input id="license_number" type="text" wire:model="license_number"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 font-mono text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
                    @error('license_number')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endif
            <div class="sm:col-span-2">
                <label for="address" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Alamat</label>
                <input id="address" type="text" wire:model="address"
                       class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
                @error('address')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Tentang usaha Anda</label>
                <textarea id="description" rows="3" wire:model="description"
                          class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all"></textarea>
                @error('description')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
            </div>
        </fieldset>

        <button type="submit"
                class="w-full rounded-xl bg-slate-900 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-slate-800 disabled:opacity-60 transition-all cursor-pointer"
                wire:loading.attr="disabled">
            <span wire:loading.remove>Daftar sebagai mitra</span>
            <span wire:loading>Memproses...</span>
        </button>

        <div class="border-t border-slate-100 pt-4 text-center">
            <p class="text-xs text-slate-500">
                Sudah memiliki akun atau mendaftar sebagai pembeli?
                <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:underline">Masuk di sini</a>
                <span class="mx-1.5 text-slate-300">&middot;</span>
                <a href="{{ route('register') }}" class="font-bold text-slate-900 hover:underline">Daftar pembeli</a>
            </p>
        </div>
    </form>
</div>