@extends('layouts.app')

@section('title', 'Daftar - PetCare')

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
                Bergabung Bersama Kami
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-[1.15] tracking-tight text-dark xl:text-5xl">
                Satu langkah kecil,
                <span class="text-primary">satu kehidupan yang berubah.</span>
            </h1>

            <p class="mt-6 max-w-md text-base leading-8 text-body">
                Buat akun PetCare dan temukan sahabat baru yang siap menjadi bagian dari keluargamu.
                Mulai perjalanan adopsimu bersama kami.
            </p>

            {{-- HERO IMAGE --}}
            <div class="group relative mt-10 overflow-hidden rounded-[2rem] shadow-xl">
                <img
                    src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1200&q=85"
                    alt="Anjing bersama pemiliknya"
                    class="h-64 w-full object-cover transition duration-700 group-hover:scale-105 xl:h-80"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/95 px-4 py-2 text-sm font-bold text-dark shadow">
                        ❤️ Keluarga baru dimulai di sini
                    </div>

                    <p class="mt-3 text-sm text-white/90">
                        Berikan kesempatan bagi hewan untuk memiliki rumah penuh kasih.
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

    {{-- RIGHT PANEL / REGISTER --}}
    <section class="relative flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:px-12">

        <div class="w-full max-w-md">

            {{-- MOBILE LOGO --}}
            <a href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-xl text-white">
                    🐾
                </span>

                <span class="text-2xl font-extrabold text-dark">
                    Pet<span class="text-primary">Care.</span>
                </span>
            </a>

            {{-- BACK BUTTON --}}
            <a href="/" class="mb-9 inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
                <span>←</span>
                Kembali ke Beranda
            </a>

            {{-- HEADER --}}
            <div class="mb-7">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-primary">
                    Register
                </span>

                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-dark sm:text-4xl">
                    Buat Akun Baru
                </h2>

                <p class="mt-3 text-sm leading-7 text-muted">
                    Isi informasi berikut untuk bergabung dan memulai perjalanan adopsi bersama PetCare.
                </p>
            </div>

            {{-- REGISTER CARD --}}
            <div class="rounded-3xl border border-border bg-white p-6 shadow-sm sm:p-8">

                {{-- SUCCESS --}}
                <div
                    id="register-success"
                    class="mb-5 hidden rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
                    role="status"
                ></div>

                {{-- ERROR --}}
                <div
                    id="register-error"
                    class="mb-5 hidden rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"
                    role="alert"
                ></div>

                <form id="register-form" class="space-y-5">

                    {{-- NAME --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-dark">
                            Nama Lengkap
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                        >

                        <p id="name-error" class="mt-2 hidden text-xs text-red-600"></p>
                    </div>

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
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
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

                    {{-- PASSWORD CONFIRMATION --}}
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-bold text-dark">
                            Konfirmasi Password
                        </label>

                        <div class="relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Ulangi password"
                                class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 pr-20 text-sm text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                            >

                            <button
                                type="button"
                                data-toggle-password="password_confirmation"
                                class="absolute inset-y-0 right-4 text-sm font-bold text-muted transition hover:text-primary"
                                aria-label="Tampilkan password"
                            >
                                Lihat
                            </button>
                        </div>

                        <p id="password_confirmation-error" class="mt-2 hidden text-xs text-red-600"></p>
                    </div>

                    {{-- SUBMIT --}}
                    <button
                        id="register-button"
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-4 text-sm font-extrabold text-white shadow-md shadow-primary/15 transition duration-300 hover:-translate-y-0.5 hover:bg-primary-hover hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span id="register-button-text">Buat Akun</span>
                        <span aria-hidden="true">→</span>
                    </button>

                </form>

                {{-- LOGIN LINK --}}
                <div class="mt-7 border-t border-border pt-6 text-center">
                    <p class="text-sm text-muted">
                        Sudah memiliki akun?
                        <a href="/login" class="font-extrabold text-primary transition hover:text-primary-hover">
                            Masuk di Sini
                        </a>
                    </p>
                </div>
            </div>

            {{-- FOOTER NOTE --}}
            <p class="mt-7 text-center text-xs leading-6 text-muted">
                Dengan membuat akun, kamu dapat mengajukan adopsi
                dan memantau perkembangan pengajuan melalui PetCare.
            </p>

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

    const form = document.getElementById('register-form');
    const button = document.getElementById('register-button');
    const buttonText = document.getElementById('register-button-text');
    const errorBox = document.getElementById('register-error');
    const successBox = document.getElementById('register-success');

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

    function clearFieldErrors() {
        ['name', 'email', 'password', 'password_confirmation'].forEach(field => {
            const element = document.getElementById(`${field}-error`);
            element.textContent = '';
            element.classList.add('hidden');
        });
    }

    // REGISTER
    form.addEventListener('submit', async event => {
        event.preventDefault();

        errorBox.classList.add('hidden');
        successBox.classList.add('hidden');

        clearFieldErrors();

        // VALIDASI KONFIRMASI PASSWORD
        if (form.password.value !== form.password_confirmation.value) {
            const confirmationError = document.getElementById('password_confirmation-error');

            confirmationError.textContent = 'Konfirmasi password tidak sama.';
            confirmationError.classList.remove('hidden');

            return;
        }

        button.disabled = true;
        buttonText.textContent = 'Mendaftarkan...';

        const payload = {
            name: form.name.value.trim(),
            email: form.email.value.trim(),
            password: form.password.value,
            password_confirmation: form.password_confirmation.value
        };

        try {
            const response = await fetch('/api/register', {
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
                    result.message || 'Registrasi gagal. Periksa kembali data kamu.'
                );
            }

            successBox.textContent =
                result.message || 'Registrasi berhasil! Silakan masuk menggunakan akunmu.';

            successBox.classList.remove('hidden');

            form.reset();

            setTimeout(() => {
                window.location.href = '/login';
            }, 1800);

        } catch (error) {
            errorBox.textContent = error.message;
            errorBox.classList.remove('hidden');
        } finally {
            button.disabled = false;
            buttonText.textContent = 'Buat Akun';
        }
    });

});
</script>
@endpush
