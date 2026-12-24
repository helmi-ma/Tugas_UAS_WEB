@extends('layouts.app')

@section('title', 'Katalog Hewan - PetCare')

@section('content')

@include('components.navbar')

<main class="min-h-screen bg-cream">

    <section class="relative overflow-hidden bg-soft px-6 py-20 lg:px-8">
        <div class="pointer-events-none absolute -right-24 -top-32 h-96 w-96 rounded-full bg-primary/5"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-primary/5"></div>

        <div class="relative mx-auto max-w-7xl">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-5 py-2 text-xs font-bold uppercase tracking-[0.18em] text-primary shadow-sm">
                    <span>🐾</span>
                    Temukan teman terbaikmu
                </span>

                <h1 class="mt-6 font-heading text-4xl font-extrabold leading-tight text-dark sm:text-5xl lg:text-6xl">
                    Temukan Sahabat,
                    <span class="text-primary">Berikan Kasih Sayang.</span>
                </h1>

                <p class="mt-6 max-w-2xl text-sm leading-8 text-body sm:text-base">
                    Jelajahi berbagai hewan yang sedang menunggu keluarga baru.
                    Temukan teman terbaik yang siap mengisi hari-harimu dengan kebahagiaan.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#catalog-content"
                        class="inline-flex items-center gap-3 rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/15 transition hover:-translate-y-1 hover:bg-primary-hover">
                        Jelajahi Hewan
                        <span>↓</span>
                    </a>

                    <span class="text-sm text-muted">
                        Teman baru menantimu di sini ❤️
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section id="catalog-content" class="mx-auto max-w-7xl px-6 py-16 lg:px-8">

        <div class="mb-10">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary">
                Temukan sahabatmu
            </span>

            <div class="mt-3 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="font-heading text-3xl font-extrabold text-dark md:text-4xl">
                        Katalog Hewan
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-body">
                        Pilih hewan yang sesuai dengan keinginanmu dan mulai perjalanan adopsi.
                    </p>
                </div>

                <span id="result-info" class="text-sm font-semibold text-muted">
                    Menyiapkan data...
                </span>
            </div>
        </div>

        <div class="rounded-[2rem] border border-border bg-white p-5 shadow-sm sm:p-7">

            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-xl font-extrabold text-dark">
                        Temukan Hewan Favoritmu
                    </h3>
                    <p class="mt-1 text-sm text-muted">
                        Gunakan pencarian dan filter untuk menemukan hewan yang tepat.
                    </p>
                </div>

                <button id="reset-filter" type="button"
                    class="inline-flex items-center justify-center rounded-full border border-border px-5 py-2.5 text-sm font-semibold text-primary transition hover:bg-soft">
                    Reset Filter
                </button>
            </div>

            <form id="filter-form" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="sm:col-span-2">
                    <label for="search" class="mb-2 block text-sm font-bold text-dark">
                        Cari Hewan
                    </label>
                    <input
                        id="search"
                        type="search"
                        placeholder="Nama, spesies, atau ras hewan..."
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    >
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-sm font-bold text-dark">
                        Kategori
                    </label>
                    <select id="category_id"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                        <option value="">Semua kategori</option>
                    </select>
                </div>

                <div>
                    <label for="gender" class="mb-2 block text-sm font-bold text-dark">
                        Jenis Kelamin
                    </label>
                    <select id="gender"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                        <option value="">Semua</option>
                        <option value="male">Jantan</option>
                        <option value="female">Betina</option>
                    </select>
                </div>

                <div>
                    <label for="min_age" class="mb-2 block text-sm font-bold text-dark">
                        Usia Minimum
                    </label>
                    <input id="min_age" type="number" min="0" placeholder="Contoh: 3 bulan"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                </div>

                <div>
                    <label for="max_age" class="mb-2 block text-sm font-bold text-dark">
                        Usia Maksimum
                    </label>
                    <input id="max_age" type="number" min="0" placeholder="Contoh: 24 bulan"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-bold text-dark">
                        Status Adopsi
                    </label>
                    <select id="status"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                        <option value="available">Tersedia</option>
                        <option value="adopted">Sudah Diadopsi</option>
                        <option value="">Semua Status</option>
                    </select>
                </div>

                <div>
                    <label for="sort" class="mb-2 block text-sm font-bold text-dark">
                        Urutkan
                    </label>
                    <select id="sort"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
                        <option value="created_at:desc">Terbaru</option>
                        <option value="name:asc">Nama A - Z</option>
                        <option value="name:desc">Nama Z - A</option>
                        <option value="age:asc">Usia Termuda</option>
                        <option value="age:desc">Usia Tertua</option>
                    </select>
                </div>

                <div class="flex items-end sm:col-span-2 lg:col-span-4">
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3.5 text-sm font-bold text-white transition hover:bg-primary-hover">
                        <span>Temukan Hewan</span>
                        <span>→</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-12 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-primary">
                    Sahabat baru menantimu
                </span>
                <h2 class="mt-2 font-heading text-2xl font-extrabold text-dark md:text-3xl">
                    Hewan Siap Diadopsi
                </h2>
            </div>
        </div>

        <div id="pets-loading" class="hidden py-24 text-center">
            <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
            <p class="mt-5 text-sm font-medium text-muted">
                Sedang mencari sahabat terbaikmu...
            </p>
        </div>

        <div id="pets-error" class="hidden mt-8 rounded-3xl border border-red-100 bg-red-50 p-8 text-center">
            <div class="text-4xl">⚠️</div>
            <h3 class="mt-4 text-lg font-bold text-red-700">
                Data Hewan Tidak Dapat Dimuat
            </h3>
            <p id="pets-error-message" class="mt-2 text-sm text-red-600"></p>
            <button id="retry-button" type="button"
                class="mt-5 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Coba Lagi
            </button>
        </div>

        <div id="pets-empty" class="hidden mt-8 rounded-[2rem] border border-border bg-white px-6 py-20 text-center shadow-sm">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-soft text-4xl">
                🐾
            </div>
            <h3 class="mt-6 text-xl font-extrabold text-dark">
                Hewan Tidak Ditemukan
            </h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-muted">
                Belum ada hewan yang sesuai dengan pencarianmu. Coba ubah kata pencarian atau filter.
            </p>
            <button id="empty-reset" type="button"
                class="mt-6 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                Reset Pencarian
            </button>
        </div>

        <div id="pets-list" class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3"></div>

        <div id="pagination" class="mt-14 flex flex-wrap items-center justify-center gap-2"></div>

    </section>

