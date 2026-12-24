@extends('layouts.app')

@section('title', 'Kelola Kategori - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">

        <a href="/admin/dashboard"
            class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-5 py-3 text-sm font-bold text-body shadow-sm transition hover:bg-secondary">
            ← Kembali ke Dashboard
        </a>

        <section class="relative mt-7 overflow-hidden rounded-[2rem] bg-primary px-7 py-8 text-white shadow-sm md:px-10">
            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/10"></div>

            <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                <div>
                    <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wider">
                        ADMIN PANEL
                    </span>

                    <h1 class="mt-5 text-3xl font-extrabold md:text-4xl">
                        Kelola Kategori
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/80">
                        Tambah, lihat, dan kelola kategori hewan yang tersedia di PetCare.
                    </p>
                </div>

                <a href="/admin/categories/create"
                    class="inline-flex shrink-0 items-center justify-center rounded-full bg-white px-6 py-3.5 text-sm font-bold text-primary shadow-sm transition hover:bg-secondary">
                    + Tambah Kategori
                </a>
            </div>
        </section>

        <div id="alert-box" class="mt-6 hidden rounded-2xl p-4 text-sm"></div>

        <section class="mt-7 grid gap-5 sm:grid-cols-2">

            <div class="rounded-3xl border border-border bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Total Kategori</p>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">📁</span>
                </div>

                <h2 id="total-categories" class="mt-4 text-3xl font-extrabold text-dark">0</h2>
                <p class="mt-1 text-xs text-muted">Seluruh kategori hewan</p>
            </div>

            <div class="rounded-3xl border border-border bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">Kategori Ditampilkan</p>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">🐾</span>
                </div>

                <h2 id="shown-categories" class="mt-4 text-3xl font-extrabold text-primary">0</h2>
                <p class="mt-1 text-xs text-muted">Hasil kategori saat ini</p>
            </div>

        </section>

        <section class="mt-6 rounded-3xl border border-border bg-white p-5 shadow-sm md:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-extrabold text-dark">Cari Kategori</h2>
                    <p class="mt-1 text-xs text-muted">Temukan kategori berdasarkan nama atau deskripsi.</p>
                </div>

                <button id="reset-search"
                    class="rounded-full border border-border px-4 py-2 text-xs font-bold text-primary transition hover:bg-secondary">
                    Reset Pencarian
                </button>
            </div>

            <div class="relative mt-5">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg text-muted">⌕</span>

                <input type="text" id="search-category"
                    placeholder="Masukkan nama kategori..."
                    class="w-full rounded-2xl border border-border bg-cream py-4 pl-12 pr-4 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
            </div>
        </section>

        <section class="mt-6 overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-border px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-extrabold text-dark">Daftar Kategori</h2>
                    <p class="mt-1 text-xs text-muted">Kelola seluruh kategori hewan PetCare.</p>
                </div>

                <span id="category-count-label" class="text-xs font-semibold text-muted">
                    Memuat data...
                </span>
            </div>

            <div id="loading" class="p-12 text-center">
                <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                <p class="mt-4 text-sm text-muted">Memuat data kategori...</p>
            </div>

            <div id="error-box" class="hidden p-10 text-center">
                <span class="text-4xl">⚠️</span>
                <h3 class="mt-4 font-bold text-dark">Gagal Memuat Kategori</h3>
                <p id="error-message" class="mt-2 text-sm text-red-600"></p>

                <button id="retry-button"
                    class="mt-5 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                    Coba Lagi
                </button>
            </div>

            <div id="empty-box" class="hidden p-12 text-center">
                <span class="text-5xl">🐾</span>
                <h3 class="mt-4 text-lg font-extrabold text-dark">Belum Ada Kategori</h3>
                <p id="empty-message" class="mt-2 text-sm text-muted">
                    Silakan tambahkan kategori hewan terlebih dahulu.
                </p>

                <a href="/admin/categories/create"
                    class="mt-5 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                    + Tambah Kategori
                </a>
            </div>

            <div id="table-container" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-soft text-muted">
                            <tr>
                                <th class="px-6 py-5 font-bold">No.</th>
                                <th class="px-6 py-5 font-bold">Nama Kategori</th>
                                <th class="px-6 py-5 font-bold">Deskripsi</th>
                                <th class="px-6 py-5 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="category-table" class="divide-y divide-border"></tbody>
                    </table>
                </div>
            </div>

            <div id="table-footer" class="hidden border-t border-border bg-soft/50 px-6 py-4">
                <p id="footer-info" class="text-xs text-muted"></p>
            </div>

        </section>

        <section class="mt-7 flex flex-col justify-between gap-4 rounded-3xl bg-secondary p-6 sm:flex-row sm:items-center md:px-8">
            <div>
                <h3 class="font-extrabold text-dark">Ingin menambahkan kategori baru?</h3>
                <p class="mt-1 text-sm text-body">Tambahkan kategori untuk memperluas pilihan hewan PetCare.</p>
            </div>

            <a href="/admin/categories/create"
                class="inline-flex shrink-0 items-center justify-center rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Tambah Kategori →
            </a>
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

    const elements = {
        loading: document.getElementById('loading'),
        error: document.getElementById('error-box'),
        errorMessage: document.getElementById('error-message'),
        empty: document.getElementById('empty-box'),
        emptyMessage: document.getElementById('empty-message'),
        tableContainer: document.getElementById('table-container'),
        table: document.getElementById('category-table'),
        search: document.getElementById('search-category'),
        total: document.getElementById('total-categories'),
        shown: document.getElementById('shown-categories'),
        alert: document.getElementById('alert-box'),
        countLabel: document.getElementById('category-count-label'),
        footer: document.getElementById('table-footer'),
        footerInfo: document.getElementById('footer-info')
    };

    let categories = [];
    let searchTimer = null;

    if (!token || user?.role !== 'admin') {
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

    function showAlert(message, type = 'success') {
        elements.alert.className = type === 'success'
            ? 'mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700'
            : 'mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700';

        elements.alert.textContent = message;
        elements.alert.classList.remove('hidden');

        elements.alert.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    async function fetchJSON(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`,
                ...(options.headers || {})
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
                throw new Error('Kamu tidak memiliki akses untuk melakukan tindakan ini.');
            }

            if (response.status === 404) {
                throw new Error('Data kategori tidak ditemukan.');
            }

            if (response.status === 409) {
                throw new Error(result.message || 'Kategori tidak dapat dihapus karena masih digunakan.');
            }

            throw new Error(result.message || `Terjadi kesalahan HTTP ${response.status}.`);
        }

        return result;
    }

    function extractCategories(response) {
        if (Array.isArray(response)) {
            return response;
        }

        if (Array.isArray(response.data?.data)) {
            return response.data.data;
        }

        if (Array.isArray(response.data)) {
            return response.data;
        }

        if (Array.isArray(response.categories)) {
            return response.categories;
        }

        return [];
    }

    function showLoading() {
        elements.loading.classList.remove('hidden');
        elements.error.classList.add('hidden');
        elements.empty.classList.add('hidden');
        elements.tableContainer.classList.add('hidden');
        elements.footer.classList.add('hidden');
    }

    async function loadCategories() {
        showLoading();
        elements.alert.classList.add('hidden');

        try {
            const response = await fetchJSON(`${API_URL}/categories`);

            categories = extractCategories(response);

            elements.total.textContent = categories.length.toLocaleString('id-ID');

            renderCategories();
        } catch (error) {
            elements.error.classList.remove('hidden');
            elements.errorMessage.textContent = error.message;
            elements.countLabel.textContent = 'Gagal memuat data';
        } finally {
            elements.loading.classList.add('hidden');
        }
    }

    function renderCategories() {
        const keyword = elements.search.value.trim().toLowerCase();

        const filtered = categories.filter(category => {
            const name = String(category.name || '').toLowerCase();
            const description = String(category.description || '').toLowerCase();

            return name.includes(keyword) || description.includes(keyword);
        });

        elements.shown.textContent = filtered.length.toLocaleString('id-ID');
        elements.countLabel.textContent = `${filtered.length} kategori ditemukan`;

        if (filtered.length === 0) {
            elements.tableContainer.classList.add('hidden');
            elements.footer.classList.add('hidden');
            elements.empty.classList.remove('hidden');

            elements.emptyMessage.textContent = categories.length === 0
                ? 'Silakan tambahkan kategori hewan terlebih dahulu.'
                : 'Tidak ada kategori yang sesuai dengan pencarianmu.';

            return;
        }

        elements.empty.classList.add('hidden');
        elements.tableContainer.classList.remove('hidden');
        elements.footer.classList.remove('hidden');

        elements.footerInfo.textContent =
            `Menampilkan ${filtered.length} dari ${categories.length} kategori`;

        elements.table.innerHTML = filtered.map((category, index) => `
            <tr class="transition hover:bg-soft/70">
                <td class="px-6 py-5 text-sm font-medium text-muted">
                    ${index + 1}
                </td>

                <td class="px-6 py-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary text-lg">🐾</span>
                        <span class="font-bold text-dark">
                            ${escapeHTML(category.name)}
                        </span>
                    </div>
                </td>

                <td class="max-w-lg px-6 py-5 text-sm leading-6 text-body">
                    ${escapeHTML(category.description || 'Tidak ada deskripsi')}
                </td>

                <td class="px-6 py-5">
                    <div class="flex items-center justify-center gap-2">
                        <a href="/admin/categories/${encodeURIComponent(category.id)}/edit"
                            class="rounded-xl bg-secondary px-4 py-2.5 text-xs font-bold text-primary transition hover:bg-primary hover:text-white">
                            Edit
                        </a>

                        <button type="button"
                            data-delete-id="${escapeHTML(category.id)}"
                            data-delete-name="${escapeHTML(category.name)}"
                            class="rounded-xl bg-red-50 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-600 hover:text-white">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    async function deleteCategory(id, name) {
        const confirmed = confirm(
            `Apakah kamu yakin ingin menghapus kategori "${name}"?`
        );

        if (!confirmed) return;

        try {
            const response = await fetchJSON(`${API_URL}/categories/${encodeURIComponent(id)}`, {
                method: 'DELETE'
            });

            categories = categories.filter(category => String(category.id) !== String(id));

            elements.total.textContent = categories.length.toLocaleString('id-ID');

            renderCategories();

            showAlert(response.message || `Kategori "${name}" berhasil dihapus.`);
        } catch (error) {
            showAlert(error.message, 'error');
        }
    }

    elements.search.addEventListener('input', () => {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            renderCategories();
        }, 250);
    });

    document.getElementById('reset-search').addEventListener('click', () => {
        elements.search.value = '';
        renderCategories();
        elements.search.focus();
    });

    elements.table.addEventListener('click', event => {
        const button = event.target.closest('[data-delete-id]');

        if (!button) return;

        deleteCategory(
            button.dataset.deleteId,
            button.dataset.deleteName
        );
    });

    document.getElementById('retry-button').addEventListener('click', loadCategories);

    loadCategories();
});
</script>
@endpush
