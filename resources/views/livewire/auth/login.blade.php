<div class="mx-auto flex min-h-[calc(100vh-12rem)] max-w-md flex-col justify-center px-4 py-12 sm:px-6">
    <div class="mb-8 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-500 shadow-2xs">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-900"></span>
            <span>Akses Akun</span>
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Masuk</h1>
        <p class="mt-1.5 text-xs sm:text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-slate-900 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-900 transition-colors">Daftar</a>
        </p>
    </div>

    <form wire:submit="login" class="space-y-5 rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Email</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" autofocus placeholder="nama@email.com"
                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
            @error('email')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 transition-colors">Lupa password?</a>
            </div>
            <input id="password" type="password" wire:model="password" autocomplete="current-password" placeholder="••••••••"
                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 transition-all">
            @error('password')<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between pt-0.5">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-slate-900 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-slate-800 disabled:opacity-60 transition-all cursor-pointer"
                wire:loading.attr="disabled">
            <span wire:loading.remove>Masuk</span>
            <span wire:loading>Memproses...</span>
        </button>

        <div class="border-t border-slate-100 pt-4 text-center">
            <p class="text-xs text-slate-500">
                Ingin memasarkan properti atau jasa arsitektur?
                <a href="{{ route('register.partner') }}" class="font-bold text-slate-900 hover:underline">Daftar sebagai mitra &rarr;</a>
            </p>
        </div>
    </form>
</div>