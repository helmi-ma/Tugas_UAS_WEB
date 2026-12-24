@extends('layouts.app')

@section('title', 'Profil Saya - PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <nav class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xl text-white shadow-sm">🐾</span>
                <span class="text-xl font-extrabold text-dark">Pet<span class="text-primary">Care.</span></span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="/adopter/dashboard" class="text-sm font-semibold text-body transition hover:text-primary">Dashboard</a>
                <button id="logout-button" class="rounded-full border border-border px-5 py-2.5 text-sm font-bold text-dark transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    Keluar
                </button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-5 py-8 lg:px-8 lg:py-12">

        <a href="/adopter/dashboard" class="inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
            <span>←</span>
            Kembali ke Dashboard
        </a>

        <div class="mb-9 mt-7">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-primary">Akun Saya</p>
            <h1 class="mt-3 text-3xl font-extrabold text-dark md:text-4xl">Profil Adopter</h1>
            <p class="mt-3 text-sm leading-7 text-muted">Kelola dan lihat informasi akun yang kamu gunakan untuk melakukan adopsi hewan.</p>
        </div>

        <div id="profile-loading" class="rounded-3xl border border-border bg-white p-14 text-center shadow-sm">
            <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
            <p class="mt-5 text-sm text-muted">Memuat informasi profil...</p>
        </div>

        <div id="profile-error" class="hidden rounded-3xl border border-red-100 bg-white p-10 text-center shadow-sm">
            <div class="text-4xl">⚠️</div>
            <h3 class="mt-4 text-xl font-extrabold text-dark">Gagal Memuat Profil</h3>
            <p id="profile-error-message" class="mt-2 text-sm text-red-600"></p>
            <button id="retry-button" class="mt-6 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Coba Lagi
            </button>
        </div>

        <div id="profile-content" class="hidden space-y-7">

            <section class="relative overflow-hidden rounded-[2rem] bg-primary text-white shadow-lg">
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-28 right-48 h-64 w-64 rounded-full bg-white/5"></div>

                <div class="relative z-10 flex flex-col items-center gap-6 px-7 py-10 sm:flex-row sm:px-10 sm:py-12">
                    <div class="relative">
                        <div class="flex h-28 w-28 items-center justify-center rounded-full border-4 border-white/30 bg-white text-5xl font-extrabold text-primary shadow-xl" id="profile-avatar">
                            -
                        </div>
                        <span class="absolute bottom-1 right-1 h-5 w-5 rounded-full border-4 border-primary bg-green-400"></span>
                    </div>

                    <div class="text-center sm:text-left">
                        <p class="text-sm font-medium text-white/75">Selamat datang di PetCare</p>
                        <h2 id="profile-name-heading" class="mt-2 text-3xl font-extrabold md:text-4xl">-</h2>
                        <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-4 py-2 text-xs font-bold text-white">
                            <span>🐾</span>
                            <span id="profile-role">Adopter</span>
                        </div>
                    </div>

                    <div class="ml-auto hidden text-7xl opacity-20 md:block">🐶</div>
                </div>

                <div class="relative z-10 border-t border-white/15 bg-black/5 px-7 py-4 sm:px-10">
                    <p class="text-xs font-medium text-white/75">Terima kasih telah menjadi bagian dari keluarga PetCare.</p>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-6 md:px-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">Identitas Pengguna</p>
                        <h3 class="mt-2 text-xl font-extrabold text-dark">Informasi Akun</h3>
                        <p class="mt-1 text-sm text-muted">Detail identitas akun PetCare kamu.</p>
                    </div>
                    <span class="rounded-full bg-secondary px-4 py-2 text-xs font-bold text-primary">Akun Aktif</span>
                </div>

                <div class="grid gap-4 p-6 sm:grid-cols-2 md:p-8">
                    <div class="group rounded-2xl border border-border bg-cream p-5 transition hover:border-primary/30 hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">👤</span>
                            <div>
                                <p class="text-xs font-medium text-muted">Nama Lengkap</p>
                                <p id="profile-name" class="mt-1 break-words font-extrabold text-dark">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="group rounded-2xl border border-border bg-cream p-5 transition hover:border-primary/30 hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">✉️</span>
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-muted">Alamat Email</p>
                                <p id="profile-email" class="mt-1 break-all font-extrabold text-dark">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="group rounded-2xl border border-border bg-cream p-5 transition hover:border-primary/30 hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">🪪</span>
                            <div>
                                <p class="text-xs font-medium text-muted">ID Pengguna</p>
                                <p id="profile-id" class="mt-1 font-extrabold text-dark">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="group rounded-2xl border border-border bg-cream p-5 transition hover:border-primary/30 hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">🛡️</span>
                            <div>
                                <p class="text-xs font-medium text-muted">Role Akun</p>
                                <p id="profile-role-info" class="mt-1 font-extrabold text-dark">-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">
                <div class="border-b border-border px-6 py-6 md:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">Aktivitas Pengguna</p>
                    <h3 class="mt-2 text-xl font-extrabold text-dark">Aktivitas Adopsi</h3>
                    <p class="mt-1 text-sm text-muted">Lanjutkan perjalananmu untuk menemukan sahabat baru.</p>
                </div>

                <div class="grid gap-4 p-6 sm:grid-cols-2 md:p-8">
                    <a href="/adopter/history" class="group flex items-center justify-between gap-4 rounded-2xl border border-border bg-cream p-5 transition hover:-translate-y-1 hover:border-primary/30 hover:shadow-md">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-secondary text-2xl">📋</span>
                            <div>
                                <p class="font-extrabold text-dark transition group-hover:text-primary">Riwayat Adopsi</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Lihat seluruh pengajuanmu.</p>
                            </div>
                        </div>
                        <span class="text-xl text-primary transition group-hover:translate-x-1">→</span>
                    </a>

                    <a href="/pets" class="group flex items-center justify-between gap-4 rounded-2xl border border-border bg-cream p-5 transition hover:-translate-y-1 hover:border-primary/30 hover:shadow-md">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-secondary text-2xl">🐾</span>
                            <div>
                                <p class="font-extrabold text-dark transition group-hover:text-primary">Cari Hewan</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Temukan sahabat baru.</p>
                            </div>
                        </div>
                        <span class="text-xl text-primary transition group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </section>

            <section class="flex flex-col items-center justify-between gap-5 rounded-3xl bg-secondary px-7 py-7 text-center sm:flex-row sm:text-left">
                <div>
                    <h3 class="text-lg font-extrabold text-dark">Sahabat baru sedang menantimu!</h3>
                    <p class="mt-1 text-sm text-body">Temukan hewan yang siap menjadi bagian dari keluargamu.</p>
                </div>
                <a href="/pets" class="shrink-0 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                    Jelajahi Hewan →
                </a>
            </section>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = sessionStorage.getItem('petcare_token');

    const loading = document.getElementById('profile-loading');
    const errorBox = document.getElementById('profile-error');
    const errorMessage = document.getElementById('profile-error-message');
    const content = document.getElementById('profile-content');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    function showError(message) {
        loading.classList.add('hidden');
        content.classList.add('hidden');
        errorMessage.textContent = message;
        errorBox.classList.remove('hidden');
    }

    function renderProfile(user) {
        const name = user.name || '-';
        const email = user.email || '-';
        const role = user.role || '-';

        document.getElementById('profile-avatar').textContent =
            name !== '-' ? name.charAt(0).toUpperCase() : '?';

        document.getElementById('profile-name-heading').textContent = name;
        document.getElementById('profile-name').textContent = name;
        document.getElementById('profile-email').textContent = email;
        document.getElementById('profile-id').textContent = user.id ?? '-';

        document.getElementById('profile-role').textContent =
            role === 'adopter' ? 'Adopter' : role;

        document.getElementById('profile-role-info').textContent =
            role === 'adopter' ? 'Adopter' : role;

        loading.classList.add('hidden');
        errorBox.classList.add('hidden');
        content.classList.remove('hidden');
    }

    async function loadProfile() {
        loading.classList.remove('hidden');
        errorBox.classList.add('hidden');
        content.classList.add('hidden');

        try {
            const response = await fetch('/api/profile', {
                method: 'GET',
                headers
            });

            if (response.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                throw new Error('Gagal mengambil informasi profil.');
            }

            const result = await response.json();

            const user =
                result.data?.user ||
                result.data ||
                result.user ||
                result;

            if (!user || !user.id) {
                throw new Error('Format data profil tidak sesuai.');
            }

            sessionStorage.setItem('petcare_user', JSON.stringify(user));
            renderProfile(user);

        } catch (error) {
            showError(error.message || 'Terjadi kesalahan saat memuat profil.');
        }
    }

    document.getElementById('retry-button')
        .addEventListener('click', loadProfile);

    document.getElementById('logout-button')
        .addEventListener('click', async () => {
            const confirmed = confirm('Apakah kamu yakin ingin keluar dari akun?');

            if (!confirmed) return;

            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers
                });
            } finally {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
            }
        });

    loadProfile();
});
</script>
@endpush
