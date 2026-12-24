@extends('layouts.app')

@section('title', 'Tambah Kategori - Admin PetCare')

@section('content')
<div class="min-h-screen bg-cream">
    <main class="mx-auto max-w-3xl px-5 py-8 lg:py-10">

        <!-- Tombol kembali -->
        <a href="/admin/categories"
            class="inline-flex items-center gap-2 rounded-2xl border border-border bg-white px-5 py-3 text-sm font-bold text-body shadow-sm transition hover:bg-secondary">
            <span>←</span> Kembali ke Kategori
        </a>

        <!-- Header -->
        <div class="mb-7 mt-7">
            <div class="mb-3 flex items-center gap-2 text-sm text-muted">
                <a href="/admin/dashboard" class="transition hover:text-primary">Admin</a>
                <span>/</span>
                <a href="/admin/categories" class="transition hover:text-primary">Kategori</a>
                <span>/</span>
                <span class="font-semibold text-primary">Tambah</span>
            </div>

            <span class="text-xs font-extrabold tracking-[0.2em] text-primary">
                ADMIN PANEL
            </span>

            <h1 class="mt-2 font-heading text-3xl font-extrabold text-dark md:text-4xl">
                Tambah Kategori
            </h1>

            <p class="mt-3 text-sm leading-6 text-body">
                Tambahkan kategori baru untuk mengelompokkan hewan di PetCare.
            </p>
        </div>

        <!-- Form -->
        <section class="overflow-hidden rounded-3xl border border-border bg-white shadow-sm">

            <div class="border-b border-border bg-secondary/50 px-6 py-5 sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-2xl shadow-sm">
                        🐾
                    </div>

                    <div>
                        <h2 class="font-extrabold text-dark">Informasi Kategori</h2>
                        <p class="mt-1 text-xs text-muted">
                            Lengkapi informasi kategori hewan baru.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">

                <!-- Alert -->
                <div id="alert-box" class="mb-6 hidden rounded-2xl p-4 text-sm"></div>

                <form id="category-form" novalidate>

                    <!-- Nama kategori -->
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
                            autocomplete="off"
                            placeholder="Contoh: Kucing"
                            class="w-full rounded-2xl border border-border bg-cream px-5 py-4 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"
                        >

                        <p class="mt-2 text-xs text-muted">
                            Masukkan nama kategori yang belum digunakan.
                        </p>

                        <p id="name-error" class="mt-2 hidden text-xs font-medium text-red-600"></p>
                    </div>

                    <!-- Deskripsi -->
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

                    <!-- Informasi -->
                    <div class="mb-8 flex gap-3 rounded-2xl border border-border bg-secondary/60 p-4">
                        <span class="text-xl">💡</span>
                        <div>
                            <p class="text-sm font-bold text-dark">Perhatikan sebelum menyimpan</p>
                            <p class="mt-1 text-xs leading-5 text-body">
                                Pastikan nama kategori belum digunakan agar tidak terjadi kategori duplikat.
                            </p>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-border pt-6 sm:flex-row">

                        <a href="/admin/categories"
                            class="inline-flex items-center justify-center rounded-full border border-border px-7 py-3.5 text-sm font-bold text-body transition hover:bg-secondary">
                            Batal
                        </a>

                        <button
                            type="submit"
                            id="submit-button"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-8 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60">
                            <span id="button-text">Simpan Kategori</span>
                            <span id="button-icon">→</span>
                        </button>

                    </div>

                </form>
            </div>
        </section>

        <!-- Footer note -->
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

    const token = sessionStorage.getItem('petcare_token');

    let user = null;

    try {
        user = JSON.parse(sessionStorage.getItem('petcare_user') || 'null');
    } catch {
        user = null;
    }

    // Periksa autentikasi dan role
    if (!token || user?.role !== 'admin') {
        window.location.href = '/login';
        return;
    }

    const form = document.getElementById('category-form');
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const buttonIcon = document.getElementById('button-icon');
    const alertBox = document.getElementById('alert-box');

    // Alert
    function showAlert(message, type = 'error') {
        alertBox.classList.remove('hidden');

        if (type === 'success') {
            alertBox.className =
                'mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700';
        } else {
            alertBox.className =
                'mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700';
        }

        alertBox.textContent = message;

        alertBox.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    // Bersihkan error
    function clearErrors() {
        ['name', 'description'].forEach(field => {
            const errorElement = document.getElementById(`${field}-error`);
            const inputElement = document.getElementById(field);

            errorElement.textContent = '';
            errorElement.classList.add('hidden');

            inputElement.classList.remove('border-red-500');
        });

        alertBox.classList.add('hidden');
    }

    // Error per field
    function showFieldError(field, message) {
        const errorElement = document.getElementById(`${field}-error`);
        const inputElement = document.getElementById(field);

        if (!errorElement || !inputElement) return;

        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
        inputElement.classList.add('border-red-500');
    }

    // Menampilkan error validasi Laravel
    function showValidationErrors(errors) {
        Object.entries(errors).forEach(([field, messages]) => {
            if (field === 'name' || field === 'description') {
                const message = Array.isArray(messages)
                    ? messages[0]
                    : messages;

                showFieldError(field, message);
            }
        });
    }

    // Counter deskripsi
    descriptionInput.addEventListener('input', () => {
        document.getElementById('description-counter').textContent =
            `${descriptionInput.value.length}/1000`;
    });

    // Loading tombol
    function setLoading(isLoading) {
        submitButton.disabled = isLoading;

        buttonText.textContent = isLoading
            ? 'Menyimpan...'
            : 'Simpan Kategori';

        buttonIcon.textContent = isLoading ? '...' : '→';
    }

    // Submit form
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        clearErrors();

        const name = nameInput.value.trim();
        const description = descriptionInput.value.trim();

        // Validasi nama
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
            const response = await fetch(`${API_URL}/categories`, {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },

                body: JSON.stringify({
                    name: name,
                    description: description || null
                })
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {

                // Unauthorized
                if (response.status === 401) {
                    sessionStorage.removeItem('petcare_token');
                    sessionStorage.removeItem('petcare_user');

                    window.location.href = '/login';
                    return;
                }

                // Forbidden
                if (response.status === 403) {
                    throw new Error(
                        'Kamu tidak memiliki akses untuk menambahkan kategori.'
                    );
                }

                // Validation error
                if (response.status === 422) {
                    if (result.errors) {
                        showValidationErrors(result.errors);
                        showAlert(
                            'Periksa kembali data kategori yang kamu masukkan.'
                        );
                        return;
                    }

                    throw new Error(
                        result.message || 'Data kategori tidak valid.'
                    );
                }

                throw new Error(
                    result.message || `Terjadi kesalahan HTTP ${response.status}.`
                );
            }

            // Berhasil
            showAlert(
                result.message || 'Kategori berhasil ditambahkan!',
                'success'
            );

            form.reset();

            document.getElementById('description-counter').textContent = '0/1000';

            setTimeout(() => {
                window.location.href = '/admin/categories';
            }, 1000);

        } catch (error) {
            showAlert(error.message || 'Terjadi kesalahan saat menyimpan kategori.');
        } finally {
            setLoading(false);
        }
    });

});
</script>
@endpush
