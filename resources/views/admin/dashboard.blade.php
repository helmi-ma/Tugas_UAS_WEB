@extends('layouts.app')

@section('title', 'Dashboard Admin - PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <nav class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-xl text-white shadow-sm">🐾</span>
                <span class="text-2xl font-extrabold tracking-tight text-dark">Pet<span class="text-primary">Care.</span></span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <div class="hidden text-right sm:block">
                    <p id="admin-name" class="text-sm font-bold text-dark">Admin</p>
                    <p class="text-xs text-muted">Administrator</p>
                </div>
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary font-bold text-primary sm:hidden">A</span>
                <button id="logout-button" class="rounded-full bg-primary px-5 py-2.5 text-xs font-bold text-white transition hover:bg-primary-hover sm:text-sm">
                    Keluar
                </button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl space-y-9 px-5 py-8 lg:px-8 lg:py-10">

        <section class="relative overflow-hidden rounded-[2rem] bg-primary px-7 py-9 text-white shadow-sm md:px-10 md:py-12">
            <div class="pointer-events-none absolute -right-12 -top-24 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 right-40 h-56 w-56 rounded-full bg-white/5"></div>

            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wide text-white/90">
                    🐾 DASHBOARD ADMIN
                </span>

                <h1 class="mt-5 text-3xl font-extrabold leading-tight md:text-4xl">
                    Halo, <span id="welcome-name">Admin</span>!
                </h1>

                <p class="mt-4 max-w-xl text-sm leading-7 text-white/80 md:text-base">
                    Selamat datang kembali di PetCare. Kelola hewan, kategori,
                    dan pengajuan adopsi untuk membantu setiap hewan menemukan rumah terbaik.
                </p>

                <a href="/admin/adoptions" class="mt-7 inline-flex items-center gap-3 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-primary shadow-sm transition hover:-translate-y-0.5 hover:bg-secondary">
                    Periksa Pengajuan <span>→</span>
                </a>
            </div>

            <div class="pointer-events-none absolute bottom-5 right-8 hidden text-[120px] opacity-10 lg:block">🐕</div>
        </section>

        <section>
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Aktivitas PetCare</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-dark">Ringkasan Dashboard</h2>
                    <p class="mt-1 text-sm text-muted">Pantau perkembangan data dan aktivitas adopsi.</p>
                </div>

                <span class="rounded-full bg-secondary px-4 py-2 text-xs font-semibold text-primary">Statistik PetCare</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <article class="group rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-muted">Total Hewan</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-secondary text-2xl">🐶</span>
                    </div>
                    <p id="total-pets" class="mt-5 text-4xl font-extrabold tabular-nums text-dark">-</p>
                    <p class="mt-2 text-xs text-muted">Data hewan PetCare</p>
                    <a href="/admin/pets" class="mt-5 inline-flex text-xs font-bold text-primary hover:text-primary-hover">Kelola Hewan →</a>
                </article>

                <article class="group rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-muted">Total Kategori</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-secondary text-2xl">📁</span>
                    </div>
                    <p id="total-categories" class="mt-5 text-4xl font-extrabold tabular-nums text-dark">-</p>
                    <p class="mt-2 text-xs text-muted">Kategori hewan tersedia</p>
                    <a href="/admin/categories" class="mt-5 inline-flex text-xs font-bold text-primary hover:text-primary-hover">Kelola Kategori →</a>
                </article>

                <article class="group rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-muted">Total Pengajuan</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-secondary text-2xl">📋</span>
                    </div>
                    <p id="total-adoptions" class="mt-5 text-4xl font-extrabold tabular-nums text-dark">-</p>
                    <p class="mt-2 text-xs text-muted">Seluruh pengajuan adopsi</p>
                    <a href="/admin/adoptions" class="mt-5 inline-flex text-xs font-bold text-primary hover:text-primary-hover">Lihat Pengajuan →</a>
                </article>

                <article class="group rounded-3xl border border-amber-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-muted">Menunggu Persetujuan</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-2xl">⏳</span>
                    </div>
                    <p id="pending-adoptions" class="mt-5 text-4xl font-extrabold tabular-nums text-amber-500">-</p>
                    <p class="mt-2 text-xs text-muted">Perlu ditinjau admin</p>
                    <a href="/admin/adoptions" class="mt-5 inline-flex text-xs font-bold text-amber-600 hover:text-amber-700">Periksa Sekarang →</a>
                </article>

            </div>
        </section>

        <section>
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Administrasi</p>
                <h2 class="mt-2 text-2xl font-extrabold text-dark">Menu Pengelolaan</h2>
                <p class="mt-1 text-sm text-muted">Pilih bagian yang ingin kamu kelola.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-3">

                <a href="/admin/pets" class="group relative overflow-hidden rounded-3xl border border-border bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-secondary transition group-hover:scale-125"></div>
                    <div class="relative">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary text-3xl">🐕</span>
                        <h3 class="mt-6 text-lg font-extrabold text-dark group-hover:text-primary">Kelola Hewan</h3>
                        <p class="mt-2 min-h-12 text-sm leading-6 text-muted">Tambahkan hewan baru, perbarui informasi, foto, dan status ketersediaan.</p>
                        <div class="mt-6 flex items-center justify-between">
                            <span class="text-sm font-bold text-primary">Kelola Hewan</span>
                            <span class="text-xl text-primary transition group-hover:translate-x-1">→</span>
                        </div>
                    </div>
                </a>

                <a href="/admin/categories" class="group relative overflow-hidden rounded-3xl border border-border bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-secondary transition group-hover:scale-125"></div>
                    <div class="relative">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary text-3xl">📂</span>
                        <h3 class="mt-6 text-lg font-extrabold text-dark group-hover:text-primary">Kelola Kategori</h3>
                        <p class="mt-2 min-h-12 text-sm leading-6 text-muted">Atur kategori hewan agar pengunjung mudah menemukan sahabat baru.</p>
                        <div class="mt-6 flex items-center justify-between">
                            <span class="text-sm font-bold text-primary">Kelola Kategori</span>
                            <span class="text-xl text-primary transition group-hover:translate-x-1">→</span>
                        </div>
                    </div>
                </a>

                <a href="/admin/adoptions" class="group relative overflow-hidden rounded-3xl border border-border bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-secondary transition group-hover:scale-125"></div>
                    <div class="relative">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary text-3xl">❤️</span>
                        <h3 class="mt-6 text-lg font-extrabold text-dark group-hover:text-primary">Kelola Pengajuan</h3>
                        <p class="mt-2 min-h-12 text-sm leading-6 text-muted">Periksa informasi pemohon dan proses persetujuan atau penolakan adopsi.</p>
                        <div class="mt-6 flex items-center justify-between">
                            <span class="text-sm font-bold text-primary">Kelola Pengajuan</span>
                            <span class="text-xl text-primary transition group-hover:translate-x-1">→</span>
                        </div>
                    </div>
                </a>

            </div>
        </section>

        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-6 md:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Aktivitas Terbaru</p>
                    <h2 class="mt-2 text-xl font-extrabold text-dark md:text-2xl">Pengajuan Adopsi Terbaru</h2>
                    <p class="mt-1 text-sm text-muted">Pantau pengajuan yang masuk dari pengguna.</p>
                </div>

                <a href="/admin/adoptions" class="inline-flex items-center gap-2 rounded-full border border-border px-5 py-2.5 text-sm font-bold text-primary transition hover:bg-secondary">
                    Lihat Semua <span>→</span>
                </a>
            </div>

            <div class="p-5 md:p-8">
                <div id="adoption-loading" class="py-12 text-center">
                    <div class="mx-auto h-9 w-9 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                    <p class="mt-4 text-sm text-muted">Memuat data pengajuan...</p>
                </div>

                <div id="adoption-error" class="hidden rounded-2xl border border-red-100 bg-red-50 p-5 text-sm text-red-600"></div>

                <div id="adoption-empty" class="hidden rounded-2xl bg-soft px-5 py-12 text-center">
                    <span class="text-4xl">📭</span>
                    <h3 class="mt-4 font-bold text-dark">Belum Ada Pengajuan</h3>
                    <p class="mt-2 text-sm text-muted">Pengajuan adopsi yang masuk akan muncul di sini.</p>
                </div>

                <div id="adoption-list" class="hidden space-y-3"></div>
            </div>

        </section>

        <section class="flex flex-col items-start justify-between gap-4 rounded-3xl bg-secondary px-6 py-6 sm:flex-row sm:items-center md:px-8">
            <div>
                <h2 class="font-extrabold text-dark">Terus berikan yang terbaik untuk mereka.</h2>
                <p class="mt-1 text-sm text-body">Setiap pengelolaan yang baik membantu hewan menemukan keluarga baru.</p>
            </div>
            <a href="/pets" class="shrink-0 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Lihat Katalog →
            </a>
        </section>

    </main>

    <footer class="border-t border-border bg-white px-6 py-6 text-center text-xs text-muted">
        © {{ date('Y') }} PetCare. All rights reserved.
    </footer>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const API_URL = '/api';
    const token = sessionStorage.getItem('petcare_token');
    const storedUser = sessionStorage.getItem('petcare_user');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    let user = {};

    try {
        user = JSON.parse(storedUser || '{}');
    } catch {
        user = {};
    }

    if (user.role !== 'admin') {
        window.location.href = '/login';
        return;
    }

    const adminName = user.name || 'Admin';

    document.getElementById('admin-name').textContent = adminName;
    document.getElementById('welcome-name').textContent = adminName;

    document.getElementById('logout-button').addEventListener('click', async () => {
        if (!confirm('Apakah kamu yakin ingin keluar dari akun admin?')) return;

        try {
            await fetch(`${API_URL}/logout`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });
        } finally {
            sessionStorage.removeItem('petcare_token');
            sessionStorage.removeItem('petcare_user');
            window.location.href = '/login';
        }
    });

    function extractItems(result) {
        if (Array.isArray(result)) return result;
        if (Array.isArray(result.data)) return result.data;
        if (Array.isArray(result.data?.data)) return result.data.data;
        if (Array.isArray(result.pets)) return result.pets;
        if (Array.isArray(result.categories)) return result.categories;
        if (Array.isArray(result.adoptions)) return result.adoptions;
        return [];
    }

    async function fetchAPI(endpoint, authenticated = false) {
        const headers = {
            'Accept': 'application/json'
        };

        if (authenticated) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        const response = await fetch(`${API_URL}${endpoint}`, { headers });
        const result = await response.json();

        if (!response.ok) {
            if (response.status === 401 || response.status === 403) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
            }

            throw new Error(result.message || `Gagal mengambil data (${response.status})`);
        }

        return result;
    }

    function showNumber(id, number) {
        document.getElementById(id).textContent =
            Number(number || 0).toLocaleString('id-ID');
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function statusLabel(status) {
        const labels = {
            pending: 'Menunggu',
            approved: 'Disetujui',
            rejected: 'Ditolak'
        };

        return labels[status] || status || 'Tidak diketahui';
    }

    function statusClass(status) {
        const classes = {
            pending: 'bg-amber-50 text-amber-700',
            approved: 'bg-green-50 text-green-700',
            rejected: 'bg-red-50 text-red-600'
        };

        return classes[status] || 'bg-gray-100 text-gray-600';
    }

    function formatDate(value) {
        if (!value) return '';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '';

        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    async function loadDashboard() {
        try {
            const [petsResult, categoriesResult, adoptionsResult] =
                await Promise.all([
                    fetchAPI('/pets?per_page=100'),
                    fetchAPI('/categories?per_page=100'),
                    fetchAPI('/adoptions?per_page=100', true)
                ]);

            const pets = extractItems(petsResult);
            const categories = extractItems(categoriesResult);
            const adoptions = extractItems(adoptionsResult);

            showNumber('total-pets', petsResult.meta?.total ?? petsResult.total ?? pets.length);
            showNumber('total-categories', categoriesResult.meta?.total ?? categoriesResult.total ?? categories.length);
            showNumber('total-adoptions', adoptionsResult.meta?.total ?? adoptionsResult.total ?? adoptions.length);

            const pendingCount = adoptions.filter(item =>
                item.status === 'pending'
            ).length;

            showNumber('pending-adoptions', pendingCount);

            renderAdoptions(adoptions);

        } catch (error) {
            document.getElementById('adoption-loading').classList.add('hidden');

            const errorBox = document.getElementById('adoption-error');
            errorBox.textContent = error.message || 'Terjadi kesalahan saat mengambil data dashboard.';
            errorBox.classList.remove('hidden');
        }
    }

    function renderAdoptions(adoptions) {
        const loading = document.getElementById('adoption-loading');
        const empty = document.getElementById('adoption-empty');
        const list = document.getElementById('adoption-list');

        loading.classList.add('hidden');

        if (!adoptions.length) {
            empty.classList.remove('hidden');
            return;
        }

        const recent = [...adoptions]
            .sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0))
            .slice(0, 5);

        list.innerHTML = recent.map(item => {
            const petName = item.pet?.name || item.pet_name || 'Hewan';
            const adopterName = item.user?.name || item.user_name || 'Pengguna';
            const date = formatDate(item.created_at);

            return `
                <a href="/admin/adoptions/${encodeURIComponent(item.id)}"
                    class="group flex flex-col justify-between gap-4 rounded-2xl border border-border p-4 transition hover:border-primary/40 hover:bg-soft sm:flex-row sm:items-center">

                    <div class="flex min-w-0 items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-secondary text-xl">🐾</span>
                        <div class="min-w-0">
                            <h3 class="truncate font-bold text-dark transition group-hover:text-primary">${escapeHTML(petName)}</h3>
                            <p class="mt-1 text-xs text-muted">
                                Pemohon: ${escapeHTML(adopterName)} · Pengajuan #${escapeHTML(item.id)}
                            </p>
                            ${date ? `<p class="mt-1 text-xs text-muted">${escapeHTML(date)}</p>` : ''}
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:justify-end">
                        <span class="rounded-full px-4 py-2 text-xs font-bold ${statusClass(item.status)}">
                            ${escapeHTML(statusLabel(item.status))}
                        </span>
                        <span class="text-lg text-muted transition group-hover:translate-x-1 group-hover:text-primary">→</span>
                    </div>

                </a>
            `;
        }).join('');

        list.classList.remove('hidden');
    }

    loadDashboard();
});
</script>
@endpush
