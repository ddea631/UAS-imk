<x-layouts.auth title="Masuk Admin">
    <div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12 bg-light-surface-container-low">
        <aside class="hidden lg:flex lg:col-span-5 bg-light-primary text-light-on-primary p-12 flex-col justify-between">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-10 h-10 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-light-on-primary">{{ config('portal.name') }}</span>
                    <span class="font-label text-label-sm text-light-on-primary-container">Sistem Informasi Akademik &amp; Riset</span>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-md max-w-md">
                <span class="self-start px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Portal Pengelola Data</span>
                <h1 class="font-display text-display-lg text-light-on-primary text-balance">
                    Administrasi Portal &amp; Repositori Ilmiah
                </h1>
                <p class="font-body text-body-lg text-light-on-primary-container text-pretty">
                    Masuk menggunakan akun pengelola resmi untuk memperbarui berita kampus, pengumuman akademik, profil dosen, dan data publikasi riset.
                </p>
            </div>

            <div class="pt-gutter-lg border-t border-light-on-primary-container/25 flex items-center justify-between text-light-on-primary-container">
                <span class="font-body text-body-sm">&copy; {{ date('Y') }} {{ config('portal.name') }}</span>
                <span class="font-mono text-mono-sm">Portal Admin</span>
            </div>
        </aside>

        <div class="lg:col-span-7 flex flex-col flex-1 bg-light-surface">
            <header class="lg:hidden bg-light-primary text-light-on-primary px-gutter-md py-gutter-lg flex items-center gap-gutter-sm">
                <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-md text-light-on-primary leading-tight">{{ config('portal.name') }}</span>
                    <span class="font-label text-label-sm text-light-on-primary-container">Portal Pengelola Akademik</span>
                </div>
            </header>

            <main class="flex-1 flex items-center justify-center px-gutter-md py-gutter-xl lg:p-12">
                <div class="w-full max-w-md flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-0 lg:bg-transparent lg:border-0 lg:rounded-none flex flex-col gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-xs">
                            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Masuk Admin</h1>
                            <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Masukkan email institusi dan kata sandi Anda untuk melanjutkan.</p>
                        </div>

                        @if (session('status'))
                            <div role="status" class="flex items-start gap-gutter-sm rounded-md border border-light-secondary/30 bg-light-secondary-container px-gutter-md py-gutter-sm text-light-on-secondary-container">
                                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                                <p class="font-body text-body-sm">{{ session('status') }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-gutter-md">
                            @csrf

                            <label for="email" class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-primary">Email Institusi</span>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@itn.ac.id" autocomplete="email" required autofocus class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                </div>
                                @error('email')
                                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                                @enderror
                            </label>

                            <label for="password" class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-primary">Kata Sandi</span>
                                <div class="relative flex items-center" x-data="{ show: false }">
                                    <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                                    <input id="password" name="password" :type="show ? 'text' : 'password'" placeholder="Masukkan kata sandi" autocomplete="current-password" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-10 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                    <button type="button" @click="show = ! show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" aria-label="Tampilkan kata sandi" class="absolute right-3 text-light-on-surface-variant hover:text-light-primary">
                                        <span class="material-symbols-outlined text-title-md" x-text="show ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                                @enderror
                            </label>

                            <div class="flex items-center justify-between gap-gutter-sm">
                                <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Ingat sesi saya</span>
                                </label>
                                <span class="font-label text-label-md text-light-secondary">Lupa sandi? Hubungi IT Helpdesk</span>
                            </div>

                            <button type="submit" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                                <span>Masuk ke Dasbor</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </button>
                        </form>

                        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Beranda</span>
                            </a>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Akun admin dibuat oleh pengelola sistem.</span>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="px-gutter-md py-gutter-md text-center lg:hidden">
                <span class="font-body text-body-sm text-light-on-surface-variant">&copy; {{ date('Y') }} {{ config('portal.name') }}</span>
            </footer>
        </div>
    </div>
</x-layouts.auth>
