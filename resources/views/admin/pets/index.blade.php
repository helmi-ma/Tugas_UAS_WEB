@extends('layouts.app')

@section('title', 'Kelola Hewan - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <nav class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="/admin/dashboard" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xl text-white">🐾</span>
                <span class="text-2xl font-extrabold tracking-tight text-dark">Pet<span class="text-primary">Care.</span></span>
            </a>

            <div class="flex items-center gap-4">
                <a href="/admin/dashboard" class="text-sm font-semibold text-muted transition hover:text-primary">Dashboard</a>
                <button id="logout-button" class="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-hover">Keluar</button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">

        <section class="relative mb-8 overflow-hidden rounded-[2rem] bg-primary px-7 py-8 text-white shadow-sm md:px-10">
            <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/10"></div>

            <div class="relative z-10">
                <a href="/admin/dashboard" class="text-sm font-medium text-white/75 transition hover:text-white">← Kembali ke Dashboard</a>

                <div class="mt-7 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div>
                        <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wider text-white/90">ADMIN PANEL</span>
                        <h1 class="mt-5 text-3xl font-extrabold md:text-4xl">Kelola Hewan</h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-white/80 md:text-base">
                            Kelola informasi, foto, dan status hewan yang tersedia untuk diadopsi di PetCare.
                        </p>
                    </div>

                    <a href="/admin/pets/create" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-primary shadow-sm transition hover:-translate-y-0.5 hover:bg-secondary">
                        <span class="text-lg">+</span> Tambah Hewan
                    </a>
                </div>
            </div>
        </section>

        <section class="mb-8">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Statistik Data</p>
                <h2 class="mt-2 text-2xl font-extrabold text-dark">Ringkasan Hewan</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-muted">Total Hewan</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-2xl">🐾</span>
                    </div>
                    <p id="total-pets" class="mt-4 text-4xl font-extrabold tabular-nums text-dark">-</p>
                    <p class="mt-2 text-xs text-muted">Seluruh data hewan</p>
                </article>

                <article class="rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-muted">Tersedia</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-green-50 text-2xl">💚</span>
                    </div>
                    <p id="available-pets" class="mt-4 text-4xl font-extrabold tabular-nums text-green-600">-</p>
                    <p class="mt-2 text-xs text-muted">Siap untuk diadopsi</p>
                </article>

                <article class="rounded-3xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-muted">Sudah Diadopsi</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-2xl">❤️</span>
                    </div>
                    <p id="adopted-pets" class="mt-4 text-4xl font-extrabold tabular-nums text-primary">-</p>
                    <p class="mt-2 text-xs text-muted">Sudah memiliki keluarga</p>
                </article>
            </div>
        </section>

        <div id="success-message" class="mb-5 hidden rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700"></div>
        <div id="error-message" class="mb-5 hidden rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"></div>

        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-5 border-b border-border p-5 md:flex-row md:items-center md:p-7">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Manajemen Data</p>
                    <h2 class="mt-2 text-xl font-extrabold text-dark">Daftar Hewan</h2>
                    <p id="result-info" class="mt-1 text-sm text-muted">Menyiapkan data...</p>
                </div>

                <div class="relative w-full md:max-w-sm">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted">⌕</span>
                    <input
                        id="search-input"
                        type="search"
                        placeholder="Cari nama atau spesies hewan..."
                        class="w-full rounded-full border border-border bg-cream py-3 pl-11 pr-4 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"
                    >
                </div>
            </div>

            <div id="loading" class="py-20 text-center">
                <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                <p class="mt-4 text-sm text-muted">Memuat data hewan...</p>
            </div>

            <div id="empty-state" class="hidden px-6 py-20 text-center">
                <span class="text-5xl">🐾</span>
                <h3 class="mt-5 text-lg font-extrabold text-dark">Belum Ada Data Hewan</h3>
                <p class="mt-2 text-sm text-muted">Tambahkan data hewan untuk mulai mengelola katalog PetCare.</p>
                <a href="/admin/pets/create" class="mt-6 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">+ Tambah Hewan</a>
            </div>

            <div id="error-state" class="hidden px-6 py-16 text-center">
                <span class="text-4xl">⚠️</span>
                <p id="error-text" class="mt-4 text-sm text-red-600"></p>
                <button id="retry-button" class="mt-5 rounded-full bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-hover">Coba Lagi</button>
            </div>

            <div id="table-container" class="hidden overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-soft">
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-muted">
                            <th class="px-6 py-4">Hewan</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Usia</th>
                            <th class="px-5 py-4">Kelamin</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pets-table-body" class="divide-y divide-border"></tbody>
                </table>
            </div>

            <div id="pagination-area" class="hidden border-t border-border px-5 py-6">
                <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <p id="pagination-info" class="text-xs text-muted"></p>
                    <div id="pagination" class="flex flex-wrap items-center justify-center gap-2"></div>
                </div>
            </div>

        </section>

        <div class="mt-7 flex flex-col items-start justify-between gap-3 rounded-3xl bg-secondary px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-bold text-dark">Ingin menambahkan sahabat baru?</h3>
                <p class="mt-1 text-sm text-body">Tambahkan informasi dan foto hewan ke katalog PetCare.</p>
            </div>
            <a href="/admin/pets/create" class="shrink-0 rounded-full bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Tambah Hewan →</a>
        </div>

    </main>

    <footer class="mt-12 border-t border-border bg-white px-6 py-6 text-center text-xs text-muted">
        © {{ date('Y') }} PetCare. All rights reserved.
    </footer>
</div>
@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const API_URL = '/api';
        const PER_PAGE = 10;

        const elements = {
            loading: document.getElementById('loading'),
            empty: document.getElementById('empty-state'),
            error: document.getElementById('error-state'),
            errorText: document.getElementById('error-text'),
            table: document.getElementById('table-container'),
            tbody: document.getElementById('pets-table-body'),
            pagination: document.getElementById('pagination'),
            paginationArea: document.getElementById('pagination-area'),
            paginationInfo: document.getElementById('pagination-info'),
            search: document.getElementById('search-input'),
            resultInfo: document.getElementById('result-info'),
            total: document.getElementById('total-pets'),
            available: document.getElementById('available-pets'),
            adopted: document.getElementById('adopted-pets'),
            success: document.getElementById('success-message'),
            errorMessage: document.getElementById('error-message')
        };

        const token = sessionStorage.getItem('petcare_token');

        let allPets = [];
        let filteredPets = [];
        let currentPage = 1;
        let searchTimer = null;

        if (!token) {
            window.location.href = '/login';
            return;
        }

        let user = {};

        try {
            user = JSON.parse(sessionStorage.getItem('petcare_user') || '{}');
        } catch {
            user = {};
        }

        if (user.role !== 'admin') {
            window.location.href = '/login';
            return;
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

        function extractPets(response) {
            if (Array.isArray(response)) {
                return {
                    items: response,
                    meta: {}
                };
            }

            if (Array.isArray(response.data?.data)) {
                return {
                    items: response.data.data,
                    meta: response.data.meta || response.data
                };
            }

            if (Array.isArray(response.data)) {
                return {
                    items: response.data,
                    meta: response.meta || response
                };
            }

            if (Array.isArray(response.pets)) {
                return {
                    items: response.pets,
                    meta: response.meta || response
                };
            }

            return {
                items: [],
                meta: response.meta || response
            };
        }

        async function apiRequest(url, options = {}) {
            const response = await fetch(url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    ...(options.headers || {})
                }
            });

            const text = await response.text();
            let result = {};

            try {
                result = text ? JSON.parse(text) : {};
            } catch {
                throw new Error('Respons server tidak dapat dibaca.');
            }

            if (!response.ok) {
                if (response.status === 401) {
                    sessionStorage.removeItem('petcare_token');
                    sessionStorage.removeItem('petcare_user');
                    window.location.href = '/login';
                    throw new Error('Sesi berakhir. Silakan login kembali.');
                }

                if (response.status === 403) {
                    throw new Error('Kamu tidak memiliki akses admin.');
                }

                throw new Error(result.message || `Terjadi kesalahan (${response.status}).`);
            }

            return result;
        }

        function showLoading() {
            elements.loading.classList.remove('hidden');
            elements.empty.classList.add('hidden');
            elements.error.classList.add('hidden');
            elements.table.classList.add('hidden');
            elements.paginationArea.classList.add('hidden');
        }

        function showError(message) {
            elements.loading.classList.add('hidden');
            elements.table.classList.add('hidden');
            elements.empty.classList.add('hidden');
            elements.paginationArea.classList.add('hidden');
            elements.error.classList.remove('hidden');
            elements.errorText.textContent = message;
        }

        function updateSummary() {
            const total = allPets.length;
            const available = allPets.filter(pet => pet.status === 'available').length;
            const adopted = allPets.filter(pet => pet.status === 'adopted').length;

            elements.total.textContent = total.toLocaleString('id-ID');
            elements.available.textContent = available.toLocaleString('id-ID');
            elements.adopted.textContent = adopted.toLocaleString('id-ID');
        }

        async function loadAllPets() {
            const collectedPets = [];
            let page = 1;
            let hasMore = true;
            const requestLimit = 100;

            while (hasMore && page <= 100) {
                const params = new URLSearchParams({
                    page: String(page),
                    per_page: String(requestLimit),
                    sort_by: 'created_at',
                    sort_order: 'desc'
                });

                const response = await apiRequest(`${API_URL}/pets?${params.toString()}`);
                const result = extractPets(response);
                const pets = result.items;
                const meta = result.meta || {};

                collectedPets.push(...pets);

                const current = Number(meta.current_page || page);
                const last = Number(meta.last_page || 0);
                const total = Number(meta.total || 0);

                if (last > 0) {
                    hasMore = current < last;
                } else if (total > 0) {
                    hasMore = collectedPets.length < total;
                } else {
                    hasMore = pets.length >= requestLimit;
                }

                if (!pets.length) {
                    hasMore = false;
                }

                page++;
            }

            const uniquePets = new Map();

            collectedPets.forEach(pet => {
                if (pet.id !== undefined && pet.id !== null) {
                    uniquePets.set(String(pet.id), pet);
                }
            });

            allPets = Array.from(uniquePets.values());

            updateSummary();
        }

        function renderPets(pets) {
            if (!pets.length) {
                elements.empty.classList.remove('hidden');
                elements.table.classList.add('hidden');
                elements.paginationArea.classList.add('hidden');
                return;
            }

            elements.empty.classList.add('hidden');
            elements.table.classList.remove('hidden');

            elements.tbody.innerHTML = pets.map(pet => {
                const image = pet.image_url || 'https://placehold.co/120x120?text=PetCare';
                const category = pet.category?.name || pet.category_name || '-';
                const gender = pet.gender === 'male'
                    ? 'Jantan'
                    : pet.gender === 'female'
                        ? 'Betina'
                        : '-';

                const available = pet.status === 'available';

                return `
                    <tr class="transition hover:bg-soft/60">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <img
                                    src="${escapeHTML(image)}"
                                    alt="${escapeHTML(pet.name)}"
                                    class="h-14 w-14 shrink-0 rounded-2xl border border-border bg-soft object-cover"
                                    onerror="this.onerror=null;this.src='https://placehold.co/120x120?text=PetCare'"
                                >
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-dark">${escapeHTML(pet.name)}</p>
                                    <p class="mt-1 max-w-52 truncate text-xs text-muted">
                                        ${escapeHTML(pet.species || '-')}
                                        ${pet.breed ? '• ' + escapeHTML(pet.breed) : ''}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-5 py-4 text-sm font-medium text-body">
                            ${escapeHTML(category)}
                        </td>

                        <td class="px-5 py-4 text-sm text-body">
                            ${escapeHTML(pet.age)} bulan
                        </td>

                        <td class="px-5 py-4 text-sm text-body">
                            ${gender}
                        </td>

                        <td class="px-5 py-4">
                            <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-bold ${
                                available
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-gray-100 text-gray-600'
                            }">
                                <span class="mr-1.5">●</span>
                                ${available ? 'Tersedia' : 'Sudah Diadopsi'}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a
                                    href="/admin/pets/${encodeURIComponent(pet.id)}/edit"
                                    class="rounded-full border border-border px-4 py-2 text-xs font-bold text-primary transition hover:bg-secondary">
                                    Edit
                                </a>

                                <button
                                    type="button"
                                    data-delete-id="${escapeHTML(pet.id)}"
                                    data-delete-name="${escapeHTML(pet.name)}"
                                    class="rounded-full border border-red-200 px-4 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function renderPagination() {
            const total = filteredPets.length;
            const lastPage = Math.max(1, Math.ceil(total / PER_PAGE));

            currentPage = Math.min(currentPage, lastPage);

            const from = total === 0 ? 0 : (currentPage - 1) * PER_PAGE + 1;
            const to = Math.min(currentPage * PER_PAGE, total);

            elements.paginationInfo.textContent =
                `Menampilkan ${from}–${to} dari ${total} hewan`;

            if (lastPage <= 1) {
                elements.pagination.innerHTML = '';
                elements.paginationArea.classList.remove('hidden');
                return;
            }

            let html = `
                <button
                    type="button"
                    data-page="${currentPage - 1}"
                    ${currentPage === 1 ? 'disabled' : ''}
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                    ←
                </button>
            `;

            for (let page = 1; page <= lastPage; page++) {
                html += `
                    <button
                        type="button"
                        data-page="${page}"
                        class="flex h-10 w-10 items-center justify-center rounded-full border text-sm font-bold transition ${
                            page === currentPage
                                ? 'border-primary bg-primary text-white shadow-sm'
                                : 'border-border bg-white text-dark hover:bg-secondary'
                        }">
                        ${page}
                    </button>
                `;
            }

            html += `
                <button
                    type="button"
                    data-page="${currentPage + 1}"
                    ${currentPage === lastPage ? 'disabled' : ''}
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                    →
                </button>
            `;

            elements.pagination.innerHTML = html;
            elements.paginationArea.classList.remove('hidden');
        }

        function applySearch(page = 1) {
            const keyword = elements.search.value.trim().toLowerCase();

            filteredPets = allPets.filter(pet => {
                const searchable = [
                    pet.name,
                    pet.species,
                    pet.breed,
                    pet.category?.name,
                    pet.category_name
                ];

                return searchable.some(value =>
                    String(value || '').toLowerCase().includes(keyword)
                );
            });

            const lastPage = Math.max(1, Math.ceil(filteredPets.length / PER_PAGE));

            currentPage = Math.min(Math.max(1, page), lastPage);

            const start = (currentPage - 1) * PER_PAGE;
            const visiblePets = filteredPets.slice(start, start + PER_PAGE);

            elements.resultInfo.textContent =
                `${filteredPets.length.toLocaleString('id-ID')} data hewan ditemukan`;

            renderPets(visiblePets);
            renderPagination();
        }

        async function loadPets() {
            showLoading();

            elements.success.classList.add('hidden');
            elements.errorMessage.classList.add('hidden');

            try {
                await loadAllPets();

                elements.loading.classList.add('hidden');

                applySearch(1);
            } catch (error) {
                showError(error.message);
            }
        }

        async function deletePet(id, name) {
            const confirmed = confirm(
                `Apakah kamu yakin ingin menghapus hewan "${name}"?`
            );

            if (!confirmed) return;

            try {
                await apiRequest(`${API_URL}/pets/${encodeURIComponent(id)}`, {
                    method: 'DELETE'
                });

                elements.success.textContent =
                    `Data hewan "${name}" berhasil dihapus.`;

                elements.success.classList.remove('hidden');

                allPets = allPets.filter(pet => String(pet.id) !== String(id));

                updateSummary();

                applySearch(currentPage);
            } catch (error) {
                elements.errorMessage.textContent = error.message;
                elements.errorMessage.classList.remove('hidden');
            }
        }

        elements.search.addEventListener('input', () => {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {
                applySearch(1);
            }, 300);
        });

        elements.tbody.addEventListener('click', event => {
            const button = event.target.closest('[data-delete-id]');

            if (!button) return;

            deletePet(
                button.dataset.deleteId,
                button.dataset.deleteName
            );
        });

        elements.pagination.addEventListener('click', event => {
            const button = event.target.closest('[data-page]');

            if (!button || button.disabled) return;

            const page = Number(button.dataset.page);
            const lastPage = Math.max(1, Math.ceil(filteredPets.length / PER_PAGE));

            if (!Number.isInteger(page) || page < 1 || page > lastPage) {
                return;
            }

            applySearch(page);
        });

        document.getElementById('retry-button').addEventListener('click', () => {
            loadPets();
        });

        document.getElementById('logout-button').addEventListener('click', async () => {
            if (!confirm('Yakin ingin keluar dari akun admin?')) return;

            try {
                await apiRequest(`${API_URL}/logout`, {
                    method: 'POST'
                });
            } catch (error) {
                console.error(error);
            }

            sessionStorage.removeItem('petcare_token');
            sessionStorage.removeItem('petcare_user');

            window.location.href = '/login';
        });

        loadPets();
    });
</script>
@endpush
