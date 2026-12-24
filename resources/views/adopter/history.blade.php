@extends('layouts.app')

@section('title', 'Riwayat Adopsi - PetCare')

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
                <button id="logout-button" class="rounded-full border border-border px-5 py-2.5 text-sm font-bold text-dark transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">Keluar</button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-12">

        <a href="/adopter/dashboard" class="inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
            ← Kembali ke Dashboard
        </a>

        <div class="mb-9 mt-7">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Aktivitas Adopsi</p>
            <h1 class="mt-3 text-3xl font-extrabold text-dark md:text-4xl">Riwayat Adopsi</h1>
            <p class="mt-3 max-w-xl text-sm leading-7 text-muted">Pantau semua pengajuan adopsi dan perjalananmu dalam menemukan sahabat baru.</p>
        </div>

        <section class="mb-10 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-secondary text-2xl">📋</span>
                    <span class="text-xs font-semibold text-muted">Keseluruhan</span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Total Pengajuan</p>
                <p id="total-count" class="mt-1 text-3xl font-extrabold text-dark">-</p>
            </div>

            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-2xl">⏳</span>
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-600">Pending</span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Menunggu</p>
                <p id="pending-count" class="mt-1 text-3xl font-extrabold text-amber-500">-</p>
            </div>

            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-2xl">💚</span>
                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-600">Approved</span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Disetujui</p>
                <p id="approved-count" class="mt-1 text-3xl font-extrabold text-green-600">-</p>
            </div>

            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-2xl">✕</span>
                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-600">Rejected</span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Ditolak</p>
                <p id="rejected-count" class="mt-1 text-3xl font-extrabold text-red-600">-</p>
            </div>
        </section>

        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-6 md:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">Perjalanan Adopsimu</p>
                    <h2 class="mt-2 text-xl font-extrabold text-dark md:text-2xl">Semua Pengajuan</h2>
                    <p class="mt-1 text-sm text-muted">Daftar seluruh pengajuan adopsi hewanmu.</p>
                </div>

                <a href="/pets" class="rounded-full bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-hover">
                    Cari Hewan →
                </a>
            </div>

            <div class="p-5 sm:p-7 md:p-8">

                <div id="history-loading" class="py-14 text-center">
                    <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                    <p class="mt-4 text-sm text-muted">Memuat riwayat adopsi...</p>
                </div>

                <div id="history-error" class="hidden rounded-2xl border border-red-100 bg-red-50 p-5 text-sm text-red-600">
                    <p id="history-error-message"></p>
                    <button id="retry-button" class="mt-4 rounded-full bg-white px-5 py-2 font-bold text-red-600 transition hover:bg-red-100">Coba Lagi</button>
                </div>

                <div id="history-empty" class="hidden rounded-2xl bg-soft px-5 py-14 text-center">
                    <div class="text-6xl">🐾</div>
                    <h3 class="mt-5 text-xl font-extrabold text-dark">Belum Ada Pengajuan</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-muted">Kamu belum mengajukan adopsi hewan. Yuk, temukan sahabat baru yang sedang menunggu keluarga!</p>
                    <a href="/pets" class="mt-6 inline-flex rounded-full bg-primary px-7 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Temukan Hewan →</a>
                </div>

                <div id="history-list" class="hidden space-y-4"></div>

                <div id="pagination" class="mt-8 hidden flex-col items-center justify-between gap-4 border-t border-border pt-6 sm:flex-row">
                    <p id="page-information" class="text-sm text-muted"></p>

                    <div class="flex items-center gap-2">
                        <button id="previous-page" class="flex h-10 w-10 items-center justify-center rounded-full border border-border text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-30">←</button>
                        <div id="page-numbers" class="flex items-center gap-2"></div>
                        <button id="next-page" class="flex h-10 w-10 items-center justify-center rounded-full border border-border text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-30">→</button>
                    </div>
                </div>

            </div>
        </section>

        <section class="mt-9 flex flex-col items-center justify-between gap-5 rounded-3xl bg-secondary px-7 py-7 text-center sm:flex-row sm:text-left">
            <div>
                <h3 class="text-lg font-extrabold text-dark">Masih mencari sahabat baru?</h3>
                <p class="mt-1 text-sm text-body">Temukan hewan yang siap menjadi bagian dari keluargamu.</p>
            </div>
            <a href="/pets" class="shrink-0 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Jelajahi Hewan →</a>
        </section>

    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = sessionStorage.getItem('petcare_token');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    const loading = document.getElementById('history-loading');
    const errorBox = document.getElementById('history-error');
    const errorMessage = document.getElementById('history-error-message');
    const emptyBox = document.getElementById('history-empty');
    const historyList = document.getElementById('history-list');
    const pagination = document.getElementById('pagination');

    let currentPage = 1;
    let lastPage = 1;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function getStatusLabel(status) {
        const labels = {
            pending: 'Menunggu',
            approved: 'Disetujui',
            rejected: 'Ditolak'
        };

        return labels[status] || status || 'Tidak diketahui';
    }

    function getStatusClass(status) {
        const classes = {
            pending: 'bg-amber-50 text-amber-700 border-amber-100',
            approved: 'bg-green-50 text-green-700 border-green-100',
            rejected: 'bg-red-50 text-red-700 border-red-100'
        };

        return classes[status] || 'bg-gray-100 text-gray-600 border-gray-200';
    }

    function formatDate(date) {
        if (!date) return '-';

        const parsedDate = new Date(date);

        if (Number.isNaN(parsedDate.getTime())) return '-';

        return parsedDate.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function extractAdoptions(result) {
        const candidates = [
            result.data?.data,
            result.data,
            result.adoptions,
            result
        ];

        const items = candidates.find(Array.isArray) || [];

        const paginationData = result.data?.current_page
            ? result.data
            : result;

        return {
            items,
            currentPage: paginationData.current_page || 1,
            lastPage: paginationData.last_page || 1,
            total: paginationData.total ?? items.length
        };
    }

    function renderAdoptions(adoptions) {
        historyList.innerHTML = adoptions.map(item => {
            const pet = item.pet || {};
            const status = item.status || 'pending';
            const image = pet.image_url || 'https://placehold.co/400x300?text=PetCare';
            const id = escapeHTML(item.id);

            const icon = status === 'approved'
                ? '💚'
                : status === 'rejected'
                    ? '✕'
                    : '⏳';

            return `
                <article class="group flex flex-col gap-5 rounded-2xl border border-border bg-white p-4 transition hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-md sm:flex-row sm:items-center sm:p-5">
                    <div class="relative shrink-0">
                        <img
                            src="${escapeHTML(image)}"
                            alt="${escapeHTML(pet.name || 'Hewan')}"
                            class="h-48 w-full rounded-xl bg-secondary object-cover sm:h-32 sm:w-40"
                            onerror="this.onerror=null;this.src='https://placehold.co/400x300?text=PetCare'"
                        >
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[10px] font-bold text-primary shadow-sm">🐾 PetCare</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-extrabold text-dark transition group-hover:text-primary">${escapeHTML(pet.name || 'Hewan')}</h3>
                            <span class="rounded-full border px-3 py-1 text-xs font-bold ${getStatusClass(status)}">${getStatusLabel(status)}</span>
                        </div>

                        <p class="mt-2 text-xs font-semibold text-primary">Pengajuan #${id}</p>

                        <p class="mt-1 text-xs text-muted">Diajukan: ${formatDate(item.created_at)}</p>

                        <p class="mt-3 line-clamp-2 text-sm leading-6 text-body">${escapeHTML(item.reason || 'Tidak ada alasan tercatat.')}</p>
                    </div>

                    <a
                        href="/adopter/history/${encodeURIComponent(item.id)}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full border border-primary px-6 py-3 text-sm font-bold text-primary transition hover:bg-primary hover:text-white"
                    >
                        Lihat Detail <span>→</span>
                    </a>
                </article>
            `;
        }).join('');

        historyList.classList.remove('hidden');
    }

    function renderPagination() {
        if (lastPage <= 1) {
            pagination.classList.add('hidden');
            return;
        }

        pagination.classList.remove('hidden');

        document.getElementById('page-information').textContent =
            `Halaman ${currentPage} dari ${lastPage}`;

        document.getElementById('previous-page').disabled = currentPage <= 1;
        document.getElementById('next-page').disabled = currentPage >= lastPage;

        const pageNumbers = document.getElementById('page-numbers');
        const pages = [];

        let start = Math.max(1, currentPage - 2);
        let end = Math.min(lastPage, currentPage + 2);

        if (currentPage <= 2) end = Math.min(lastPage, 4);
        if (currentPage >= lastPage - 1) start = Math.max(1, lastPage - 3);

        for (let page = start; page <= end; page++) {
            pages.push(`
                <button
                    data-page="${page}"
                    class="h-10 w-10 rounded-full text-sm font-bold transition ${
                        page === currentPage
                            ? 'bg-primary text-white shadow-sm'
                            : 'border border-border bg-white text-dark hover:border-primary hover:bg-secondary'
                    }"
                >${page}</button>
            `);
        }

        pageNumbers.innerHTML = pages.join('');

        pageNumbers.querySelectorAll('[data-page]').forEach(button => {
            button.addEventListener('click', () => {
                loadHistory(Number(button.dataset.page));
            });
        });
    }

    async function loadHistory(page = 1) {
        loading.classList.remove('hidden');
        errorBox.classList.add('hidden');
        emptyBox.classList.add('hidden');
        historyList.classList.add('hidden');
        pagination.classList.add('hidden');

        try {
            const response = await fetch(`/api/my-adoptions?page=${page}`, { headers });

            if (response.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                throw new Error('Gagal mengambil riwayat adopsi.');
            }

            const result = await response.json();
            const data = extractAdoptions(result);
            const adoptions = data.items;

            currentPage = data.currentPage;
            lastPage = data.lastPage;

            document.getElementById('total-count').textContent = data.total;

            document.getElementById('pending-count').textContent =
                adoptions.filter(item => item.status === 'pending').length;

            document.getElementById('approved-count').textContent =
                adoptions.filter(item => item.status === 'approved').length;

            document.getElementById('rejected-count').textContent =
                adoptions.filter(item => item.status === 'rejected').length;

            loading.classList.add('hidden');

            if (adoptions.length === 0) {
                emptyBox.classList.remove('hidden');
                return;
            }

            renderAdoptions(adoptions);
            renderPagination();

        } catch (error) {
            loading.classList.add('hidden');
            errorMessage.textContent = error.message || 'Terjadi kesalahan saat memuat riwayat.';
            errorBox.classList.remove('hidden');
        }
    }

    document.getElementById('previous-page').addEventListener('click', () => {
        if (currentPage > 1) loadHistory(currentPage - 1);
    });

    document.getElementById('next-page').addEventListener('click', () => {
        if (currentPage < lastPage) loadHistory(currentPage + 1);
    });

    document.getElementById('retry-button').addEventListener('click', () => {
        loadHistory(currentPage);
    });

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

    loadHistory();
});
</script>
@endpush
