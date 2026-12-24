@extends('layouts.app')

@section('title', 'Masuk - PetCare')

@section('content')
<div class="min-h-screen bg-cream lg:grid lg:grid-cols-2">

    {{-- LEFT PANEL --}}
    <section class="relative hidden min-h-screen flex-col justify-between overflow-hidden bg-soft p-10 lg:flex xl:p-14">

        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border-[35px] border-primary/5"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-primary/5"></div>

        {{-- LOGO --}}
        <a href="/" class="relative z-10 flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-2xl text-white shadow-md">
                🐾
            </span>
            <span class="text-2xl font-extrabold tracking-tight text-dark">
                Pet<span class="text-primary">Care.</span>
            </span>
        </a>

        {{-- HERO CONTENT --}}
        <div class="relative z-10 my-12 max-w-xl">

            <span class="inline-flex items-center gap-2 rounded-full border border-primary/10 bg-white/80 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-primary">
                <span class="h-2 w-2 rounded-full bg-primary"></span>
                Selamat Datang Kembali
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-[1.15] tracking-tight text-dark xl:text-5xl">
                Sahabat terbaikmu sedang
                <span class="text-primary">menunggumu.</span>
            </h1>

            <p class="mt-6 max-w-md text-base leading-8 text-body">
                Masuk ke akun PetCare dan lanjutkan perjalananmu untuk memberikan rumah penuh kasih kepada hewan yang membutuhkan.
            </p>

            {{-- HERO IMAGE --}}
            <div class="group relative mt-10 overflow-hidden rounded-[2rem] shadow-xl">
                <img
                    src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=1200&q=85"
                    alt="Anjing peliharaan"
                    class="h-64 w-full object-cover transition duration-700 group-hover:scale-105 xl:h-80"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/95 px-4 py-2 text-sm font-bold text-dark shadow">
                        ❤️ Adopsi dengan cinta
                    </div>

                    <p class="mt-3 text-sm text-white/90">
                        Setiap hewan berhak mendapatkan rumah yang penuh kasih.
                    </p>
                </div>
            </div>

            {{-- BENEFIT --}}
            <div class="mt-7 grid grid-cols-3 gap-3">
                <div class="rounded-2xl border border-border bg-white/70 p-4">
                    <p class="text-lg">🐶</p>
                    <p class="mt-2 text-xs font-bold text-dark">Temukan Hewan</p>
                </div>

                <div class="rounded-2xl border border-border bg-white/70 p-4">
                    <p class="text-lg">❤️</p>
                    <p class="mt-2 text-xs font-bold text-dark">Adopsi Mudah</p>
                </div>

                <div class="rounded-2xl border border-border bg-white/70 p-4">
                    <p class="text-lg">🏡</p>
                    <p class="mt-2 text-xs font-bold text-dark">Rumah Baru</p>
                </div>
            </div>
        </div>

        <p class="relative z-10 text-xs text-muted">
            © {{ date('Y') }} PetCare. All rights reserved.
        </p>
    </section>

    {{-- RIGHT PANEL / LOGIN --}}
    <section class="relative flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:px-12">

        <div class="w-full max-w-md">

            {{-- MOBILE LOGO --}}
            <a href="/" class="mb-10 flex items-center gap-3 lg:hidden">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-xl text-white">
                    🐾
                </span>
                <span class="text-2xl font-extrabold text-dark">
                    Pet<span class="text-primary">Care.</span>
                </span>
            </a>

            {{-- BACK BUTTON --}}
            <a href="/" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
                <span>←</span>
                Kembali ke Beranda
            </a>

            {{-- FORM HEADER --}}
            <div class="mb-8">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-primary">
                    Login
                </span>

                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-dark sm:text-4xl">
                    Selamat Datang!
                </h2>

                <p class="mt-3 text-sm leading-7 text-muted">
                    Masukkan informasi akunmu untuk melanjutkan perjalanan adopsi.
                </p>
            </div>

            {{-- LOGIN FORM CARD --}}
            <div class="rounded-3xl border border-border bg-white p-6 shadow-sm sm:p-8">

                {{-- SUCCESS --}}
                <div
                    id="login-success"
                    class="mb-5 hidden rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
                    role="status"
                ></div>

                {{-- ERROR --}}
                <div
                    id="login-error"
                    class="mb-5 hidden rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"
                    role="alert"
                ></div>

                <form id="login-form" class="space-y-5">

                    {{-- EMAIL --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-dark">
                            Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                        >

                        <p id="email-error" class="mt-2 hidden text-xs text-red-600"></p>
                    </div>

                    {{-- PASSWORD --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-dark">
                            Password
                        </label>

                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 pr-20 text-sm text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                            >

                            <button
                                type="button"
                                data-toggle-password="password"
                                class="absolute inset-y-0 right-4 text-sm font-bold text-muted transition hover:text-primary"
                                aria-label="Tampilkan password"
                            >
                                Lihat
                            </button>
                        </div>

                        <p id="password-error" class="mt-2 hidden text-xs text-red-600"></p>
                    </div>

                    {{-- SUBMIT --}}
                    <button
                        id="login-button"
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-4 text-sm font-extrabold text-white shadow-md shadow-primary/15 transition duration-300 hover:-translate-y-0.5 hover:bg-primary-hover hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span id="login-button-text">Masuk ke Akun</span>
                        <span aria-hidden="true">→</span>
                    </button>

                </form>

                {{-- REGISTER LINK --}}
                <div class="mt-7 border-t border-border pt-6 text-center">
                    <p class="text-sm text-muted">
                        Belum memiliki akun?
                        <a href="/register" class="font-extrabold text-primary transition hover:text-primary-hover">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>

            {{-- FOOTER NOTE --}}
            <p class="mt-7 text-center text-xs leading-6 text-muted">
                Dengan masuk, kamu dapat melanjutkan perjalanan adopsi
                dan memantau pengajuan hewanmu di PetCare.
            </p>

            {{-- MOBILE FOOTER --}}
            <p class="mt-8 text-center text-xs text-muted lg:hidden">
                © {{ date('Y') }} PetCare. All rights reserved.
            </p>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('login-form');
    const button = document.getElementById('login-button');
    const buttonText = document.getElementById('login-button-text');
    const errorBox = document.getElementById('login-error');
    const successBox = document.getElementById('login-success');

    // TOGGLE PASSWORD
    document.querySelectorAll('[data-toggle-password]').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const inputId = toggle.dataset.togglePassword;
            const input = document.getElementById(inputId);

            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            toggle.textContent = isHidden ? 'Sembunyi' : 'Lihat';

            toggle.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
        successBox.classList.add('hidden');
    }

    function clearFieldErrors() {
        ['email', 'password'].forEach(field => {
            const element = document.getElementById(`${field}-error`);
            element.textContent = '';
            element.classList.add('hidden');
        });
    }

    // LOGIN
    form.addEventListener('submit', async event => {
        event.preventDefault();

        errorBox.classList.add('hidden');
        successBox.classList.add('hidden');

        clearFieldErrors();

        button.disabled = true;
        buttonText.textContent = 'Memproses...';

        const payload = {
            email: form.email.value.trim(),
            password: form.password.value
        };

        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    Object.entries(result.errors).forEach(([field, messages]) => {
                        const element = document.getElementById(`${field}-error`);

                        if (element) {
                            element.textContent = messages[0];
                            element.classList.remove('hidden');
                        }
                    });
                }

                throw new Error(
                    result.message || 'Email atau password tidak sesuai.'
                );
            }

            const user = result.user || result.data?.user || result.data;

            const token = result.token ||
                result.access_token ||
                result.data?.token ||
                result.data?.access_token;

            if (!token || !user || !user.role) {
                throw new Error(
                    'Format respons login tidak sesuai. Periksa respons API.'
                );
            }

            // SIMPAN TOKEN DAN DATA USER
            sessionStorage.setItem('petcare_token', token);
            sessionStorage.setItem('petcare_user', JSON.stringify(user));

            successBox.textContent = 'Login berhasil. Mengarahkan ke dashboard...';
            successBox.classList.remove('hidden');

            // REDIRECT BERDASARKAN ROLE
            if (user.role === 'admin') {
                window.location.href = '/admin/dashboard';
            } else if (user.role === 'adopter') {
                window.location.href = '/adopter/dashboard';
            } else {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');

                throw new Error('Role pengguna tidak dikenali.');
            }

        } catch (error) {
            showError(error.message);
        } finally {
            button.disabled = false;
            buttonText.textContent = 'Masuk ke Akun';
        }
    });

});
</script>
@endpush
