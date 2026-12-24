@extends('layouts.app')

@section('title', 'Edit Kategori - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">
    <main class="mx-auto max-w-3xl px-5 py-8 lg:py-10">

        <a href="/admin/categories"
            class="inline-flex items-center gap-2 rounded-2xl border border-border bg-white px-5 py-3 text-sm font-bold text-body shadow-sm transition hover:bg-secondary">
            ← Kembali ke Kategori
        </a>

        <div class="mb-7 mt-7">
            <div class="mb-3 flex items-center gap-2 text-sm text-muted">
                <a href="/admin/dashboard" class="hover:text-primary">Admin</a>
                <span>/</span>
                <a href="/admin/categories" class="hover:text-primary">Kategori</a>
                <span>/</span>
                <span class="font-semibold text-primary">Edit</span>
            </div>

            <span class="text-xs font-extrabold tracking-[0.2em] text-primary">
                ADMIN PANEL
            </span>

            <h1 class="mt-2 font-heading text-3xl font-extrabold text-dark md:text-4xl">
                Edit Kategori
            </h1>

            <p class="mt-3 text-sm leading-6 text-body">
                Perbarui informasi kategori hewan PetCare.
            </p>
        </div>

        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="border-b border-border bg-secondary/50 px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-2xl shadow-sm">
                        🐾
                    </div>

                    <div>
                        <h2 class="font-extrabold text-dark">Informasi Kategori</h2>
                        <p class="mt-1 text-xs text-muted">
                            Perbarui nama dan deskripsi kategori.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">

                <div id="alert-box" class="mb-6 hidden rounded-2xl p-4 text-sm"></div>

                <div id="loading" class="py-12 text-center">
                    <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
                    <p class="mt-4 text-sm text-muted">Memuat informasi kategori...</p>
                </div>

                <div id="error-box" class="hidden py-8 text-center">
                    <span class="text-4xl">⚠️</span>
                    <h3 class="mt-3 font-bold text-dark">Gagal Memuat Kategori</h3>
                    <p id="error-message" class="mt-2 text-sm text-red-600"></p>

                    <button id="retry-button"
                        class="mt-5 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white hover:bg-primary-hover">
                        Coba Lagi
                    </button>
                </div>

                <form id="category-form" class="hidden" novalidate>

                    <div class="mb-7">
                        <label for="name" class="mb-3 block text-sm font-bold text-dark">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            maxlength="255"
                            required
                            placeholder="Contoh: Kucing"
                            class="w-full rounded-2xl border border-border bg-cream px-5 py-4 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"
                        >

                        <p class="mt-2 text-xs text-muted">
                            Masukkan nama kategori hewan.
                        </p>

                        <p id="name-error" class="mt-2 hidden text-xs font-medium text-red-600"></p>
                    </div>

                    <div class="mb-8">
                        <label for="description" class="mb-3 block text-sm font-bold text-dark">
                            Deskripsi Kategori
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="1000"
                            placeholder="Tuliskan deskripsi kategori..."
                            class="w-full resize-y rounded-2xl border border-border bg-cream px-5 py-4 text-sm leading-6 text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"
                        ></textarea>

                        <div class="mt-2 flex items-center justify-between">
                            <p class="text-xs text-muted">
                                Deskripsi singkat mengenai kategori hewan.
                            </p>

                            <span id="description-counter" class="text-xs text-muted">
                                0/1000
                            </span>
                        </div>

                        <p id="description-error" class="mt-2 hidden text-xs font-medium text-red-600"></p>
                    </div>

                    <div class="mb-8 flex gap-3 rounded-2xl border border-border bg-secondary/60 p-4">
                        <span class="text-xl">💡</span>
                        <div>
                            <p class="text-sm font-bold text-dark">Informasi</p>
                            <p class="mt-1 text-xs leading-5 text-body">
                                Perubahan informasi kategori akan diperbarui pada data PetCare.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-border pt-6 sm:flex-row">

                        <a href="/admin/categories"
                            class="inline-flex items-center justify-center rounded-full border border-border px-7 py-3.5 text-sm font-bold text-body transition hover:bg-secondary">
                            Batal
                        </a>

                        <button
                            type="submit"
                            id="submit-button"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-8 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60">
                            <span id="button-text">Simpan Perubahan</span>
                            <span id="button-icon">→</span>
                        </button>

                    </div>

                </form>

            </div>
        </section>

        <p class="mt-6 text-center text-xs text-muted">
            PetCare · Kelola kategori hewan dengan mudah 🐾
        </p>

    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const API_URL = 'http://127.0.0.1:8000/api';
    const categoryId = @json($categoryId);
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

    const form = document.getElementById('category-form');
    const loading = document.getElementById('loading');
    const errorBox = document.getElementById('error-box');
    const errorMessage = document.getElementById('error-message');
    const alertBox = document.getElementById('alert-box');

    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');

    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const buttonIcon = document.getElementById('button-icon');

    function showAlert(message, type = 'error') {
        alertBox.classList.remove('hidden');

        alertBox.className = type === 'success'
            ? 'mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700'
            : 'mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700';

        alertBox.textContent = message;
    }

    function clearErrors() {
        ['name', 'description'].forEach(field => {
            const input = document.getElementById(field);
            const error = document.getElementById(`${field}-error`);

            input.classList.remove('border-red-500');
            error.textContent = '';
            error.classList.add('hidden');
        });

        alertBox.classList.add('hidden');
    }

    function showFieldError(field, message) {
        const input = document.getElementById(field);
        const error = document.getElementById(`${field}-error`);

        if (!input || !error) return;

        input.classList.add('border-red-500');
        error.textContent = message;
        error.classList.remove('hidden');
    }

    function setLoading(isLoading) {
        submitButton.disabled = isLoading;
        buttonText.textContent = isLoading
            ? 'Menyimpan...'
            : 'Simpan Perubahan';

        buttonIcon.textContent = isLoading ? '...' : '→';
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
                throw new Error('Kamu tidak memiliki akses untuk mengubah kategori.');
            }

            if (response.status === 404) {
                throw new Error('Kategori tidak ditemukan.');
            }

            if (response.status === 422 && result.errors) {
                Object.entries(result.errors).forEach(([field, messages]) => {
                    if (field === 'name' || field === 'description') {
                        showFieldError(
                            field,
                            Array.isArray(messages) ? messages[0] : messages
                        );
                    }
                });

                throw new Error('Periksa kembali data yang kamu masukkan.');
            }

            throw new Error(result.message || `Terjadi kesalahan HTTP ${response.status}.`);
        }

        return result;
    }

    function extractCategory(response) {
        if (response.data && !Array.isArray(response.data)) {
            return response.data;
        }

        return response.category || response;
    }

    async function loadCategory() {
        loading.classList.remove('hidden');
        errorBox.classList.add('hidden');
        form.classList.add('hidden');

        try {
            const response = await fetchJSON(
                `${API_URL}/categories/${encodeURIComponent(categoryId)}`
            );

            const category = extractCategory(response);

            if (!category || !category.id) {
                throw new Error('Data kategori tidak valid.');
            }

            nameInput.value = category.name || '';
            descriptionInput.value = category.description || '';

            document.getElementById('description-counter').textContent =
                `${descriptionInput.value.length}/1000`;

            form.classList.remove('hidden');

        } catch (error) {
            errorBox.classList.remove('hidden');
            errorMessage.textContent = error.message;
        } finally {
            loading.classList.add('hidden');
        }
    }

    descriptionInput.addEventListener('input', () => {
        document.getElementById('description-counter').textContent =
            `${descriptionInput.value.length}/1000`;
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        clearErrors();

        const name = nameInput.value.trim();
        const description = descriptionInput.value.trim();

        if (!name) {
            showFieldError('name', 'Nama kategori wajib diisi.');
            nameInput.focus();
            return;
        }

        if (name.length > 255) {
            showFieldError('name', 'Nama kategori maksimal 255 karakter.');
            nameInput.focus();
            return;
        }

        setLoading(true);

        try {
            const response = await fetchJSON(
                `${API_URL}/categories/${encodeURIComponent(categoryId)}`,
                {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name,
                        description: description || null
                    })
                }
            );

            showAlert(
                response.message || 'Kategori berhasil diperbarui!',
                'success'
            );

            setTimeout(() => {
                window.location.href = '/admin/categories';
            }, 1000);

        } catch (error) {
            showAlert(error.message);
        } finally {
            setLoading(false);
        }
    });

    document.getElementById('retry-button').addEventListener('click', loadCategory);

    loadCategory();
});
</script>
@endpush
