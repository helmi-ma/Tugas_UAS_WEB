
@extends('layouts.app')

@section('title', 'Ajukan Adopsi - PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xl text-white">🐾</span>
                <span class="text-xl font-extrabold text-dark">
                    Pet<span class="text-primary">Care.</span>
                </span>
            </a>

            <div class="flex items-center gap-5">
                <a href="/adopter/dashboard"
                    class="text-sm font-semibold text-muted transition hover:text-primary">
                    Dashboard →
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">

        <!-- BREADCRUMB -->
        <a id="back-link" href="/pets"
            class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
            <span>←</span> Kembali ke Detail Hewan
        </a>

        <!-- PAGE HEADER -->
        <div class="mb-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-secondary px-4 py-2 text-xs font-bold uppercase tracking-widest text-primary">
                🐾 Formulir Adopsi
            </span>

            <h1 class="mt-5 text-3xl font-extrabold leading-tight text-dark md:text-5xl">
                Berikan Rumah,
                <span class="text-primary">Penuh Kasih.</span>
            </h1>

            <p class="mt-4 max-w-xl text-sm leading-7 text-body md:text-base">
                Setiap hewan berhak mendapatkan keluarga yang menyayanginya.
                Ceritakan alasanmu dan mulailah perjalanan adopsi bersama PetCare.
            </p>
        </div>

        <!-- PAGE ERROR -->
        <div id="page-error"
            class="mb-6 hidden rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
        </div>

        <div class="grid items-start gap-8 lg:grid-cols-5">

            <!-- LEFT: PET INFORMATION -->
            <section class="lg:col-span-2">

                <div class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

                    <!-- PET IMAGE -->
                    <div class="relative">
                        <div id="pet-loading"
                            class="flex h-72 items-center justify-center bg-secondary text-sm text-muted">
                            Memuat informasi hewan...
                        </div>

                        <div id="pet-information" class="hidden">
                            <img
                                id="pet-image"
                                src=""
                                alt="Foto hewan"
                                class="h-72 w-full object-cover"
                            >

                            <div class="absolute left-5 top-5">
                                <span id="pet-status"
                                    class="inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold text-primary shadow-sm">
                                    Tersedia
                                </span>
                            </div>

                            <div class="absolute bottom-5 left-5">
                                <span class="rounded-full bg-white/95 px-3 py-2 text-xs font-bold text-dark shadow-sm">
                                    ❤️ Sahabat terbaik menantimu
                                </span>
                            </div>

                            <div class="p-6 md:p-7">

                                <div class="mb-5">
                                    <p class="text-xs font-bold uppercase tracking-widest text-primary">
                                        Hewan Pilihanmu
                                    </p>

                                    <h2 id="pet-name"
                                        class="mt-2 text-3xl font-extrabold text-dark">
                                        -
                                    </h2>

                                    <p id="pet-breed" class="mt-2 text-sm text-muted">
                                        -
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3 border-t border-border pt-5">
                                    <div class="rounded-2xl bg-cream p-4">
                                        <p class="text-xs text-muted">Usia</p>
                                        <p id="pet-age" class="mt-2 font-bold text-dark">-</p>
                                    </div>

                                    <div class="rounded-2xl bg-cream p-4">
                                        <p class="text-xs text-muted">Jenis Kelamin</p>
                                        <p id="pet-gender" class="mt-2 font-bold text-dark">-</p>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-muted">
                                        Tentang Hewan Ini
                                    </p>
                                    <p id="pet-description"
                                        class="mt-2 text-sm leading-7 text-body">
                                        -
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LOVE CARD -->
                <div class="mt-5 flex items-center gap-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-secondary text-2xl">
                        ❤️
                    </span>

                    <div>
                        <h3 class="font-bold text-dark">Adopsi dengan cinta</h3>
                        <p class="mt-1 text-xs leading-5 text-muted">
                            Berikan rumah terbaik untuk sahabat barumu.
                        </p>
                    </div>
                </div>

            </section>

            <!-- RIGHT: APPLICATION FORM -->
            <section class="lg:col-span-3">

                <div class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-9">

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-primary">
                                Langkah Terakhir
                            </span>

                            <h2 class="mt-2 text-2xl font-extrabold text-dark md:text-3xl">
                                Informasi Pemohon
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-muted">
                                Pastikan informasi akunmu sudah benar sebelum mengirim pengajuan.
                            </p>
                        </div>

                        <span class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-secondary text-2xl sm:flex">
                            📝
                        </span>
                    </div>

                    <!-- APPLICANT -->
                    <div class="mt-7 grid gap-4 sm:grid-cols-2">

                        <div class="rounded-2xl bg-cream p-5">
                            <div class="flex items-center gap-2 text-xs text-muted">
                                <span>👤</span> Nama Pemohon
                            </div>
                            <p id="applicant-name"
                                class="mt-3 break-words font-bold text-dark">
                                Memuat...
                            </p>
                        </div>

                        <div class="rounded-2xl bg-cream p-5">
                            <div class="flex items-center gap-2 text-xs text-muted">
                                <span>✉️</span> Email Pemohon
                            </div>
                            <p id="applicant-email"
                                class="mt-3 break-all font-bold text-dark">
                                Memuat...
                            </p>
                        </div>

                    </div>

                    <div class="my-8 border-t border-border"></div>

                    <!-- FORM -->
                    <form id="adoption-form" class="space-y-6">

                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <label for="reason"
                                    class="block text-sm font-bold text-dark">
                                    Mengapa Kamu Ingin Mengadopsi?
                                </label>

                                <span class="text-xs text-muted">
                                    Wajib diisi
                                </span>
                            </div>

                            <p class="mt-2 text-xs leading-5 text-muted">
                                Ceritakan alasanmu dan bagaimana kamu akan memberikan
                                perawatan terbaik untuk hewan ini.
                            </p>

                            <textarea
                                id="reason"
                                name="reason"
                                rows="6"
                                required
                                minlength="10"
                                maxlength="2000"
                                placeholder="Contoh: Saya ingin mengadopsi hewan ini karena ingin memiliki teman di rumah. Saya akan memberikan makanan yang cukup, menjaga kesehatannya, dan menyediakan lingkungan yang nyaman..."
                                class="mt-4 w-full resize-y rounded-2xl border border-border bg-cream px-5 py-4 text-sm leading-7 text-dark outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-4 focus:ring-secondary"
                            ></textarea>

                            <div class="mt-2 flex items-center justify-between">
                                <p id="reason-error"
                                    class="hidden text-xs text-red-600"></p>

                                <p class="ml-auto text-xs text-muted">
                                    Minimal 10 karakter
                                </p>
                            </div>
                        </div>

                        <!-- NOTICE -->
                        <div class="flex gap-4 rounded-2xl border border-border bg-secondary/70 p-5">
                            <span class="text-xl">💡</span>
                            <div>
                                <p class="text-sm font-bold text-dark">
                                    Informasi Pengajuan
                                </p>
                                <p class="mt-1 text-xs leading-6 text-body">
                                    Pengajuan akan dikirim kepada admin PetCare untuk ditinjau.
                                    Status awal pengajuan adalah menunggu persetujuan.
                                    Kamu dapat memantau perkembangannya melalui riwayat adopsi.
                                </p>
                            </div>
                        </div>

                        <!-- ERROR -->
                        <div id="submit-error"
                            class="hidden rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                        </div>

                        <!-- SUCCESS -->
                        <div id="submit-success"
                            class="hidden rounded-2xl border border-border bg-secondary p-4 text-sm font-semibold text-primary">
                        </div>

                        <!-- BUTTON -->
                        <div class="space-y-4 pt-2">

                            <button
                                id="submit-button"
                                type="submit"
                                disabled
                                class="flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-4 text-sm font-bold text-white shadow-md transition hover:bg-primary-hover hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <span id="submit-button-text">
                                    Kirim Pengajuan Adopsi →
                                </span>
                            </button>

                            <a href="/pets"
                                class="block text-center text-sm font-semibold text-muted transition hover:text-primary">
                                Batalkan Pengajuan
                            </a>

                        </div>

                    </form>
                </div>

                <p class="mt-5 text-center text-xs leading-6 text-muted">
                    Dengan mengirim pengajuan, kamu menyatakan siap memberikan
                    kasih sayang dan perawatan terbaik bagi hewan pilihanmu. ❤️
                </p>

            </section>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {

    const petId = @json($petId);
    const token = sessionStorage.getItem('petcare_token');

    const pageError = document.getElementById('page-error');
    const petLoading = document.getElementById('pet-loading');
    const petInformation = document.getElementById('pet-information');
    const submitButton = document.getElementById('submit-button');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    let selectedPet = null;

    function showPageError(message) {
        pageError.textContent = message;
        pageError.classList.remove('hidden');
    }

    function unwrapData(result) {
        return result.data?.data ||
            result.data?.pet ||
            result.data ||
            result.pet ||
            result;
    }

    async function loadPet() {
        try {
            const response = await fetch(`/api/pets/${petId}`, {
                headers: { 'Accept': 'application/json' }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal mengambil data hewan.');
            }

            selectedPet = unwrapData(result);

            if (!selectedPet || !selectedPet.id) {
                throw new Error('Data hewan tidak ditemukan.');
            }

            document.getElementById('back-link').href =
                `/pets/${selectedPet.id}`;

            document.getElementById('pet-name').textContent =
                selectedPet.name || '-';

            document.getElementById('pet-breed').textContent =
                `${selectedPet.species || ''} ${
                    selectedPet.breed ? '• ' + selectedPet.breed : ''
                }`;

            document.getElementById('pet-age').textContent =
                `${selectedPet.age ?? '-'} bulan`;

            document.getElementById('pet-gender').textContent =
                selectedPet.gender === 'male' ? 'Jantan' :
                selectedPet.gender === 'female' ? 'Betina' : '-';

            document.getElementById('pet-description').textContent =
                selectedPet.description || 'Belum ada deskripsi.';

            document.getElementById('pet-image').src =
                selectedPet.image_url ||
                'https://placehold.co/800x600?text=PetCare';

            const isAvailable = selectedPet.status === 'available';

            document.getElementById('pet-status').textContent =
                isAvailable ? 'Tersedia untuk diadopsi' : 'Tidak Tersedia';

            if (!isAvailable) {
                showPageError('Hewan ini sudah tidak tersedia untuk diajukan.');
                submitButton.disabled = true;
            } else {
                submitButton.disabled = false;
            }

            petLoading.classList.add('hidden');
            petInformation.classList.remove('hidden');

        } catch (error) {
            petLoading.textContent = 'Gagal memuat informasi hewan.';
            showPageError(error.message);
            submitButton.disabled = true;
        }
    }

    async function loadApplicant() {
        try {
            const response = await fetch('/api/profile', { headers });

            if (response.status === 401) {
                sessionStorage.clear();
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                throw new Error('Gagal mengambil informasi pemohon.');
            }

            const result = await response.json();
            const user = result.user || result.data?.user || result.data || result;

            document.getElementById('applicant-name').textContent =
                user.name || '-';

            document.getElementById('applicant-email').textContent =
                user.email || '-';

        } catch (error) {
            showPageError(error.message);
        }
    }

    await Promise.all([loadPet(), loadApplicant()]);

    // SUBMIT ADOPTION
    const form = document.getElementById('adoption-form');
    const submitError = document.getElementById('submit-error');
    const submitSuccess = document.getElementById('submit-success');
    const submitButtonText = document.getElementById('submit-button-text');
    const reasonInput = document.getElementById('reason');
    const reasonError = document.getElementById('reason-error');

    reasonInput.addEventListener('input', () => {
        reasonError.classList.add('hidden');
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        submitError.classList.add('hidden');
        submitSuccess.classList.add('hidden');
        reasonError.classList.add('hidden');

        if (!selectedPet || selectedPet.status !== 'available') {
            submitError.textContent =
                'Hewan tidak tersedia untuk diajukan.';
            submitError.classList.remove('hidden');
            return;
        }

        const reason = reasonInput.value.trim();

        if (reason.length < 10) {
            reasonError.textContent =
                'Alasan adopsi minimal 10 karakter.';
            reasonError.classList.remove('hidden');
            reasonInput.focus();
            return;
        }

        const confirmed = confirm(
            `Apakah kamu yakin ingin mengajukan adopsi ${selectedPet.name}?`
        );

        if (!confirmed) return;

        submitButton.disabled = true;
        submitButtonText.textContent = 'Mengirim Pengajuan...';

        try {
            const response = await fetch('/api/adoptions', {
                method: 'POST',
                headers: {
                    ...headers,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    pet_id: selectedPet.id,
                    reason: reason
                })
            });

            const result = await response.json();

            if (response.status === 401) {
                sessionStorage.clear();
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                if (response.status === 422 && result.errors?.reason) {
                    reasonError.textContent = result.errors.reason[0];
                    reasonError.classList.remove('hidden');
                }

                throw new Error(
                    result.message || 'Pengajuan adopsi gagal dikirim.'
                );
            }

            submitSuccess.textContent =
                result.message ||
                'Pengajuan berhasil dikirim! Status pengajuan: Menunggu.';

            submitSuccess.classList.remove('hidden');

            form.reset();

            submitButtonText.textContent = 'Pengajuan Terkirim ✓';

            setTimeout(() => {
                window.location.href = '/adopter/dashboard';
            }, 1800);

        } catch (error) {
            submitError.textContent = error.message;
            submitError.classList.remove('hidden');

            submitButton.disabled = false;
            submitButtonText.textContent = 'Kirim Pengajuan Adopsi →';
        }
    });

});
</script>
@endpush
