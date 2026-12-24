
@extends('layouts.app')

@section('title', 'Detail Hewan - PetCare')

@section('content')
@include('components.navbar')

<main class="min-h-screen bg-cream">

    <section class="border-b border-border bg-white">
        <div class="mx-auto max-w-7xl px-6 py-5 lg:px-8">
            <div class="flex flex-wrap items-center gap-2 text-sm text-muted">
                <a href="/" class="transition hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="/pets" class="transition hover:text-primary">Katalog Hewan</a>
                <span>/</span>
                <span class="font-semibold text-dark">Detail Hewan</span>
            </div>
        </div>
    </section>

    <section id="detail-loading" class="mx-auto max-w-7xl px-6 py-32 text-center lg:px-8">
        <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
        <p class="mt-5 text-sm text-muted">Memuat informasi hewan...</p>
    </section>

    <section id="detail-error" class="mx-auto hidden max-w-7xl px-6 py-24 text-center lg:px-8">
        <div class="rounded-3xl border border-border bg-white px-6 py-16 shadow-sm">
            <div class="text-5xl">🐾</div>
            <h2 class="mt-5 text-2xl font-extrabold text-dark">Hewan Tidak Ditemukan</h2>
            <p id="detail-error-message" class="mt-3 text-sm text-muted">
                Data hewan tidak dapat ditemukan.
            </p>
            <a href="/pets" class="mt-7 inline-flex rounded-full bg-primary px-7 py-3 font-bold text-white transition hover:bg-primary-hover">
                Kembali ke Katalog
            </a>
        </div>
    </section>

    <section id="detail-content" class="mx-auto hidden max-w-7xl px-6 py-12 lg:px-8 lg:py-16">

        <div class="grid items-start gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">

            <div class="lg:sticky lg:top-28">
                <div class="group relative overflow-hidden rounded-[2rem] border border-border bg-secondary shadow-lg">
                    <img
                        id="pet-image"
                        src=""
                        alt="Foto hewan"
                        class="h-[350px] w-full object-cover transition duration-700 group-hover:scale-[1.03] sm:h-[480px] lg:h-[540px]"
                    >
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/40 to-transparent p-6">
                        <span class="inline-flex rounded-full bg-white/95 px-4 py-2 text-xs font-bold text-dark shadow-sm">
                            ❤️ Sahabat terbaik menantimu
                        </span>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-secondary text-2xl">
                        ❤️
                    </span>
                    <div>
                        <h3 class="font-extrabold text-dark">Adopsi dengan cinta</h3>
                        <p class="mt-1 text-sm leading-6 text-muted">
                            Berikan rumah terbaik untuk sahabat barumu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="py-1">

                <div class="flex flex-wrap items-center gap-3">
                    <span id="pet-status" class="rounded-full bg-secondary px-4 py-2 text-xs font-bold text-primary">
                        Tersedia
                    </span>
                    <span id="pet-gender" class="rounded-full bg-soft px-4 py-2 text-xs font-semibold text-dark">
                        Jantan
                    </span>
                </div>

                <div class="mt-8">
                    <p id="pet-category" class="text-sm font-bold uppercase tracking-[0.2em] text-primary">
                        Kategori Hewan
                    </p>

                    <h1 id="pet-name" class="mt-3 text-4xl font-extrabold leading-tight text-dark sm:text-5xl lg:text-6xl">
                        Nama Hewan
                    </h1>

                    <p id="pet-breed" class="mt-3 text-lg text-muted">
                        Ras hewan
                    </p>
                </div>

                <div class="mt-9">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-extrabold text-dark">Informasi Hewan</h2>
                        <span class="text-xs font-medium text-muted">Tentang sahabatmu</span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-border bg-white p-5 transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft text-lg">🐾</span>
                                <div>
                                    <p class="text-xs text-muted">Spesies</p>
                                    <p id="pet-species" class="mt-1 font-bold text-dark">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-border bg-white p-5 transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft text-lg">🎂</span>
                                <div>
                                    <p class="text-xs text-muted">Usia</p>
                                    <p id="pet-age" class="mt-1 font-bold text-dark">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-border bg-white p-5 transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft text-lg">⚥</span>
                                <div>
                                    <p class="text-xs text-muted">Jenis Kelamin</p>
                                    <p id="pet-gender-info" class="mt-1 font-bold text-dark">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-border bg-white p-5 transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft text-lg">♡</span>
                                <div>
                                    <p class="text-xs text-muted">Status</p>
                                    <p id="pet-status-info" class="mt-1 font-bold text-primary">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-t border-border pt-8">
                    <h2 class="text-xl font-extrabold text-dark">Tentang Hewan Ini</h2>
                    <p id="pet-description" class="mt-4 whitespace-pre-line text-sm leading-8 text-body">
                        Informasi hewan akan ditampilkan di sini.
                    </p>
                </div>

                <div class="mt-9 rounded-3xl border border-border bg-white p-5 shadow-sm sm:p-7">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl">🏡</span>
                        <div>
                            <h3 class="font-extrabold text-dark">Siap memberikan rumah baru?</h3>
                            <p class="mt-1 text-sm leading-6 text-muted">
                                Jadikan sahabat ini bagian dari keluarga dan berikan kehidupan yang penuh kasih.
                            </p>
                        </div>
                    </div>

                    <button
                        id="adoption-button"
                        type="button"
                        class="mt-6 w-full rounded-full bg-primary px-8 py-4 font-bold text-white shadow-lg transition hover:-translate-y-1 hover:bg-primary-hover hover:shadow-xl disabled:cursor-not-allowed disabled:bg-gray-300 disabled:shadow-none">
                        Ajukan Adopsi →
                    </button>

                    <p id="adoption-note" class="mt-4 text-center text-xs leading-6 text-muted">
                        Mulai perjalanan adopsimu bersama PetCare.
                    </p>
                </div>

                <a href="/pets" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
                    ← Kembali ke katalog
                </a>

            </div>
        </div>
    </section>

