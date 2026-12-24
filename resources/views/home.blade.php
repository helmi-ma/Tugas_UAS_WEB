
@extends('layouts.app')

@section('title', 'PetCare - Temukan Sahabat Terbaikmu')

@section('content')

@include('components.navbar')

<main>
    <!-- HERO -->
    <section class="relative isolate min-h-[580px] overflow-hidden bg-soft lg:min-h-[650px]">

        <div class="absolute inset-0 -z-20">
            <img
                src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=2000&q=90"
                alt="Anjing yang sedang mencari keluarga"
                class="h-full w-full object-cover object-[center_25%]"
            >
        </div>

        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-cream via-cream/90 via-45% to-cream/5"></div>

        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-cream/30 via-transparent to-transparent"></div>

        <div class="mx-auto flex min-h-[580px] max-w-7xl items-center px-6 py-16 lg:min-h-[650px] lg:px-8">

            <div class="max-w-2xl">

                <div class="inline-flex items-center gap-2 rounded-full border border-primary/10 bg-white/80 px-4 py-2 shadow-sm backdrop-blur">
                    <span class="text-primary">🐾</span>
                    <span class="text-xs font-bold tracking-wide text-primary sm:text-sm">
                        Sahabat terbaik menantimu
                    </span>
                </div>

                <h1 class="mt-7 font-heading text-4xl font-extrabold leading-[1.15] tracking-tight text-dark sm:text-5xl lg:text-6xl">
                    Temukan Sahabat,
                    <span class="text-primary">
                        Berikan Kasih Sayang.
                    </span>
                </h1>

                <p class="mt-6 max-w-xl text-sm leading-7 text-body sm:text-base sm:leading-8">
                    Setiap hewan memiliki cerita dan menantikan rumah yang penuh cinta.
                    Temukan teman baru dan mulai perjalanan adopsimu bersama PetCare.
                </p>

                <div class="mt-8 flex flex-wrap gap-3 sm:gap-4">

                    <a href="#available-pets"
                    class="inline-flex items-center gap-3 rounded-full bg-primary px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/20 transition duration-300 hover:-translate-y-1 hover:bg-primary-hover sm:px-8">
                        Temukan Hewan
                        <span>→</span>
                    </a>

                    <a href="#about"
                    class="inline-flex items-center gap-3 rounded-full border border-primary/50 bg-white/70 px-6 py-3.5 text-sm font-bold text-primary backdrop-blur transition duration-300 hover:-translate-y-1 hover:bg-white sm:px-8">
                        Pelajari Lebih Lanjut
                    </a>

                </div>

                <div class="mt-12 flex items-center gap-4">

                    <div class="flex -space-x-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-secondary">🐶</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-secondary">🐱</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-secondary">🐰</span>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-dark">
                            Mulai perjalanan adopsimu
                        </p>
                        <p class="mt-1 text-xs text-body">
                            Temukan teman baru hari ini.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- CATEGORIES -->
    <section id="categories" class="bg-cream px-6 py-20 lg:px-8 lg:py-24">
        <div class="mx-auto max-w-7xl">

            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-secondary px-4 py-2 text-xs font-bold uppercase tracking-widest text-primary">
                    <span>🐾</span>
                    Temukan temanmu
                </span>

                <h2 class="mt-5 font-heading text-3xl font-extrabold leading-tight text-dark sm:text-4xl">
                    Jelajahi Kategori Hewan
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-muted sm:text-base">
                    Kenali berbagai jenis hewan yang sedang mencari keluarga baru dan siap memberikan kebahagiaan di rumahmu.
                </p>
            </div>

            <div id="category-loading" class="mt-12 rounded-3xl border border-border bg-white p-10 text-center text-sm text-muted">
                Memuat kategori dari server...
            </div>

            <div id="category-error" class="mt-12 hidden rounded-2xl border border-red-200 bg-red-50 p-5 text-center text-sm text-red-600"></div>

            <div id="category-empty" class="mt-12 hidden rounded-3xl border border-border bg-white p-10 text-center text-muted">
                Belum ada kategori hewan.
            </div>

            <div id="category-list" class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"></div>

            <div class="mt-12 text-center">
                <a href="/pets"
                class="inline-flex items-center gap-3 rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/15 transition duration-300 hover:-translate-y-1 hover:bg-primary-hover">
                    Jelajahi Semua Hewan
                    <span>→</span>
                </a>
            </div>

        </div>
    </section>


    <!-- ABOUT -->
    <section id="about" class="relative overflow-hidden bg-soft px-6 py-24 lg:px-8 lg:py-32">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-secondary/70 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-96 w-96 rounded-full bg-white/70 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-16 lg:grid-cols-2 lg:gap-20">

            <div class="relative mx-auto w-full max-w-[560px]">

                <div
                    id="about-gallery"
                    class="relative h-[340px] w-full sm:h-[430px]"
                    aria-label="Galeri foto hewan PetCare"
                >
                    <button
                        type="button"
                        class="gallery-card absolute overflow-hidden rounded-[2rem] bg-secondary shadow-xl"
                        data-index="0"
                        aria-label="Tampilkan foto anjing golden retriever"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1000&q=85"
                            alt="Anjing golden retriever"
                            class="pointer-events-none h-full w-full object-cover"
                            loading="lazy"
                        >
                    </button>

                    <button
                        type="button"
                        class="gallery-card absolute overflow-hidden rounded-[2rem] bg-secondary shadow-xl"
                        data-index="1"
                        aria-label="Tampilkan foto anjing"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=1000&q=85"
                            alt="Anjing peliharaan"
                            class="pointer-events-none h-full w-full object-cover"
                            loading="lazy"
                        >
                    </button>

                    <button
                        type="button"
                        class="gallery-card absolute overflow-hidden rounded-[2rem] bg-secondary shadow-xl"
                        data-index="2"
                        aria-label="Tampilkan foto kucing"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=1000&q=85"
                            alt="Kucing peliharaan"
                            class="pointer-events-none h-full w-full object-cover"
                            loading="lazy"
                        >
                    </button>

                    <button
                        type="button"
                        class="gallery-card absolute overflow-hidden rounded-[2rem] bg-secondary shadow-xl"
                        data-index="3"
                        aria-label="Tampilkan foto kelinci"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?auto=format&fit=crop&w=1000&q=85"
                            alt="Kelinci peliharaan"
                            class="pointer-events-none h-full w-full object-cover"
                            loading="lazy"
                        >
                    </button>
                </div>

                <div class="absolute -bottom-5 left-3 z-[110] rounded-2xl border border-border/70 bg-white p-4 shadow-xl sm:-left-5 sm:p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary text-2xl">
                            ❤️
                        </span>

                        <div>
                            <p class="font-heading font-extrabold text-dark">
                                Adopsi dengan cinta
                            </p>
                            <p class="mt-1 text-xs text-muted">
                                Berikan rumah terbaik
                            </p>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-3 -top-5 z-[110] hidden rounded-2xl border border-border/70 bg-white px-5 py-3 shadow-lg sm:block">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🐾</span>
                        <span class="text-xs font-bold text-primary">
                            Sahabat selamanya
                        </span>
                    </div>
                </div>

            </div>

            <div class="max-w-xl lg:pl-2">

                <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-primary shadow-sm">
                    <span>🐾</span>
                    Tentang PetCare
                </span>

                <h2 class="mt-6 font-heading text-3xl font-extrabold leading-tight tracking-tight text-dark sm:text-4xl lg:text-5xl">
                    Setiap Hewan Layak Mendapatkan
                    <span class="text-primary">Rumah Penuh Kasih.</span>
                </h2>

                <p class="mt-6 text-sm leading-8 text-body sm:text-base">
                    PetCare hadir untuk membantu mempertemukan hewan yang membutuhkan rumah dengan orang-orang yang siap memberikan kasih sayang dan kehidupan yang lebih baik.
                </p>

                <p class="mt-4 text-sm leading-8 text-muted sm:text-base">
                    Kami percaya setiap hewan berhak mendapatkan keluarga yang peduli. Melalui PetCare, perjalanan menemukan sahabat baru menjadi lebih mudah dan bermakna.
                </p>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="flex items-start gap-3 rounded-2xl border border-border/70 bg-white/70 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary text-xl">
                            🏡
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-dark">
                                Rumah Penuh Kasih
                            </h3>
                            <p class="mt-1 text-xs leading-5 text-muted">
                                Membantu hewan menemukan keluarga baru.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-2xl border border-border/70 bg-white/70 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary text-xl">
                            ❤️
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-dark">
                                Adopsi Bermakna
                            </h3>
                            <p class="mt-1 text-xs leading-5 text-muted">
                                Memberikan kesempatan hidup yang lebih baik.
                            </p>
                        </div>
                    </div>

                </div>

                <a
                    href="/pets"
                    class="mt-9 inline-flex items-center gap-3 rounded-full bg-primary px-8 py-4 text-sm font-bold text-white shadow-lg shadow-primary/20 transition duration-300 hover:-translate-y-1 hover:bg-primary-hover"
                >
                    Mulai Adopsi
                    <span>→</span>
                </a>

            </div>

        </div>
    </section>


    <!-- AVAILABLE PETS -->
    <section id="available-pets" class="bg-white px-6 py-20 lg:px-8 lg:py-24">
        <div class="mx-auto max-w-7xl">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-secondary px-4 py-2 text-xs font-bold uppercase tracking-widest text-primary">
                        🐾 Sahabat baru
                    </span>

                    <h2 class="mt-5 font-heading text-3xl font-extrabold text-dark sm:text-4xl">
                        Hewan Siap Diadopsi
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-muted sm:text-base">
                        Mereka sedang menunggu keluarga yang menyayangi dan rumah yang penuh kehangatan.
                    </p>
                </div>

                <a href="/pets"
                class="inline-flex w-fit items-center gap-2 rounded-full border border-border px-5 py-3 text-sm font-bold text-primary transition hover:border-primary hover:bg-secondary">
                    Lihat Semua Hewan
                    <span>→</span>
                </a>
            </div>

            <div id="pets-loading" class="mt-12 rounded-3xl border border-border bg-cream p-12 text-center text-sm text-muted">
                Memuat data hewan dari server...
            </div>

            <div id="pets-error" class="mt-12 hidden rounded-2xl border border-red-200 bg-red-50 p-5 text-center text-sm text-red-600"></div>

            <div id="pets-empty" class="mt-12 hidden rounded-3xl border border-border bg-cream p-12 text-center">
                <div class="text-5xl">🐾</div>
                <h3 class="mt-4 font-heading text-lg font-bold text-dark">
                    Belum Ada Hewan Tersedia
                </h3>
                <p class="mt-2 text-sm text-muted">
                    Silakan kunjungi kembali nanti untuk menemukan sahabat baru.
                </p>
            </div>

            <div id="pets-list" class="mt-12 grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3"></div>
            <div id="pets-pagination" class="mt-12 flex flex-wrap items-center justify-center gap-2"></div>

        </div>
    </section>

    <!-- CTA -->
    <section class="bg-cream px-6 pb-24 pt-12 lg:px-8">
        <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-primary px-6 py-16 text-center text-white shadow-xl shadow-primary/15 sm:px-12 lg:py-20">

            <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -left-12 -top-12 h-48 w-48 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -right-20 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-20 -right-8 h-56 w-56 rounded-full border border-white/10"></div>

            <div class="relative z-10 mx-auto max-w-3xl">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-3xl shadow-lg backdrop-blur">
                    🐾
                </div>

                <span class="mt-7 inline-block text-xs font-bold uppercase tracking-[0.25em] text-white/70">
                    Sahabat baru menantimu
                </span>

                <h2 class="mt-4 font-heading text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                    Siap Menemukan
                    <span class="text-[#F2D8C1]">Sahabat Baru?</span>
                </h2>

                <p class="mx-auto mt-5 max-w-2xl text-sm leading-8 text-white/80 sm:text-base">
                    Satu keputusan kecil darimu bisa mengubah kehidupan seekor hewan. Berikan mereka kesempatan untuk menemukan rumah yang penuh cinta dan kebahagiaan.
                </p>

                <div class="mt-9 flex flex-col items-center justify-center gap-4 sm:flex-row">

                    <a
                        href="/pets"
                        class="inline-flex w-full items-center justify-center gap-3 rounded-full bg-white px-8 py-4 text-sm font-extrabold text-primary shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-secondary hover:shadow-xl sm:w-auto"
                    >
                        Lihat Hewan Sekarang
                        <span class="text-lg">→</span>
                    </a>

                    <a
                        href="/pets"
                        class="inline-flex w-full items-center justify-center rounded-full border border-white/30 px-8 py-4 text-sm font-bold text-white transition duration-300 hover:bg-white/10 sm:w-auto"
                    >
                        Mulai Perjalanan Adopsi
                    </a>

                </div>

                <div class="mt-10 flex items-center justify-center gap-3 text-xs text-white/70">
                    <span class="text-base">❤️</span>
                    <span>Setiap hewan berhak mendapatkan rumah penuh kasih.</span>
                </div>

            </div>
        </div>
    </section>

