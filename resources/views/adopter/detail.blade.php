@extends('layouts.app')

@section('title', 'Detail Pengajuan - PetCare')

@section('content')
<div class="min-h-screen bg-cream">

    <nav class="border-b border-border bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xl text-white">🐾</span>
                <span class="text-xl font-extrabold text-dark">Pet<span class="text-primary">Care.</span></span>
            </a>

            <div class="flex items-center gap-3">
                <a href="/adopter/dashboard" class="text-sm font-semibold text-body transition hover:text-primary">Dashboard</a>
                <button id="logout-button" class="rounded-full border border-border px-5 py-2.5 text-sm font-bold text-dark transition hover:bg-red-50 hover:text-red-600">Keluar</button>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-5 py-8 lg:px-8 lg:py-12">

        <a href="/adopter/history" class="inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-primary">
            ← Kembali ke Riwayat Adopsi
        </a>

        <div class="mb-8 mt-7">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Informasi Pengajuan</p>
            <h1 class="mt-3 text-3xl font-extrabold text-dark md:text-4xl">Detail Pengajuan Adopsi</h1>
            <p class="mt-3 text-sm leading-7 text-muted">Lihat informasi hewan dan perkembangan status pengajuan adopsimu.</p>
        </div>

        <div id="detail-loading" class="rounded-3xl border border-border bg-white p-16 text-center shadow-sm">
            <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
            <p class="mt-5 text-sm text-muted">Memuat detail pengajuan...</p>
        </div>

        <div id="detail-error" class="hidden rounded-3xl border border-red-100 bg-white p-10 text-center shadow-sm">
            <div class="text-5xl">⚠️</div>
            <h2 class="mt-4 text-xl font-extrabold text-dark">Detail Tidak Dapat Dimuat</h2>
            <p id="detail-error-message" class="mt-2 text-sm text-red-600"></p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <button id="retry-button" class="rounded-full bg-primary px-6 py-3 text-sm font-bold text-white hover:bg-primary-hover">Coba Lagi</button>
                <a href="/adopter/history" class="rounded-full border border-border px-6 py-3 text-sm font-bold text-dark hover:bg-soft">Kembali</a>
            </div>
        </div>

        <div id="detail-content" class="hidden space-y-6">

            <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border px-6 py-5 md:px-8">
                    <div>
                        <p class="text-xs font-semibold text-muted">Nomor Pengajuan</p>
                        <h2 id="application-number" class="mt-1 text-3xl font-extrabold text-dark">#-</h2>
                    </div>
                    <span id="application-status" class="rounded-full px-5 py-2.5 text-xs font-extrabold"></span>
                </div>

                <div class="grid gap-5 px-6 py-5 sm:grid-cols-2 md:px-8">
                    <div>
                        <p class="text-xs font-medium text-muted">Tanggal Pengajuan</p>
                        <p id="application-date" class="mt-2 font-bold text-dark">-</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-muted">Terakhir Diperbarui</p>
                        <p id="application-updated" class="mt-2 font-bold text-dark">-</p>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Calon Sahabatmu</p>
                        <h2 class="mt-2 text-xl font-extrabold text-dark">Informasi Hewan</h2>
                    </div>
                    <span class="text-3xl">🐾</span>
                </div>

                <div class="grid gap-6 md:grid-cols-[minmax(0,1fr)_1.1fr]">
                    <div class="relative overflow-hidden rounded-2xl bg-secondary">
                        <img id="pet-image" src="" alt="Foto hewan" class="h-64 w-full object-cover md:h-full md:min-h-64">
                        <span id="pet-category" class="absolute bottom-4 left-4 rounded-full bg-white/95 px-4 py-2 text-xs font-bold text-primary shadow-sm">Hewan</span>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-muted">Nama Hewan</p>
                        <h3 id="pet-name" class="mt-1 text-3xl font-extrabold text-dark">-</h3>
                        <p id="pet-breed" class="mt-1 text-sm text-muted">-</p>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-cream p-4">
                                <p class="text-xs text-muted">Spesies</p>
                                <p id="pet-species" class="mt-2 break-words text-sm font-bold text-dark">-</p>
                            </div>
                            <div class="rounded-2xl bg-cream p-4">
                                <p class="text-xs text-muted">Ras</p>
                                <p id="pet-breed-info" class="mt-2 break-words text-sm font-bold text-dark">-</p>
                            </div>
                            <div class="rounded-2xl bg-cream p-4">
                                <p class="text-xs text-muted">Usia</p>
                                <p id="pet-age" class="mt-2 text-sm font-bold text-dark">-</p>
                            </div>
                            <div class="rounded-2xl bg-cream p-4">
                                <p class="text-xs text-muted">Jenis Kelamin</p>
                                <p id="pet-gender" class="mt-2 text-sm font-bold text-dark">-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">📝</span>
                    <div>
                        <h2 class="text-lg font-extrabold text-dark">Alasan Pengajuan</h2>
                        <p class="text-xs text-muted">Alasan yang kamu sampaikan ketika mengajukan adopsi.</p>
                    </div>
                </div>

                <div class="mt-5 rounded-2xl bg-cream p-5">
                    <p id="application-reason" class="whitespace-pre-line text-sm leading-7 text-body">-</p>
                </div>
            </section>

            <section id="status-panel" class="rounded-3xl border p-6 shadow-sm md:p-8">
                <div class="flex items-start gap-4">
                    <span id="status-icon" class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">⏳</span>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] opacity-70">Perkembangan Pengajuan</p>
                        <h2 id="status-heading" class="mt-2 text-xl font-extrabold">Status Pengajuan</h2>
                        <p id="status-description" class="mt-2 text-sm leading-7"></p>
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap gap-3">
                <a href="/adopter/history" class="rounded-full border border-border bg-white px-6 py-3.5 text-sm font-bold text-dark transition hover:border-primary hover:text-primary">
                    ← Kembali ke Riwayat
                </a>
                <a href="/pets" class="rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-hover">
                    Cari Hewan Lain →
                </a>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = sessionStorage.getItem('petcare_token');
    const adoptionId = @json($adoptionId);

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    const loading = document.getElementById('detail-loading');
    const errorBox = document.getElementById('detail-error');
    const errorMessage = document.getElementById('detail-error-message');
    const content = document.getElementById('detail-content');

    function escapeText(value) {
        return String(value ?? '-');
    }

    function formatDate(value) {
        if (!value) return '-';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '-';

        return date.toLocaleString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function getStatusInfo(status) {
        const statuses = {
            pending: {
                label: 'Menunggu',
                icon: '⏳',
                heading: 'Pengajuan Sedang Diproses',
                description: 'Pengajuan adopsimu telah diterima. Silakan tunggu keputusan dari admin PetCare.',
                panel: 'border-amber-200 bg-amber-50 text-amber-800',
                badge: 'bg-amber-100 text-amber-700'
            },
            approved: {
                label: 'Disetujui',
                icon: '💚',
                heading: 'Selamat! Pengajuan Disetujui',
                description: 'Pengajuan adopsimu telah disetujui oleh admin PetCare. Semoga kamu dan sahabat barumu memiliki perjalanan yang menyenangkan!',
                panel: 'border-green-200 bg-green-50 text-green-800',
                badge: 'bg-green-100 text-green-700'
            },
            rejected: {
                label: 'Ditolak',
                icon: '✕',
                heading: 'Pengajuan Belum Berhasil',
                description: 'Mohon maaf, pengajuan adopsimu belum dapat disetujui. Kamu tetap bisa mencari sahabat baru lainnya di PetCare.',
                panel: 'border-red-200 bg-red-50 text-red-800',
                badge: 'bg-red-100 text-red-700'
            }
        };

        return statuses[status] || {
            label: status || 'Tidak diketahui',
            icon: 'ℹ️',
            heading: 'Informasi Status Pengajuan',
            description: 'Status pengajuan dapat dilihat melalui halaman ini.',
            panel: 'border-border bg-soft text-dark',
            badge: 'bg-secondary text-primary'
        };
    }

    function showError(message) {
        loading.classList.add('hidden');
        content.classList.add('hidden');
        errorMessage.textContent = message;
        errorBox.classList.remove('hidden');
    }

    function extractApplication(result) {
        let data = result.data ?? result;

        if (data.application) data = data.application;
        if (data.adoption) data = data.adoption;

        return data;
    }

    function renderDetail(application) {
        const pet = application.pet || {};
        const status = getStatusInfo(application.status);

        document.getElementById('application-number').textContent = `#${application.id ?? adoptionId}`;

        const statusBadge = document.getElementById('application-status');
        statusBadge.textContent = status.label;
        statusBadge.className = `rounded-full px-5 py-2.5 text-xs font-extrabold ${status.badge}`;

        document.getElementById('application-date').textContent = formatDate(application.created_at);
        document.getElementById('application-updated').textContent = formatDate(application.updated_at);

        const image = document.getElementById('pet-image');
        image.src = pet.image_url || 'https://placehold.co/800x600?text=PetCare';
        image.alt = pet.name ? `Foto ${pet.name}` : 'Foto hewan';
        image.onerror = () => {
            image.onerror = null;
            image.src = 'https://placehold.co/800x600?text=PetCare';
        };

        document.getElementById('pet-name').textContent = escapeText(pet.name);
        document.getElementById('pet-breed').textContent = escapeText(pet.breed);
        document.getElementById('pet-species').textContent = escapeText(pet.species);
        document.getElementById('pet-breed-info').textContent = escapeText(pet.breed);
        document.getElementById('pet-age').textContent = pet.age != null ? `${pet.age} bulan` : '-';
        document.getElementById('pet-gender').textContent =
            pet.gender === 'male' ? 'Jantan' :
            pet.gender === 'female' ? 'Betina' : escapeText(pet.gender);

        document.getElementById('pet-category').textContent =
            pet.category?.name || pet.category_name || 'Hewan';

        document.getElementById('application-reason').textContent =
            application.reason || 'Tidak ada alasan pengajuan.';

        const panel = document.getElementById('status-panel');
        panel.className = `rounded-3xl border p-6 shadow-sm md:p-8 ${status.panel}`;

        document.getElementById('status-icon').textContent = status.icon;
        document.getElementById('status-heading').textContent = status.heading;
        document.getElementById('status-description').textContent = status.description;

        loading.classList.add('hidden');
        errorBox.classList.add('hidden');
        content.classList.remove('hidden');
    }

    async function loadDetail() {
        loading.classList.remove('hidden');
        errorBox.classList.add('hidden');
        content.classList.add('hidden');

        try {
            const response = await fetch(`/api/my-adoptions/${adoptionId}`, {
                method: 'GET',
                headers
            });

            if (response.status === 401) {
                sessionStorage.removeItem('petcare_token');
                sessionStorage.removeItem('petcare_user');
                window.location.href = '/login';
                return;
            }

            if (response.status === 403 || response.status === 404) {
                throw new Error('Pengajuan tidak ditemukan atau kamu tidak memiliki akses untuk melihatnya.');
            }

            if (!response.ok) {
                throw new Error('Gagal mengambil detail pengajuan dari server.');
            }

            const result = await response.json();
            const application = extractApplication(result);

            if (!application || !application.id) {
                throw new Error('Data pengajuan tidak ditemukan.');
            }

            renderDetail(application);

        } catch (error) {
            showError(error.message || 'Terjadi kesalahan saat memuat detail pengajuan.');
        }
    }

    document.getElementById('retry-button').addEventListener('click', loadDetail);

    document.getElementById('logout-button').addEventListener('click', async () => {
        if (!confirm('Apakah kamu yakin ingin keluar dari akun?')) return;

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

    loadDetail();
});
</script>
@endpush
