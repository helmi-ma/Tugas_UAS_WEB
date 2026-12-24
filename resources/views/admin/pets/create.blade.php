@extends('layouts.app')

@section('title', 'Tambah Hewan - Admin PetCare')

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

    <main class="mx-auto max-w-5xl px-5 py-8 lg:px-8 lg:py-10">

        <a href="/admin/pets" class="text-sm font-semibold text-muted transition hover:text-primary">
            ← Kembali ke Kelola Hewan
        </a>

        <section class="relative mt-7 overflow-hidden rounded-[2rem] bg-primary px-7 py-8 text-white shadow-sm md:px-10">
            <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/10"></div>

            <div class="relative z-10">
                <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-wider text-white/90">
                    ADMIN PANEL
                </span>

                <h1 class="mt-5 text-3xl font-extrabold md:text-4xl">
                    Tambah Hewan Baru
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-white/80 md:text-base">
                    Lengkapi informasi dan foto hewan untuk memperkenalkan sahabat baru kepada calon keluarga.
                </p>
            </div>
        </section>

        <div id="success-message" class="mt-6 hidden rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700"></div>

        <div id="error-message" class="mt-6 hidden rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"></div>

        <section class="mt-7 rounded-3xl border border-border bg-white p-6 shadow-sm md:p-9">
            <form id="create-pet-form" class="space-y-8">

                <div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">🐾</span>
                        <div>
                            <h2 class="text-xl font-extrabold text-dark">Informasi Hewan</h2>
                            <p class="mt-1 text-sm text-muted">Lengkapi identitas dan kategori hewan.</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-dark">Nama Hewan *</label>
                        <input type="text" id="name" name="name" required maxlength="255" placeholder="Contoh: Milo"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                    </div>

                    <div>
                        <label for="category_id" class="mb-2 block text-sm font-bold text-dark">Kategori *</label>
                        <select id="category_id" name="category_id" required
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-secondary">
                            <option value="">Memuat kategori...</option>
                        </select>
                    </div>

                    <div>
                        <label for="species" class="mb-2 block text-sm font-bold text-dark">Spesies *</label>
                        <input type="text" id="species" name="species" required placeholder="Contoh: Felis catus"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                    </div>

                    <div>
                        <label for="breed" class="mb-2 block text-sm font-bold text-dark">Ras Hewan *</label>
                        <input type="text" id="breed" name="breed" required placeholder="Contoh: Persia"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                    </div>

                    <div>
                        <label for="age" class="mb-2 block text-sm font-bold text-dark">Usia (bulan) *</label>
                        <input type="number" id="age" name="age" required min="0" placeholder="Contoh: 12"
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                    </div>

                    <div>
                        <label for="gender" class="mb-2 block text-sm font-bold text-dark">Jenis Kelamin *</label>
                        <select id="gender" name="gender" required
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-secondary">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="male">Jantan</option>
                            <option value="female">Betina</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-sm font-bold text-dark">Status Hewan *</label>
                        <select id="status" name="status" required
                            class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-secondary">
                            <option value="available">Tersedia</option>
                            <option value="adopted">Sudah Diadopsi</option>
                        </select>
                    </div>

                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-bold text-dark">Deskripsi Hewan *</label>
                    <textarea id="description" name="description" rows="5" required
                        placeholder="Ceritakan karakter, kondisi, dan informasi lainnya tentang hewan..."
                        class="w-full resize-y rounded-xl border border-border bg-cream px-4 py-3.5 text-sm leading-6 text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary"></textarea>
                    <p class="mt-2 text-xs text-muted">Berikan informasi yang jelas agar calon adopter mengenal hewan ini.</p>
                </div>

                <div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">📷</span>
                        <div>
                            <h2 class="text-xl font-extrabold text-dark">Foto Hewan</h2>
                            <p class="mt-1 text-sm text-muted">Tambahkan foto terbaik hewan yang akan ditampilkan.</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="image" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-border bg-cream px-6 py-10 text-center transition hover:border-primary hover:bg-secondary/50">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">📸</span>
                            <span class="mt-4 text-sm font-bold text-dark">Klik untuk memilih foto</span>
                            <span class="mt-2 text-xs text-muted">JPG, JPEG, PNG, atau WEBP</span>
                            <span class="mt-1 text-xs text-muted">Ukuran maksimal 2 MB</span>

                            <input type="file" id="image" name="image"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                class="hidden">
                        </label>

                        <p id="image-name" class="mt-3 text-sm text-muted">Belum ada foto dipilih.</p>

                        <div id="image-preview-container" class="mt-5 hidden">
                            <div class="overflow-hidden rounded-2xl border border-border bg-soft p-3">
                                <div class="mb-3 flex items-center justify-between">
                                    <p class="text-sm font-bold text-dark">Preview Foto</p>
                                    <button type="button" id="remove-image" class="text-xs font-bold text-red-600 transition hover:text-red-700">Hapus Foto</button>
                                </div>
                                <img id="image-preview" src="" alt="Preview foto hewan"
                                    class="h-64 w-full rounded-xl object-cover md:h-80">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-border pt-6 sm:flex-row sm:justify-end">
                    <a href="/admin/pets"
                        class="rounded-full border border-border px-8 py-3.5 text-center text-sm font-bold text-dark transition hover:bg-soft">
                        Batal
                    </a>

                    <button type="submit" id="submit-button"
                        class="rounded-full bg-primary px-9 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60">
                        <span id="submit-text">Simpan Hewan →</span>
                    </button>
                </div>

            </form>
        </section>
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

    const form = document.getElementById('create-pet-form');
    const categorySelect = document.getElementById('category_id');
    const imageInput = document.getElementById('image');

    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');

    const submitButton = document.getElementById('submit-button');
    const submitText = document.getElementById('submit-text');

    const imageName = document.getElementById('image-name');
    const previewContainer = document.getElementById('image-preview-container');
    const imagePreview = document.getElementById('image-preview');
    const removeImageButton = document.getElementById('remove-image');

    let previewUrl = null;

    function getToken() {
        return sessionStorage.getItem('petcare_token');
    }

    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.classList.remove('hidden');
        successMessage.classList.add('hidden');
    }

    function showSuccess(message) {
        successMessage.textContent = message;
        successMessage.classList.remove('hidden');
        errorMessage.classList.add('hidden');
    }

    function getErrorMessage(result) {
        if (result.errors) {
            return Object.values(result.errors).flat().join(' ');
        }

        return result.message || 'Terjadi kesalahan. Silakan coba lagi.';
    }

    async function loadCategories() {
        try {
            const response = await fetch(`${API_URL}/categories`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal mengambil kategori.');
            }

            let categories = result.data || result.categories || result;

            if (!Array.isArray(categories)) {
                categories = categories.data || [];
            }

            categorySelect.innerHTML = '<option value="">Pilih kategori hewan</option>';

            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });

            if (categories.length === 0) {
                categorySelect.innerHTML = '<option value="">Belum ada kategori</option>';
            }

        } catch (error) {
            categorySelect.innerHTML = '<option value="">Gagal memuat kategori</option>';
            showError(error.message);
        }
    }

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        imageInput.value = '';
        imageName.textContent = 'Belum ada foto dipilih.';
        imagePreview.src = '';
        previewContainer.classList.add('hidden');
    }

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];

        if (!file) {
            clearPreview();
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            showError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            clearPreview();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            showError('Ukuran foto maksimal adalah 2 MB.');
            clearPreview();
            return;
        }

        errorMessage.classList.add('hidden');

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        imageName.textContent = file.name;
        previewUrl = URL.createObjectURL(file);
        imagePreview.src = previewUrl;
        previewContainer.classList.remove('hidden');
    });

    removeImageButton.addEventListener('click', () => {
        clearPreview();
        errorMessage.classList.add('hidden');
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        successMessage.classList.add('hidden');
        errorMessage.classList.add('hidden');

        const token = getToken();

        if (!token) {
            window.location.href = '/login';
            return;
        }

        const imageFile = imageInput.files[0];

        if (imageFile && imageFile.size > 2 * 1024 * 1024) {
            showError('Ukuran foto maksimal adalah 2 MB.');
            return;
        }

        const formData = new FormData(form);

        submitButton.disabled = true;
        submitText.textContent = 'Menyimpan...';

        try {
            const response = await fetch(`${API_URL}/pets`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 401) {
                    sessionStorage.removeItem('petcare_token');
                    sessionStorage.removeItem('petcare_user');
                    window.location.href = '/login';
                    return;
                }

                if (response.status === 403) {
                    throw new Error('Kamu tidak memiliki akses untuk menambahkan hewan.');
                }

                throw new Error(getErrorMessage(result));
            }

            showSuccess('Data hewan berhasil ditambahkan!');

            form.reset();
            clearPreview();

            setTimeout(() => {
                window.location.href = '/admin/pets';
            }, 1200);

        } catch (error) {
            showError(error.message);
        } finally {
            submitButton.disabled = false;
            submitText.textContent = 'Simpan Hewan →';
        }
    });

    document.getElementById('logout-button').addEventListener('click', async () => {
        const token = getToken();

        if (!confirm('Yakin ingin keluar dari akun admin?')) return;

        try {
            if (token) {
                await fetch(`${API_URL}/logout`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
            }
        } catch (error) {
            console.error(error);
        }

        sessionStorage.removeItem('petcare_token');
        sessionStorage.removeItem('petcare_user');

        window.location.href = '/login';
    });

    loadCategories();
});
</script>
@endpush