</main>

@include('components.footer')

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const API_URL = '/api';
    const PETS_PER_PAGE = 6;

    let allPets = [];
    let currentPetPage = 1;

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
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `Server memberikan respons ${response.status}`);
        }

        return result;
    }

    function getList(response) {
        if (Array.isArray(response)) return response;
        if (Array.isArray(response.data)) return response.data;
        if (Array.isArray(response.data?.data)) return response.data.data;
        if (Array.isArray(response.pets)) return response.pets;

        return [];
    }


    const gallery = document.getElementById('about-gallery');

    if (gallery) {
        const cards = Array.from(
            gallery.querySelectorAll('.gallery-card')
        );

        let activeIndex = 0;

        function renderGallery() {
            cards.forEach((card, index) => {
                const position =
                    (index - activeIndex + cards.length) % cards.length;

                card.style.width = '82%';
                card.style.height = '86%';
                card.style.transition =
                    'all 600ms cubic-bezier(0.22, 1, 0.36, 1)';
                card.style.boxSizing = 'border-box';
                card.style.pointerEvents = 'auto';

                if (position === 0) {
                    card.style.left = '0';
                    card.style.top = '0';
                    card.style.zIndex = '100';
                    card.style.transform = 'rotate(0deg) scale(1)';
                    card.style.opacity = '1';
                } else {
                    card.style.left = `${position * 5}%`;
                    card.style.top = `${position * 5}%`;
                    card.style.zIndex = `${100 - position}`;
                    card.style.transform =
                        `rotate(${position * 2}deg) scale(${1 - position * 0.025})`;
                    card.style.opacity = '1';
                }

                card.style.cursor = 'pointer';
            });
        }

        // Klik seluruh area foto
        cards.forEach((card, index) => {
            card.addEventListener('click', () => {
                if (index === activeIndex) {
                    // Jika foto depan diklik, tampilkan foto berikutnya
                    activeIndex = (activeIndex + 1) % cards.length;
                } else {
                    // Jika foto belakang diklik, pindahkan ke depan
                    activeIndex = index;
                }

                renderGallery();
            });
        });

        renderGallery();
    }


    async function loadCategories() {
        const loading = document.getElementById('category-loading');
        const error = document.getElementById('category-error');
        const empty = document.getElementById('category-empty');
        const list = document.getElementById('category-list');

        try {
            const response = await fetchJSON(`${API_URL}/categories`);
            const categories = getList(response);

            loading.classList.add('hidden');

            if (!categories.length) {
                empty.classList.remove('hidden');
                return;
            }

            const getCategoryIcon = (name) => {
                const value = String(name || '').toLowerCase();

                if (value.includes('kucing')) return '🐱';
                if (value.includes('anjing')) return '🐶';
                if (value.includes('kelinci')) return '🐰';
                if (value.includes('burung')) return '🐦';
                if (value.includes('hamster')) return '🐹';
                if (value.includes('ikan')) return '🐠';
                if (value.includes('kura')) return '🐢';

                return '🐾';
            };

            const getCategoryColor = (index) => {
                const colors = [
                    'bg-[#F5EDE5]',
                    'bg-[#F3EFE5]',
                    'bg-[#F1EAE7]',
                    'bg-[#F4F0E9]'
                ];

                return colors[index % colors.length];
            };

            list.innerHTML = categories.map((category, index) => `
                <article class="group relative overflow-hidden rounded-[1.75rem] border border-border bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full ${getCategoryColor(index)} opacity-70 transition duration-500 group-hover:scale-150"></div>

                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <div class="flex h-[76px] w-[76px] items-center justify-center rounded-2xl ${getCategoryColor(index)} text-4xl transition duration-300 group-hover:scale-110 group-hover:rotate-3">
                                ${getCategoryIcon(category.name)}
                            </div>

                            <span class="flex h-9 w-9 items-center justify-center rounded-full border border-border text-primary transition duration-300 group-hover:border-primary group-hover:bg-primary group-hover:text-white">
                                →
                            </span>
                        </div>

                        <h3 class="mt-7 font-heading text-xl font-extrabold text-dark">
                            ${escapeHTML(category.name)}
                        </h3>

                        <p class="mt-3 min-h-[48px] text-sm leading-6 text-muted">
                            ${escapeHTML(category.description || 'Temukan sahabat baru dari kategori ini.')}
                        </p>

                        <a href="/pets"
                           class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-primary transition group-hover:gap-3 group-hover:text-primary-hover">
                            Lihat Hewan
                            <span>→</span>
                        </a>
                    </div>
                </article>
            `).join('');

        } catch (err) {
            loading.classList.add('hidden');
            error.textContent = 'Gagal memuat kategori: ' + err.message;
            error.classList.remove('hidden');
        }
    }

    function renderPets() {
        const list = document.getElementById('pets-list');
        const pagination = document.getElementById('pets-pagination');
        const empty = document.getElementById('pets-empty');

        const totalPages = Math.ceil(allPets.length / PETS_PER_PAGE);

        const startIndex = (currentPetPage - 1) * PETS_PER_PAGE;
        const currentPets = allPets.slice(
            startIndex,
            startIndex + PETS_PER_PAGE
        );

        if (!currentPets.length) {
            list.innerHTML = '';
            pagination.innerHTML = '';
            empty.classList.remove('hidden');
            return;
        }

        empty.classList.add('hidden');

        list.innerHTML = currentPets.map(pet => {
            const image = pet.image_url ||
                'https://placehold.co/700x500?text=PetCare';

            const age = pet.age !== null && pet.age !== undefined
                ? `${escapeHTML(pet.age)} bulan`
                : 'Tidak diketahui';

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

            const species = pet.species || 'Hewan peliharaan';
            const breed = pet.breed || species;

            return `
                <article class="group overflow-hidden rounded-[1.75rem] border border-border bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <div class="relative h-64 overflow-hidden bg-soft sm:h-72">
                        <img
                            src="${escapeHTML(image)}"
                            alt="${escapeHTML(pet.name)}"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            onerror="this.onerror=null;this.src='https://placehold.co/700x500?text=Foto+Tidak+Tersedia'"
                        >

                        <div class="absolute left-4 top-4">
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white/95 px-4 py-2 text-xs font-bold text-green-700 shadow-sm backdrop-blur">
                                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                Tersedia
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/35 to-transparent"></div>

                        <div class="absolute bottom-4 left-5">
                            <span class="rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-dark backdrop-blur">
                                ${escapeHTML(species)}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="truncate font-heading text-xl font-extrabold text-dark transition group-hover:text-primary">
                                    ${escapeHTML(pet.name)}
                                </h3>

                                <p class="mt-1 truncate text-sm text-muted">
                                    ${escapeHTML(breed)}
                                </p>
                            </div>

                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary text-xl font-bold text-primary">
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
                           class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-primary px-5 py-3.5 text-sm font-bold text-white transition duration-300 hover:bg-primary-hover">
                            Lihat Detail Hewan
                            <span>→</span>
                        </a>
                    </div>
                </article>
            `;
        }).join('');

        if (totalPages <= 1) {
            pagination.innerHTML = '';
            return;
        }

        let paginationHTML = `
            <button
                type="button"
                data-page="${currentPetPage - 1}"
                ${currentPetPage === 1 ? 'disabled' : ''}
                class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                ←
            </button>
        `;

        for (let page = 1; page <= totalPages; page++) {
            paginationHTML += `
                <button
                    type="button"
                    data-page="${page}"
                    aria-current="${page === currentPetPage ? 'page' : 'false'}"
                    class="flex h-10 min-w-10 items-center justify-center rounded-full px-3 text-sm font-bold transition ${
                        page === currentPetPage
                            ? 'bg-primary text-white shadow-md'
                            : 'border border-border bg-white text-dark hover:border-primary hover:bg-secondary'
                    }">
                    ${page}
                </button>
            `;
        }

        paginationHTML += `
            <button
                type="button"
                data-page="${currentPetPage + 1}"
                ${currentPetPage === totalPages ? 'disabled' : ''}
                class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-white text-dark transition hover:border-primary hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-40">
                →
            </button>
        `;

        pagination.innerHTML = paginationHTML;
    }

    async function loadPets() {
        const loading = document.getElementById('pets-loading');
        const error = document.getElementById('pets-error');
        const empty = document.getElementById('pets-empty');
        const list = document.getElementById('pets-list');
        const pagination = document.getElementById('pets-pagination');

        loading.classList.remove('hidden');
        error.classList.add('hidden');
        empty.classList.add('hidden');
        list.innerHTML = '';
        pagination.innerHTML = '';

        try {
            const response = await fetchJSON(
                `${API_URL}/pets?status=available&per_page=100`
            );

            allPets = getList(response);
            currentPetPage = 1;

            loading.classList.add('hidden');

            if (!allPets.length) {
                empty.classList.remove('hidden');
                return;
            }

            renderPets();

        } catch (err) {
            loading.classList.add('hidden');
            error.textContent = 'Gagal memuat data hewan: ' + err.message;
            error.classList.remove('hidden');
        }
    }

    const pagination = document.getElementById('pets-pagination');

    pagination.addEventListener('click', event => {
        const button = event.target.closest('button[data-page]');

        if (!button || button.disabled) return;

        const nextPage = Number(button.dataset.page);
        const totalPages = Math.ceil(allPets.length / PETS_PER_PAGE);

        if (
            nextPage < 1 ||
            nextPage > totalPages ||
            nextPage === currentPetPage
        ) {
            return;
        }

        currentPetPage = nextPage;
        renderPets();

        document.getElementById('available-pets').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });

    loadCategories();
    loadPets();
});
</script>
@endpush