</main>

@include('components.footer')

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const API_URL = '/api';
        const PETS_PER_PAGE = 9;

        const elements = {
            form: document.getElementById('filter-form'),
            search: document.getElementById('search'),
            category: document.getElementById('category_id'),
            gender: document.getElementById('gender'),
            minAge: document.getElementById('min_age'),
            maxAge: document.getElementById('max_age'),
            status: document.getElementById('status'),
            sort: document.getElementById('sort'),
            list: document.getElementById('pets-list'),
            loading: document.getElementById('pets-loading'),
            error: document.getElementById('pets-error'),
            errorMessage: document.getElementById('pets-error-message'),
            empty: document.getElementById('pets-empty'),
            pagination: document.getElementById('pagination'),
            resultInfo: document.getElementById('result-info')
        };

        let allPets = [];
        let currentPage = 1;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        async function fetchJSON(url) {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            return result;
        }

        function extractArray(response, possibleKeys = []) {
            if (Array.isArray(response)) return response;

            if (Array.isArray(response?.data)) {
                return response.data;
            }

            if (Array.isArray(response?.data?.data)) {
                return response.data.data;
            }

            if (Array.isArray(response?.pets)) {
                return response.pets;
            }

            if (Array.isArray(response?.data?.pets)) {
                return response.data.pets;
            }

            for (const key of possibleKeys) {
                if (Array.isArray(response?.[key])) {
                    return response[key];
                }

                if (Array.isArray(response?.data?.[key])) {
                    return response.data[key];
                }
            }

            return [];
        }

        async function loadCategories() {
            const response = await fetchJSON(`${API_URL}/categories`);
            const categories = extractArray(response, ['categories']);

            elements.category.innerHTML =
                '<option value="">Semua kategori</option>' +
                categories.map(category => `
                    <option value="${escapeHTML(category.id)}">
                        ${escapeHTML(category.name)}
                    </option>
                `).join('');
        }

        function showLoading() {
            elements.loading.classList.remove('hidden');
            elements.error.classList.add('hidden');
            elements.empty.classList.add('hidden');
            elements.list.innerHTML = '';
            elements.pagination.innerHTML = '';
        }

        function renderPets() {
            const total = allPets.length;
            const totalPages = Math.ceil(total / PETS_PER_PAGE);

            if (total === 0) {
                elements.list.innerHTML = '';
                elements.pagination.innerHTML = '';
                elements.empty.classList.remove('hidden');
                elements.resultInfo.textContent = 'Tidak ada hewan ditemukan.';
                return;
            }

            elements.empty.classList.add('hidden');

            const start = (currentPage - 1) * PETS_PER_PAGE;
            const pets = allPets.slice(start, start + PETS_PER_PAGE);

            elements.resultInfo.textContent =
                `Menampilkan ${start + 1}–${start + pets.length} dari ${total} hewan`;

            elements.list.innerHTML = pets.map(pet => {
                const image = pet.image_url ||
                    'https://placehold.co/700x500?text=PetCare';

                const gender = pet.gender === 'male'
                    ? 'Jantan'
                    : pet.gender === 'female'
                        ? 'Betina'
                        : 'Tidak diketahui';

                const genderIcon = pet.gender === 'male'
                    ? '♂'
                    : pet.gender === 'female'
                        ? '♀'
                        : '•';

                const available = pet.status === 'available';
                const status = available ? 'Tersedia' : 'Sudah Diadopsi';

                const statusClass = available
                    ? 'bg-white text-green-700'
                    : 'bg-gray-100 text-gray-600';

                const age = pet.age !== null && pet.age !== undefined
                    ? `${escapeHTML(pet.age)} bulan`
                    : 'Tidak diketahui';

                const breed = pet.breed || pet.species || 'Hewan peliharaan';

                return `
                    <article class="group overflow-hidden rounded-[1.8rem] border border-border bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <div class="relative h-64 overflow-hidden bg-soft sm:h-72">
                            <img
                                src="${escapeHTML(image)}"
                                alt="${escapeHTML(pet.name)}"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                                onerror="this.onerror=null;this.src='https://placehold.co/700x500?text=Foto+Tidak+Tersedia'"
                            >

                            <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full border border-white/70 px-4 py-2 text-xs font-bold shadow-sm ${statusClass}">
                                <span class="h-2 w-2 rounded-full ${available ? 'bg-green-500' : 'bg-gray-400'}"></span>
                                ${status}
                            </span>

                            <span class="absolute bottom-4 left-4 max-w-[85%] truncate rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-dark shadow-sm">
                                ${escapeHTML(pet.species || 'Hewan peliharaan')}
                            </span>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-xl font-extrabold text-dark">
                                        ${escapeHTML(pet.name)}
                                    </h3>
                                    <p class="mt-1 truncate text-sm text-muted">
                                        ${escapeHTML(breed)}
                                    </p>
                                </div>

                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-soft text-2xl text-primary">
                                    ${genderIcon}
                                </span>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-cream p-3">
                                    <p class="text-xs text-muted">Usia</p>
                                    <p class="mt-1 text-sm font-bold text-dark">${age}</p>
                                </div>

                                <div class="rounded-xl bg-cream p-3">
                                    <p class="text-xs text-muted">Jenis Kelamin</p>
                                    <p class="mt-1 text-sm font-bold text-dark">${gender}</p>
                                </div>
                            </div>

                            <a href="/pets/${encodeURIComponent(pet.id)}"
                                class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-primary px-5 py-3.5 text-sm font-bold text-white transition hover:bg-primary-hover">
                                Lihat Detail Hewan
                                <span>→</span>
                            </a>
                        </div>
                    </article>
                `;
            }).join('');

            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            if (totalPages <= 1) {
                elements.pagination.innerHTML = '';
                return;
            }

            let html = `
                <button
                    type="button"
                    data-page="${currentPage - 1}"
                    ${currentPage === 1 ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                    ←
                </button>
            `;

            for (let page = 1; page <= totalPages; page++) {
                html += `
                    <button
                        type="button"
                        data-page="${page}"
                        aria-current="${page === currentPage ? 'page' : 'false'}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border text-xs font-bold transition ${
                            page === currentPage
                                ? 'border-primary bg-primary text-white shadow-md'
                                : 'border-border bg-white text-dark hover:border-primary hover:bg-secondary'
                        }">
                        ${page}
                    </button>
                `;
            }

            html += `
                <button
                    type="button"
                    data-page="${currentPage + 1}"
                    ${currentPage === totalPages ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                    →
                </button>
            `;

            elements.pagination.innerHTML = html;
        }

        async function loadPets() {
            showLoading();

            const params = new URLSearchParams();

            params.set('per_page', '100');

            if (elements.search.value.trim()) {
                params.set('search', elements.search.value.trim());
            }

            if (elements.category.value) {
                params.set('category_id', elements.category.value);
            }

            if (elements.gender.value) {
                params.set('gender', elements.gender.value);
            }

            if (elements.minAge.value !== '') {
                params.set('min_age', elements.minAge.value);
            }

            if (elements.maxAge.value !== '') {
                params.set('max_age', elements.maxAge.value);
            }

            if (elements.status.value) {
                params.set('status', elements.status.value);
            }

            const [sortBy, sortOrder] = elements.sort.value.split(':');

            params.set('sort_by', sortBy);
            params.set('sort_order', sortOrder);

            try {
                const response = await fetchJSON(
                    `${API_URL}/pets?${params.toString()}`
                );

                allPets = extractArray(response, ['pets']);

                currentPage = 1;
                elements.loading.classList.add('hidden');

                renderPets();

            } catch (error) {
                elements.loading.classList.add('hidden');
                elements.error.classList.remove('hidden');
                elements.errorMessage.textContent =
                    'Gagal mengambil data hewan: ' + error.message;
                elements.resultInfo.textContent = 'Gagal memuat data.';
            }
        }

        elements.form.addEventListener('submit', event => {
            event.preventDefault();
            loadPets();
        });

        document.getElementById('reset-filter').addEventListener('click', () => {
            elements.form.reset();
            loadPets();
        });

        document.getElementById('empty-reset').addEventListener('click', () => {
            elements.form.reset();
            loadPets();
        });

        document.getElementById('retry-button').addEventListener('click', () => {
            loadPets();
        });

        elements.pagination.addEventListener('click', event => {
            const button = event.target.closest('button[data-page]');

            if (!button || button.disabled) return;

            const nextPage = Number(button.dataset.page);
            const totalPages = Math.ceil(allPets.length / PETS_PER_PAGE);

            if (nextPage < 1 || nextPage > totalPages) return;

            currentPage = nextPage;
            renderPets();

            document.getElementById('catalog-content').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

        async function initialize() {
            try {
                await loadCategories();
            } catch (error) {
                console.error('Gagal mengambil kategori:', error);
            }

            loadPets();
        }

        initialize();
    });
</script>
@endpush