</main>

@include('components.footer')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const petId = @json($petId);
    const API_URL = '/api';

    const loading = document.getElementById('detail-loading');
    const errorSection = document.getElementById('detail-error');
    const errorMessage = document.getElementById('detail-error-message');
    const content = document.getElementById('detail-content');
    const adoptionButton = document.getElementById('adoption-button');
    const adoptionNote = document.getElementById('adoption-note');
    const petImage = document.getElementById('pet-image');

    function showError(message) {
        loading.classList.add('hidden');
        content.classList.add('hidden');
        errorSection.classList.remove('hidden');
        errorMessage.textContent = message;
    }

    async function loadPet() {
        try {
            const response = await fetch(
                `${API_URL}/pets/${encodeURIComponent(petId)}`,
                {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || `Data tidak ditemukan (HTTP ${response.status})`
                );
            }

            const pet = result.data?.pet || result.data || result.pet || result;

            if (!pet || !pet.id) {
                throw new Error('Format data hewan tidak sesuai.');
            }

            renderPet(pet);

        } catch (error) {
            showError(error.message || 'Gagal mengambil informasi hewan.');
        }
    }

    function renderPet(pet) {
        const image = pet.image_url || 'https://placehold.co/900x900?text=PetCare';

        const gender = pet.gender === 'male'
            ? 'Jantan'
            : pet.gender === 'female'
                ? 'Betina'
                : 'Tidak diketahui';

        const available = pet.status === 'available';

        const categoryName = pet.category?.name ||
            pet.category_name ||
            'Kategori tidak diketahui';

        petImage.src = image;
        petImage.alt = pet.name || 'Foto hewan';

        petImage.onerror = function () {
            this.onerror = null;
            this.src = 'https://placehold.co/900x900?text=Foto+Tidak+Tersedia';
        };

        document.getElementById('pet-name').textContent = pet.name || '-';
        document.getElementById('pet-category').textContent = categoryName;
        document.getElementById('pet-breed').textContent = pet.breed || 'Ras tidak diketahui';
        document.getElementById('pet-species').textContent = pet.species || '-';

        document.getElementById('pet-age').textContent =
            pet.age !== null && pet.age !== undefined
                ? `${pet.age} bulan`
                : 'Tidak diketahui';

        document.getElementById('pet-gender').textContent = gender;
        document.getElementById('pet-gender-info').textContent = gender;

        const statusBadge = document.getElementById('pet-status');
        const statusInfo = document.getElementById('pet-status-info');

        statusBadge.textContent = available
            ? 'Tersedia untuk diadopsi'
            : 'Sudah diadopsi';

        statusBadge.className = available
            ? 'rounded-full bg-green-50 px-4 py-2 text-xs font-bold text-green-700'
            : 'rounded-full bg-gray-100 px-4 py-2 text-xs font-bold text-gray-600';

        statusInfo.textContent = available ? 'Tersedia' : 'Sudah diadopsi';
        statusInfo.className = available
            ? 'mt-1 font-bold text-green-700'
            : 'mt-1 font-bold text-gray-500';

        document.getElementById('pet-description').textContent =
            pet.description || 'Belum ada deskripsi untuk hewan ini.';

        if (!available) {
            adoptionButton.disabled = true;
            adoptionButton.textContent = 'Sudah Diadopsi';
            adoptionNote.textContent =
                'Maaf, hewan ini sudah tidak tersedia untuk pengajuan adopsi.';
        } else {
            adoptionButton.disabled = false;
            adoptionButton.textContent = 'Ajukan Adopsi →';

            adoptionButton.addEventListener('click', () => {
                const token = sessionStorage.getItem('petcare_token');

                if (!token) {
                    window.location.href = '/login';
                    return;
                }

                let user = null;

                try {
                    user = JSON.parse(sessionStorage.getItem('petcare_user') || 'null');
                } catch (error) {
                    user = null;
                }

                if (user?.role === 'admin') {
                    adoptionNote.textContent =
                        'Akun admin tidak dapat mengajukan adopsi.';
                    return;
                }

                window.location.href = `/adopter/apply/${pet.id}`;
            });
        }

        loading.classList.add('hidden');
        errorSection.classList.add('hidden');
        content.classList.remove('hidden');
    }

    await loadPet();
});
</script>
@endpush

@endsection
