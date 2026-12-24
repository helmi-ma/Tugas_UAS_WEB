@extends('layouts.app')

@section('title', 'Dashboard Adopter - PetCare')

@section('content')
<div class="min-h-screen bg-cream">
    <nav class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xl text-white shadow-sm">🐾</span>
                <span class="text-xl font-extrabold text-dark">Pet<span class="text-primary">Care.</span></span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <span id="navbar-user" class="hidden text-sm font-bold text-dark sm:block">Memuat akun...</span>
                <a href="/adopter/profile" class="text-sm font-semibold text-body transition hover:text-primary">Profil Saya</a>
                <button id="logout-button" class="rounded-full border border-border px-5 py-2.5 text-sm font-bold text-dark transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">Keluar</button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-12">
        <section class="relative mb-10 overflow-hidden rounded-[2rem] bg-primary px-7 py-10 text-white shadow-lg md:px-12 md:py-14">
            <div class="pointer-events-none absolute -right-12 -top-20 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 right-48 h-64 w-64 rounded-full bg-white/5"></div>

            <div class="relative z-10 max-w-2xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wide text-white/90">
                    <span>🐾</span>
                    DASHBOARD ADOPTER
                </div>

                <h1 class="text-3xl font-extrabold leading-tight md:text-5xl">
                    Halo, <span id="welcome-name">Pengguna</span>!
                </h1>

                <p class="mt-4 max-w-xl text-sm leading-7 text-white/80 md:text-base">
                    Senang melihatmu kembali. Pantau perjalanan adopsimu dan temukan sahabat baru yang siap mengisi hari-harimu.
                </p>

                <a href="/pets" class="mt-7 inline-flex items-center gap-3 rounded-full bg-white px-7 py-3.5 text-sm font-extrabold text-primary shadow-md transition hover:-translate-y-1 hover:bg-secondary">
                    Temukan Sahabat Baru
                    <span>→</span>
                </a>
            </div>

            <div class="pointer-events-none absolute bottom-5 right-8 hidden text-[150px] opacity-15 lg:block">🐶</div>
        </section>

        <section class="mb-10">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Aktivitasmu</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-dark md:text-3xl">Ringkasan Adopsi</h2>
                    <p class="mt-2 text-sm text-muted">Lihat perkembangan seluruh pengajuan adopsimu.</p>
                </div>
                <a href="/adopter/history" class="text-sm font-bold text-primary transition hover:text-primary-hover">Riwayat Lengkap →</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="group rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-secondary text-2xl">📋</div>
                        <span class="text-xs font-semibold text-muted">Keseluruhan</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-muted">Total Pengajuan</p>
                    <h3 id="total-adoptions" class="mt-1 text-3xl font-extrabold text-dark">-</h3>
                </div>

                <div class="group rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-2xl">⏳</div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-600">Pending</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-muted">Menunggu</p>
                    <h3 id="pending-adoptions" class="mt-1 text-3xl font-extrabold text-amber-500">-</h3>
                </div>

                <div class="group rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-2xl">💚</div>
                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-600">Approved</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-muted">Disetujui</p>
                    <h3 id="approved-adoptions" class="mt-1 text-3xl font-extrabold text-green-600">-</h3>
                </div>

                <div class="group rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-2xl">✕</div>
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-600">Rejected</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-muted">Ditolak</p>
                    <h3 id="rejected-adoptions" class="mt-1 text-3xl font-extrabold text-red-600">-</h3>
                </div>
            </div>
        </section>

        <section class="mb-10 overflow-hidden rounded-3xl border border-border bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-5 md:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">Profil Pengguna</p>
                    <h2 class="mt-1 text-xl font-extrabold text-dark">Informasi Akun</h2>
                </div>
                <a href="/adopter/profile" class="rounded-full border border-border px-4 py-2 text-xs font-bold text-primary transition hover:bg-secondary">Edit Profil →</a>
            </div>

            <div class="grid gap-6 p-6 md:grid-cols-[auto_1fr_1fr] md:items-center md:px-8 md:py-7">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-secondary text-2xl font-extrabold uppercase text-primary" id="profile-avatar">P</div>

                <div>
                    <p class="text-xs font-medium text-muted">Nama Lengkap</p>
                    <p id="profile-name" class="mt-2 break-words font-bold text-dark">Memuat...</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-muted">Alamat Email</p>
                    <p id="profile-email" class="mt-2 break-all font-bold text-dark">Memuat...</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-6 md:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">Perjalanan Adopsimu</p>
                    <h2 class="mt-1 text-xl font-extrabold text-dark md:text-2xl">Pengajuan Terbaru</h2>
                    <p class="mt-2 text-sm text-muted">Pantau status pengajuan adopsi hewanmu.</p>
                </div>

                <a href="/adopter/history" class="rounded-full bg-secondary px-5 py-3 text-sm font-bold text-primary transition hover:bg-primary hover:text-white">Lihat Semua →</a>
            </div>

            <div class="p-6 md:p-8">
                <div id="adoption-loading" class="py-12 text-center">
                    <div class="mx-auto h-9 w-9 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                    <p class="mt-4 text-sm text-muted">Memuat data pengajuan...</p>
                </div>

                <div id="adoption-error" class="hidden rounded-2xl border border-red-100 bg-red-50 p-5 text-sm text-red-600"></div>

                <div id="adoption-list" class="space-y-3"></div>

                <div id="adoption-empty" class="hidden rounded-2xl bg-soft px-5 py-12 text-center">
                    <div class="text-5xl">🐾</div>
                    <h3 class="mt-4 text-lg font-extrabold text-dark">Belum Ada Pengajuan</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-muted">Kamu belum mengajukan adopsi. Yuk, temukan sahabat baru yang sedang menunggu keluarga!</p>
                    <a href="/pets" class="mt-6 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Jelajahi Hewan →</a>
                </div>
            </div>
        </section>

        <section class="mt-10 flex flex-col items-center justify-between gap-5 rounded-3xl bg-secondary px-7 py-7 text-center sm:flex-row sm:text-left">
            <div>
                <h2 class="text-lg font-extrabold text-dark">Masih mencari sahabat baru?</h2>
                <p class="mt-1 text-sm text-body">Ada banyak hewan yang menantikan rumah penuh kasih.</p>
            </div>
            <a href="/pets" class="shrink-0 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Lihat Katalog Hewan →</a>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const token = sessionStorage.getItem('petcare_token');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    const loading = document.getElementById('adoption-loading');
    const errorBox = document.getElementById('adoption-error');
    const adoptionList = document.getElementById('adoption-list');
    const emptyBox = document.getElementById('adoption-empty');

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function formatStatus(status) {
        const statuses = {
            pending: 'Menunggu',
            approved: 'Disetujui',
            rejected: 'Ditolak'
        };

        return statuses[status] || status;
    }

    function statusColor(status) {
        const colors = {
            pending: 'bg-amber-50 text-amber-700 border-amber-100',
            approved: 'bg-green-50 text-green-700 border-green-100',
            rejected: 'bg-red-50 text-red-700 border-red-100'
        };

        return colors[status] || 'bg-gray-100 text-gray-600 border-gray-200';
    }

    function formatDate(date) {
        if (!date) return 'Tanggal tidak tersedia';

        const parsed = new Date(date);

        if (Number.isNaN(parsed.getTime())) return 'Tanggal tidak tersedia';

        return parsed.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function getAdoptionItems(result) {
        if (Array.isArray(result)) return result;
        if (Array.isArray(result.data)) return result.data;
        if (Array.isArray(result.data?.data)) return result.data.data;
        return [];
    }

    async function loadDashboard() {
        try {
            const profileResponse = await fetch('/api/profile', { headers });

            if (profileResponse.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                return;
            }

            if (!profileResponse.ok) {
                throw new Error('Gagal mengambil informasi akun.');
            }

            const profileResult = await profileResponse.json();
            const user = profileResult.user || profileResult.data || profileResult;

            const name = user.name || 'Pengguna';

            document.getElementById('welcome-name').textContent = name;
            document.getElementById('navbar-user').textContent = name;
            document.getElementById('profile-name').textContent = name;
            document.getElementById('profile-email').textContent = user.email || '-';
            document.getElementById('profile-avatar').textContent = name.charAt(0).toUpperCase();

            sessionStorage.setItem('petcare_user', JSON.stringify(user));

            const adoptionResponse = await fetch('/api/my-adoptions', { headers });

            if (adoptionResponse.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                return;
            }

            if (!adoptionResponse.ok) {
                throw new Error('Gagal mengambil data pengajuan adopsi.');
            }

            const adoptionResult = await adoptionResponse.json();
            const adoptions = getAdoptionItems(adoptionResult);

            const pending = adoptions.filter(item => item.status === 'pending').length;
            const approved = adoptions.filter(item => item.status === 'approved').length;
            const rejected = adoptions.filter(item => item.status === 'rejected').length;

            document.getElementById('total-adoptions').textContent = adoptions.length;
            document.getElementById('pending-adoptions').textContent = pending;
            document.getElementById('approved-adoptions').textContent = approved;
            document.getElementById('rejected-adoptions').textContent = rejected;

            loading.classList.add('hidden');

            if (adoptions.length === 0) {
                emptyBox.classList.remove('hidden');
                return;
            }

            const sortedAdoptions = [...adoptions].sort((a, b) => {
                return new Date(b.created_at || 0) - new Date(a.created_at || 0);
            });

            adoptionList.innerHTML = sortedAdoptions.slice(0, 5).map(item => {
                const pet = item.pet || {};
                const petName = escapeHTML(pet.name || 'Hewan');
                const status = item.status || 'pending';
                const date = formatDate(item.created_at);
                const id = escapeHTML(item.id);

                const icon = status === 'approved' ? '💚' : status === 'rejected' ? '✕' : '⏳';

                return `
                    <a href="/adopter/history/${id}" class="group flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-border bg-white p-4 transition hover:border-primary/30 hover:bg-soft sm:p-5">
                        <div class="flex min-w-0 items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-secondary text-xl">${icon}</div>
                            <div class="min-w-0">
                                <h3 class="truncate font-extrabold text-dark transition group-hover:text-primary">${petName}</h3>
                                <p class="mt-1 text-xs text-muted">Pengajuan #${id}</p>
                                <p class="mt-1 text-xs text-muted">${date}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="rounded-full border px-3 py-1.5 text-xs font-bold ${statusColor(status)}">${formatStatus(status)}</span>
                            <span class="hidden text-lg text-primary transition group-hover:translate-x-1 sm:inline">→</span>
                        </div>
                    </a>
                `;
            }).join('');

        } catch (error) {
            loading.classList.add('hidden');
            errorBox.textContent = error.message || 'Terjadi kesalahan saat memuat dashboard.';
            errorBox.classList.remove('hidden');
        }
    }

    await loadDashboard();

    document.getElementById('logout-button').addEventListener('click', async () => {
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
});
</script>
@endpush
