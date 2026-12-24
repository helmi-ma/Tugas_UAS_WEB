@extends('layouts.app')

@section('title', 'Detail Pengajuan Adopsi - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">
    <main class="mx-auto max-w-5xl px-5 py-8 lg:px-8">

        <a href="/admin/adoptions"
            class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-5 py-3 text-sm font-bold text-body shadow-sm transition hover:bg-secondary">
            ← Kembali ke Pengajuan
        </a>

        <!-- Header -->
        <section class="mt-7">
            <div class="mb-3 flex items-center gap-2 text-sm text-muted">
                <a href="/admin/dashboard" class="hover:text-primary">Admin</a>
                <span>/</span>
                <a href="/admin/adoptions" class="hover:text-primary">Pengajuan Adopsi</a>
                <span>/</span>
                <span class="font-semibold text-primary">Detail</span>
            </div>

            <span class="text-xs font-extrabold tracking-[0.2em] text-primary">
                ADMIN PANEL
            </span>

            <h1 class="mt-2 font-heading text-3xl font-extrabold text-dark md:text-4xl">
                Detail Pengajuan Adopsi
            </h1>

            <p class="mt-3 text-sm text-body">
                Periksa informasi pemohon sebelum mengambil keputusan.
            </p>
        </section>

        <div id="alert-box" class="mt-6 hidden rounded-2xl p-4 text-sm"></div>

        <!-- Loading -->
        <div id="loading" class="mt-8 rounded-3xl border border-border bg-white p-12 text-center shadow-sm">
            <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
            <p class="mt-4 text-sm text-muted">Memuat detail pengajuan...</p>
        </div>

        <!-- Error -->
        <div id="error-box" class="mt-8 hidden rounded-3xl border border-border bg-white p-10 text-center shadow-sm">
            <div class="text-4xl">⚠️</div>
            <h2 class="mt-4 font-extrabold text-dark">Detail Tidak Ditemukan</h2>
            <p id="error-message" class="mt-2 text-sm text-muted"></p>
            <button id="retry-button"
                class="mt-5 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white hover:bg-primary-hover">
                Coba Lagi
            </button>
        </div>

        <!-- Detail Content -->
        <div id="detail-content" class="mt-8 hidden space-y-6">

            <!-- Informasi Pengajuan -->
            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm text-muted">Nomor Pengajuan</p>
                        <h2 id="application-number" class="mt-1 text-3xl font-extrabold text-dark">#-</h2>
                    </div>

                    <span id="status-badge" class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-bold">
                    </span>
                </div>

                <div class="mt-6 border-t border-border pt-5">
                    <p class="text-xs text-muted">Tanggal Pengajuan</p>
                    <p id="application-date" class="mt-2 text-sm font-semibold text-dark">-</p>
                </div>
            </section>

            <!-- Pemohon -->
            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">👤</span>
                    <div>
                        <h2 class="font-extrabold text-dark">Informasi Pemohon</h2>
                        <p class="mt-1 text-xs text-muted">Identitas pengguna yang mengajukan adopsi.</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-muted">Nama Pemohon</p>
                        <p id="applicant-name" class="mt-2 font-bold text-dark">-</p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Email</p>
                        <p id="applicant-email" class="mt-2 break-all font-bold text-dark">-</p>
                    </div>
                </div>
            </section>

            <!-- Hewan -->
            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">🐾</span>
                    <div>
                        <h2 class="font-extrabold text-dark">Informasi Hewan</h2>
                        <p class="mt-1 text-xs text-muted">Hewan yang diajukan untuk diadopsi.</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-[220px_1fr]">
                    <img id="pet-image"
                        src=""
                        alt="Foto hewan"
                        class="h-52 w-full rounded-2xl bg-soft object-cover">

                    <div class="grid content-center gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <p class="text-xs text-muted">Nama Hewan</p>
                            <p id="pet-name" class="mt-1 text-lg font-extrabold text-dark">-</p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Spesies</p>
                            <p id="pet-species" class="mt-1 font-semibold text-dark">-</p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Ras</p>
                            <p id="pet-breed" class="mt-1 font-semibold text-dark">-</p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Usia</p>
                            <p id="pet-age" class="mt-1 font-semibold text-dark">-</p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Jenis Kelamin</p>
                            <p id="pet-gender" class="mt-1 font-semibold text-dark">-</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Alasan -->
            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">💬</span>
                    <div>
                        <h2 class="font-extrabold text-dark">Alasan Mengajukan Adopsi</h2>
                        <p class="mt-1 text-xs text-muted">Alasan yang disampaikan oleh pemohon.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-soft p-5">
                    <p id="application-reason" class="whitespace-pre-line text-sm leading-7 text-body">-</p>
                </div>
            </section>

            <!-- Keputusan -->
            <section class="rounded-3xl border border-border bg-white p-6 shadow-sm md:p-8">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-xl">⚖️</span>
                    <div>
                        <h2 class="font-extrabold text-dark">Keputusan Pengajuan</h2>
                        <p class="mt-1 text-xs text-muted">Tentukan apakah pengajuan adopsi disetujui atau ditolak.</p>
                    </div>
                </div>

                <div id="decision-pending">
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm leading-6 text-amber-800">
                            Pengajuan ini masih menunggu keputusan. Pastikan informasi pemohon dan hewan sudah diperiksa.
                        </p>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <button id="approve-button"
                            class="rounded-full bg-green-600 px-6 py-4 text-sm font-bold text-white transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
                            ✓ Setujui Pengajuan
                        </button>

                        <button id="reject-button"
                            class="rounded-full bg-red-600 px-6 py-4 text-sm font-bold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                            ✕ Tolak Pengajuan
                        </button>
                    </div>
                </div>

                <div id="decision-finished" class="hidden rounded-2xl bg-soft p-5">
                    <p id="finished-message" class="text-sm font-semibold leading-6 text-dark"></p>
                    <p class="mt-2 text-xs text-muted">
                        Pengajuan ini sudah diproses dan tidak dapat diproses kembali.
                    </p>
                </div>
            </section>

            <div class="flex flex-wrap gap-3 pb-6">
                <a href="/admin/adoptions"
                    class="rounded-full border border-border bg-white px-6 py-3 text-sm font-bold text-body transition hover:bg-secondary">
                    ← Kembali ke Daftar
                </a>

                <a href="/admin/dashboard"
                    class="rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">
                    Dashboard Admin →
                </a>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const API_URL = 'http://127.0.0.1:8000/api';
    const applicationId = @json($adoptionId);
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

    const $ = id => document.getElementById(id);

    let application = null;
    let processing = false;

    function escapeText(value) {
        return String(value ?? '-');
    }

    function formatDate(value) {
        if (!value) return '-';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '-';

        return date.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function showAlert(message, type = 'success') {
        const box = $('alert-box');

        box.className = type === 'success'
            ? 'mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700'
            : 'mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700';

        box.textContent = message;
        box.classList.remove('hidden');

        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`,
                ...(options.headers || {})
            }
        });

        const result = await response.json().catch(() => ({}));

        if (response.status === 401) {
            sessionStorage.removeItem('petcare_token');
            sessionStorage.removeItem('petcare_user');
            window.location.href = '/login';
            throw new Error('Sesi login telah berakhir.');
        }

        if (response.status === 403) {
            throw new Error('Kamu tidak memiliki hak akses untuk melakukan tindakan ini.');
        }

        if (!response.ok) {
            throw new Error(result.message || `Terjadi kesalahan HTTP ${response.status}.`);
        }

        return result;
    }

    function unwrapDetail(response) {
        let data = response;

        if (data?.data && !Array.isArray(data.data)) {
            data = data.data;
        }

        if (data?.adoption && typeof data.adoption === 'object') {
            data = data.adoption;
        }

        if (data?.application && typeof data.application === 'object') {
            data = data.application;
        }

        return data;
    }

    function setStatus(status) {
        const badge = $('status-badge');

        const statuses = {
            pending: {
                label: 'Menunggu Persetujuan',
                className: 'bg-amber-50 text-amber-700'
            },
            approved: {
                label: 'Disetujui',
                className: 'bg-green-50 text-green-700'
            },
            rejected: {
                label: 'Ditolak',
                className: 'bg-red-50 text-red-700'
            }
        };

        const current = statuses[status] || {
            label: status || 'Tidak diketahui',
            className: 'bg-gray-100 text-gray-600'
        };

        badge.textContent = current.label;
        badge.className = `inline-flex w-fit items-center rounded-full px-4 py-2 text-sm font-bold ${current.className}`;

        const pending = status === 'pending';

        $('decision-pending').classList.toggle('hidden', !pending);
        $('decision-finished').classList.toggle('hidden', pending);

        if (!pending) {
            $('finished-message').textContent =
                status === 'approved'
                    ? '✓ Pengajuan ini telah disetujui. Hewan telah ditetapkan sebagai sudah diadopsi.'
                    : '✕ Pengajuan ini telah ditolak. Hewan tetap tersedia apabila belum ada pengajuan lain yang disetujui.';
        }
    }

    function renderDetail(data) {
        application = data;

        const applicant = data.user || data.adopter || data.applicant || {};
        const pet = data.pet || {};

        $('application-number').textContent = `#${data.id ?? applicationId}`;
        $('application-date').textContent = formatDate(data.created_at);

        $('applicant-name').textContent =
            applicant.name || data.user_name || data.adopter_name || '-';

        $('applicant-email').textContent =
            applicant.email || data.user_email || data.adopter_email || '-';

        $('pet-name').textContent = pet.name || data.pet_name || '-';
        $('pet-species').textContent = pet.species || '-';
        $('pet-breed').textContent = pet.breed || '-';
        $('pet-age').textContent = pet.age !== undefined ? `${pet.age} bulan` : '-';

        $('pet-gender').textContent =
            pet.gender === 'male' ? 'Jantan' :
            pet.gender === 'female' ? 'Betina' :
            pet.gender || '-';

        $('application-reason').textContent = data.reason || 'Tidak ada alasan yang dicantumkan.';

        const image = pet.image_url || pet.image_path || '';

        $('pet-image').src = image || 'https://placehold.co/600x400?text=PetCare';
        $('pet-image').onerror = function() {
            this.src = 'https://placehold.co/600x400?text=Foto+Tidak+Tersedia';
        };

        setStatus(data.status);

        $('detail-content').classList.remove('hidden');
    }

    async function loadDetail() {
        $('loading').classList.remove('hidden');
        $('error-box').classList.add('hidden');
        $('detail-content').classList.add('hidden');
        $('alert-box').classList.add('hidden');

        try {
            const response = await apiRequest(`${API_URL}/adoptions/${applicationId}`);
            const data = unwrapDetail(response);

            if (!data || !data.id) {
                throw new Error('Data pengajuan tidak ditemukan.');
            }

            renderDetail(data);

        } catch (error) {
            $('error-box').classList.remove('hidden');
            $('error-message').textContent = error.message;
        } finally {
            $('loading').classList.add('hidden');
        }
    }

    async function processDecision(action) {
        if (!application || processing) return;

        if (application.status !== 'pending') {
            showAlert('Pengajuan ini sudah diproses sebelumnya.', 'error');
            return;
        }

        const isApprove = action === 'approve';

        const confirmation = isApprove
            ? `Apakah kamu yakin ingin menyetujui pengajuan ini untuk ${application.pet?.name || 'hewan ini'}?`
            : 'Apakah kamu yakin ingin menolak pengajuan adopsi ini?';

        if (!confirm(confirmation)) return;

        processing = true;

        const approveButton = $('approve-button');
        const rejectButton = $('reject-button');

        approveButton.disabled = true;
        rejectButton.disabled = true;

        approveButton.textContent = isApprove ? 'Memproses...' : '✓ Setujui Pengajuan';
        rejectButton.textContent = !isApprove ? 'Memproses...' : '✕ Tolak Pengajuan';

        try {
            await apiRequest(
                `${API_URL}/adoptions/${applicationId}/${action}`,
                { method: 'PATCH' }
            );

            showAlert(
                isApprove
                    ? 'Pengajuan berhasil disetujui!'
                    : 'Pengajuan berhasil ditolak!'
            );

            await loadDetail();

        } catch (error) {
            showAlert(error.message, 'error');
        } finally {
            processing = false;
            approveButton.disabled = false;
            rejectButton.disabled = false;
            approveButton.textContent = '✓ Setujui Pengajuan';
            rejectButton.textContent = '✕ Tolak Pengajuan';
        }
    }

    $('approve-button').addEventListener('click', () => processDecision('approve'));
    $('reject-button').addEventListener('click', () => processDecision('reject'));
    $('retry-button').addEventListener('click', loadDetail);

    loadDetail();
});
</script>
@endpush
