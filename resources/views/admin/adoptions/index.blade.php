@extends('layouts.app')

@section('title', 'Kelola Pengajuan Adopsi - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">
    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">

        <a href="/admin/dashboard"
            class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-5 py-3 text-sm font-bold text-body shadow-sm transition hover:bg-secondary">
            ← Kembali ke Dashboard
        </a>

        <!-- Header -->
        <section class="mt-7 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <div class="mb-3 flex items-center gap-2 text-sm text-muted">
                    <a href="/admin/dashboard" class="hover:text-primary">Admin</a>
                    <span>/</span>
                    <span class="font-semibold text-primary">Pengajuan Adopsi</span>
                </div>

                <span class="text-xs font-extrabold tracking-[0.2em] text-primary">
                    ADMIN PANEL
                </span>

                <h1 class="mt-2 font-heading text-3xl font-extrabold text-dark md:text-4xl">
                    Kelola Pengajuan Adopsi
                </h1>

                <p class="mt-3 text-sm leading-6 text-body">
                    Pantau dan kelola seluruh pengajuan adopsi hewan PetCare.
                </p>
            </div>

            <div class="rounded-2xl border border-border bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Terakhir diperbarui</p>
                <p id="last-updated" class="mt-1 text-sm font-bold text-dark">-</p>
            </div>
        </section>

        <div id="alert-box" class="mt-6 hidden rounded-2xl p-4 text-sm"></div>

        <!-- Statistik -->
        <section class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">

            <div class="rounded-3xl border border-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Total Pengajuan</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary text-lg">📋</span>
                </div>
                <h2 id="total-count" class="mt-4 text-3xl font-extrabold text-dark">0</h2>
                <p class="mt-1 text-xs text-muted">Seluruh pengajuan</p>
            </div>

            <div class="rounded-3xl border border-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Menunggu</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg">⏳</span>
                </div>
                <h2 id="pending-count" class="mt-4 text-3xl font-extrabold text-amber-600">0</h2>
                <p class="mt-1 text-xs text-muted">Perlu ditinjau</p>
            </div>

            <div class="rounded-3xl border border-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Disetujui</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-lg">💚</span>
                </div>
                <h2 id="approved-count" class="mt-4 text-3xl font-extrabold text-green-600">0</h2>
                <p class="mt-1 text-xs text-muted">Pengajuan diterima</p>
            </div>

            <div class="rounded-3xl border border-border bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Ditolak</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-lg">❌</span>
                </div>
                <h2 id="rejected-count" class="mt-4 text-3xl font-extrabold text-red-600">0</h2>
                <p class="mt-1 text-xs text-muted">Pengajuan tidak diterima</p>
            </div>

        </section>

        <!-- Filter -->
        <section class="mt-7 rounded-3xl border border-border bg-white p-5 shadow-sm md:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end">

                <div class="flex-1">
                    <label for="search-input" class="mb-2 block text-sm font-bold text-dark">
                        Cari Pengajuan
                    </label>

                    <input
                        id="search-input"
                        type="text"
                        placeholder="Cari nama pemohon atau hewan..."
                        class="w-full rounded-2xl border border-border bg-cream px-5 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"
                    >
                </div>

                <div class="w-full lg:w-64">
                    <label for="status-filter" class="mb-2 block text-sm font-bold text-dark">
                        Filter Status Pengajuan
                    </label>

                    <select
                        id="status-filter"
                        class="w-full rounded-2xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-secondary"
                    >
                        <option value="all">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>

                <button id="reset-filter"
                    class="rounded-full border border-border px-6 py-3.5 text-sm font-bold text-primary transition hover:bg-secondary">
                    Reset
                </button>

            </div>
        </section>

        <!-- Daftar pengajuan -->
        <section class="mt-7 overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-3 border-b border-border px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-extrabold text-dark">Daftar Pengajuan</h2>
                    <p class="mt-1 text-xs text-muted">
                        Lihat informasi pemohon dan hewan yang diajukan.
                    </p>
                </div>

                <button id="refresh-button"
                    class="inline-flex items-center justify-center gap-2 rounded-full border border-border px-5 py-2.5 text-xs font-bold text-primary transition hover:bg-secondary">
                    ↻ Muat Ulang
                </button>
            </div>

            <!-- Loading -->
            <div id="loading" class="p-12 text-center">
                <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                <p class="mt-4 text-sm text-muted">Memuat data pengajuan...</p>
            </div>

            <!-- Error -->
            <div id="error-box" class="hidden p-12 text-center">
                <span class="text-4xl">⚠️</span>
                <h3 class="mt-4 font-bold text-dark">Gagal Memuat Pengajuan</h3>
                <p id="error-message" class="mt-2 text-sm text-red-600"></p>

                <button id="retry-button"
                    class="mt-5 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                    Coba Lagi
                </button>
            </div>

            <!-- Empty -->
            <div id="empty-box" class="hidden p-12 text-center">
                <span class="text-5xl">📋</span>
                <h3 class="mt-4 text-lg font-extrabold text-dark">Belum Ada Pengajuan</h3>
                <p id="empty-message" class="mt-2 text-sm text-muted">
                    Belum terdapat pengajuan adopsi.
                </p>
            </div>

            <!-- Table -->
            <div id="table-container" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-soft text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-6 py-5 font-bold">No.</th>
                                <th class="px-6 py-5 font-bold">Pemohon</th>
                                <th class="px-6 py-5 font-bold">Hewan</th>
                                <th class="px-6 py-5 font-bold">Tanggal</th>
                                <th class="px-6 py-5 font-bold">Status</th>
                                <th class="px-6 py-5 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="application-table" class="divide-y divide-border"></tbody>
                    </table>
                </div>
            </div>

            <div id="table-footer" class="hidden border-t border-border bg-soft/50 px-6 py-4">
                <p id="footer-info" class="text-xs text-muted"></p>
            </div>

        </section>

        <!-- Informasi bawah -->
        <section class="mt-7 flex flex-col gap-4 rounded-3xl bg-secondary p-6 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <div>
                <h3 class="font-extrabold text-dark">Ada pengajuan yang menunggu?</h3>
                <p class="mt-1 text-sm text-body">
                    Periksa detail pengajuan untuk meninjau permohonan adopter.
                </p>
            </div>

            <button id="pending-shortcut"
                class="shrink-0 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Lihat Pengajuan Menunggu →
            </button>
        </section>

    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const API_URL = 'http://127.0.0.1:8000/api';
    const token = sessionStorage.getItem('petcare_token');

    let user = null;

    try {
        user = JSON.parse(sessionStorage.getItem('petcare_user') || 'null');
    } catch {
        user = null;
    }

    if (!token || user?.role !== 'admin') {
        window.location.href = '/login';
        return;
    }

    const el = {
        loading: document.getElementById('loading'),
        error: document.getElementById('error-box'),
        errorMessage: document.getElementById('error-message'),
        empty: document.getElementById('empty-box'),
        emptyMessage: document.getElementById('empty-message'),
        tableContainer: document.getElementById('table-container'),
        table: document.getElementById('application-table'),
        footer: document.getElementById('table-footer'),
        footerInfo: document.getElementById('footer-info'),
        search: document.getElementById('search-input'),
        filter: document.getElementById('status-filter'),
        alert: document.getElementById('alert-box')
    };

    let applications = [];

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function getStatus(status) {
        const values = {
            pending: {
                label: 'Menunggu',
                className: 'bg-amber-50 text-amber-700',
                dot: 'bg-amber-500'
            },
            approved: {
                label: 'Disetujui',
                className: 'bg-green-50 text-green-700',
                dot: 'bg-green-500'
            },
            rejected: {
                label: 'Ditolak',
                className: 'bg-red-50 text-red-700',
                dot: 'bg-red-500'
            }
        };

        return values[status] || {
            label: status || 'Tidak diketahui',
            className: 'bg-gray-100 text-gray-600',
            dot: 'bg-gray-400'
        };
    }

    function formatDate(value) {
        if (!value) return '-';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '-';

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    function showAlert(message, type = 'success') {
        el.alert.className = type === 'success'
            ? 'mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700'
            : 'mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700';

        el.alert.textContent = message;
        el.alert.classList.remove('hidden');
    }

    async function fetchJSON(url) {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                throw new Error('Sesi login telah berakhir.');
            }

            if (response.status === 403) {
                throw new Error('Kamu tidak memiliki akses untuk melihat pengajuan.');
            }

            throw new Error(result.message || `Terjadi kesalahan HTTP ${response.status}.`);
        }

        return result;
    }

    function extractApplications(response) {
        if (Array.isArray(response)) return response;

        if (Array.isArray(response.data?.data)) return response.data.data;

        if (Array.isArray(response.data)) return response.data;

        if (Array.isArray(response.applications)) return response.applications;

        if (Array.isArray(response.adoptions)) return response.adoptions;

        return [];
    }

    function getApplicant(application) {
        const applicant =
            application.user ||
            application.adopter ||
            application.applicant ||
            {};

        return applicant.name ||
            application.user_name ||
            application.adopter_name ||
            'Pengguna';
    }

    function getPet(application) {
        const pet = application.pet || {};

        return pet.name ||
            application.pet_name ||
            'Hewan';
    }

    function updateStatistics() {
        const total = applications.length;
        const pending = applications.filter(item => item.status === 'pending').length;
        const approved = applications.filter(item => item.status === 'approved').length;
        const rejected = applications.filter(item => item.status === 'rejected').length;

        document.getElementById('total-count').textContent = total;
        document.getElementById('pending-count').textContent = pending;
        document.getElementById('approved-count').textContent = approved;
        document.getElementById('rejected-count').textContent = rejected;
    }

    function showLoading() {
        el.loading.classList.remove('hidden');
        el.error.classList.add('hidden');
        el.empty.classList.add('hidden');
        el.tableContainer.classList.add('hidden');
        el.footer.classList.add('hidden');
    }

    async function loadApplications() {
        showLoading();
        el.alert.classList.add('hidden');

        try {
            const response = await fetchJSON(`${API_URL}/adoptions`);

            applications = extractApplications(response);

            updateStatistics();

            document.getElementById('last-updated').textContent =
                new Date().toLocaleString('id-ID', {
                    dateStyle: 'medium',
                    timeStyle: 'short'
                });

            renderApplications();

        } catch (error) {
            el.error.classList.remove('hidden');
            el.errorMessage.textContent = error.message;
        } finally {
            el.loading.classList.add('hidden');
        }
    }

    function renderApplications() {
        const keyword = el.search.value.trim().toLowerCase();
        const selectedStatus = el.filter.value;

        const filtered = applications.filter(application => {
            const applicant = getApplicant(application).toLowerCase();
            const pet = getPet(application).toLowerCase();
            const id = String(application.id || '');

            const matchesSearch =
                applicant.includes(keyword) ||
                pet.includes(keyword) ||
                id.includes(keyword);

            const matchesStatus =
                selectedStatus === 'all' ||
                application.status === selectedStatus;

            return matchesSearch && matchesStatus;
        });

        if (filtered.length === 0) {
            el.tableContainer.classList.add('hidden');
            el.footer.classList.add('hidden');
            el.empty.classList.remove('hidden');

            el.emptyMessage.textContent = applications.length === 0
                ? 'Belum terdapat pengajuan adopsi.'
                : 'Tidak ada pengajuan yang sesuai dengan pencarian atau filter.';

            return;
        }

        el.empty.classList.add('hidden');
        el.tableContainer.classList.remove('hidden');
        el.footer.classList.remove('hidden');

        el.footerInfo.textContent =
            `Menampilkan ${filtered.length} dari ${applications.length} pengajuan`;

        el.table.innerHTML = filtered.map((application, index) => {
            const status = getStatus(application.status);

            return `
                <tr class="transition hover:bg-soft/60">

                    <td class="px-6 py-5 font-semibold text-muted">
                        ${index + 1}
                    </td>

                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-secondary font-extrabold text-primary">
                                ${escapeHTML(getApplicant(application).charAt(0).toUpperCase())}
                            </span>

                            <div>
                                <p class="font-bold text-dark">
                                    ${escapeHTML(getApplicant(application))}
                                </p>
                                <p class="mt-1 text-xs text-muted">
                                    Pengajuan #${escapeHTML(application.id)}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <span class="font-semibold text-dark">
                            ${escapeHTML(getPet(application))}
                        </span>
                    </td>

                    <td class="px-6 py-5 text-body">
                        ${formatDate(application.created_at)}
                    </td>

                    <td class="px-6 py-5">
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-xs font-bold ${status.className}">
                            <span class="h-1.5 w-1.5 rounded-full ${status.dot}"></span>
                            ${escapeHTML(status.label)}
                        </span>
                    </td>

                    <td class="px-6 py-5 text-center">
                        <a href="/admin/adoptions/${encodeURIComponent(application.id)}"
                            class="inline-flex items-center justify-center rounded-xl bg-secondary px-5 py-2.5 text-xs font-bold text-primary transition hover:bg-primary hover:text-white">
                            Detail →
                        </a>
                    </td>

                </tr>
            `;
        }).join('');
    }

    el.search.addEventListener('input', renderApplications);
    el.filter.addEventListener('change', renderApplications);

    document.getElementById('reset-filter').addEventListener('click', () => {
        el.search.value = '';
        el.filter.value = 'all';
        renderApplications();
    });

    document.getElementById('refresh-button').addEventListener('click', loadApplications);
    document.getElementById('retry-button').addEventListener('click', loadApplications);

    document.getElementById('pending-shortcut').addEventListener('click', () => {
        el.filter.value = 'pending';
        el.search.value = '';
        renderApplications();

        document.getElementById('status-filter').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    });

    loadApplications();

});
</script>
@endpush
