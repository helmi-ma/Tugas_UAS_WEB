@extends('layouts.app')

@section('title', 'Edit Hewan - Admin PetCare')

@section('content')
@include('components.navbar')

<div class="min-h-screen bg-cream">
    <main class="mx-auto max-w-5xl px-5 py-9 lg:px-8">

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
                    Edit Data Hewan
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-white/80">
                    Perbarui informasi, kategori, dan foto hewan yang tersedia di PetCare.
                </p>
            </div>
        </section>

        <div id="form-error" class="mt-6 hidden rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"></div>

        <div id="form-success" class="mt-6 hidden rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"></div>

        <div id="loading" class="mt-7 rounded-3xl border border-border bg-white p-12 text-center shadow-sm">
            <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-secondary border-t-primary"></div>
            <p class="mt-4 text-sm font-semibold text-muted">Memuat data hewan...</p>
        </div>

        <form id="pet-form" class="mt-7 hidden space-y-8 rounded-3xl border border-border bg-white p-6 shadow-sm md:p-9" enctype="multipart/form-data">

            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">🐾</span>
                <div>
                    <h2 class="text-xl font-extrabold text-dark">Informasi Hewan</h2>
                    <p class="mt-1 text-sm text-muted">Perbarui identitas dan informasi hewan.</p>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-bold text-dark">Nama Hewan *</label>
                    <input id="name" name="name" type="text" required maxlength="255"
                        placeholder="Contoh: Milo"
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
                    <label for="breed" class="mb-2 block text-sm font-bold text-dark">Ras Hewan *</label>
                    <input id="breed" name="breed" type="text" required
                        placeholder="Contoh: Persia"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                </div>

                <div>
                    <label for="species" class="mb-2 block text-sm font-bold text-dark">Spesies *</label>
                    <input id="species" name="species" type="text" required
                        placeholder="Contoh: Felis catus"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                </div>

                <div>
                    <label for="age" class="mb-2 block text-sm font-bold text-dark">Usia (bulan) *</label>
                    <input id="age" name="age" type="number" min="0" required
                        placeholder="Contoh: 12"
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-secondary">
                </div>

                <div>
                    <label for="gender" class="mb-2 block text-sm font-bold text-dark">Jenis Kelamin *</label>
                    <select id="gender" name="gender" required
                        class="w-full rounded-xl border border-border bg-cream px-4 py-3.5 text-sm text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-secondary">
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
            </div>

            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-secondary text-xl">📷</span>
                    <div>
                        <h2 class="text-xl font-extrabold text-dark">Foto Hewan</h2>
                        <p class="mt-1 text-sm text-muted">Ganti foto jika diperlukan.</p>
                    </div>
                </div>

                <div class="mt-5 rounded-2xl border border-border bg-cream p-4">
                    <p class="mb-3 text-sm font-bold text-dark">Foto Hewan Saat Ini</p>

                    <img id="current-image" src="https://placehold.co/600x400?text=PetCare"
                        alt="Foto hewan saat ini"
                        class="h-64 w-full rounded-xl object-cover md:w-96">

                    <p id="current-image-name" class="mt-3 text-xs text-muted">
                        Foto yang sedang digunakan.
                    </p>
                </div>

                <div class="mt-5">
                    <label for="image" class="mb-2 block text-sm font-bold text-dark">Ganti Foto (Opsional)</label>

                    <label for="image" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-border bg-cream px-6 py-9 text-center transition hover:border-primary hover:bg-secondary/50">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">📸</span>
                        <span class="mt-4 text-sm font-bold text-dark">Klik untuk memilih foto baru</span>
                        <span class="mt-2 text-xs text-muted">JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB</span>
                    </label>

                    <input id="image" name="image" type="file"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="hidden">

                    <p id="image-name" class="mt-3 text-sm text-muted">
                        Belum ada foto baru dipilih.
                    </p>

                    <div id="preview-container" class="mt-4 hidden rounded-2xl border border-border bg-soft p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-bold text-dark">Preview Foto Baru</p>
                            <button type="button" id="remove-image" class="text-xs font-bold text-red-600 hover:text-red-700">
                                Batalkan
                            </button>
                        </div>

                        <img id="image-preview" src="" alt="Preview foto baru"
                            class="h-64 w-full rounded-xl object-cover md:w-96">
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-border pt-6 sm:flex-row sm:justify-end">
                <a href="/admin/pets"
                    class="rounded-full border border-border px-8 py-3.5 text-center text-sm font-bold text-dark transition hover:bg-soft">
                    Batal
                </a>

                <button id="save-button" type="submit"
                    class="rounded-full bg-primary px-9 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60">
                    Simpan Perubahan →
                </button>
            </div>

        </form>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const petId = @json($petId);
    const API_URL = '/api';

    const form = document.getElementById('pet-form');
    const loading = document.getElementById('loading');
    const errorBox = document.getElementById('form-error');
    const successBox = document.getElementById('form-success');
    const saveButton = document.getElementById('save-button');

    const imageInput = document.getElementById('image');
    const imageName = document.getElementById('image-name');
    const previewContainer = document.getElementById('preview-container');
    const imagePreview = document.getElementById('image-preview');

    let previewUrl = null;

    const token = sessionStorage.getItem('petcare_token');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
        successBox.classList.add('hidden');
    }

    function showSuccess(message) {
        successBox.textContent = message;
        successBox.classList.remove('hidden');
        errorBox.classList.add('hidden');
    }

    function getData(result) {
        return result.data?.pet || result.data?.data || result.data || result.pet || result;
    }

    function getErrorMessage(result) {
        if (result.errors) {
            return Object.values(result.errors).flat().join(' ');
        }

        return result.message || 'Terjadi kesalahan. Silakan coba lagi.';
    }

    async function loadCategories(selectedId) {
        const response = await fetch(`${API_URL}/categories`, { headers });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(getErrorMessage(result));
        }

        let categories = result.data?.data || result.data || result.categories || [];

        if (!Array.isArray(categories)) {
            categories = categories.data || [];
        }

        const select = document.getElementById('category_id');
        select.innerHTML = '<option value="">Pilih kategori hewan</option>';

        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            option.selected = String(category.id) === String(selectedId);
            select.appendChild(option);
        });

        if (categories.length === 0) {
            throw new Error('Belum ada kategori hewan. Tambahkan kategori terlebih dahulu.');
        }
    }

    async function loadPet() {
        try {
            const response = await fetch(
                `${API_URL}/pets/${encodeURIComponent(petId)}`,
                { headers }
            );

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 401) {
                    sessionStorage.removeItem('petcare_token');
                    sessionStorage.removeItem('petcare_user');
                    window.location.href = '/login';
                    return;
                }

                if (response.status === 403) {
                    throw new Error('Kamu tidak memiliki akses untuk mengedit hewan.');
                }

                if (response.status === 404) {
                    throw new Error('Data hewan tidak ditemukan.');
                }

                throw new Error(getErrorMessage(result));
            }

            const pet = getData(result);

            if (!pet || !pet.id) {
                throw new Error('Data hewan tidak ditemukan.');
            }

            await loadCategories(pet.category_id || pet.category?.id);

            document.getElementById('name').value = pet.name || '';
            document.getElementById('breed').value = pet.breed || '';
            document.getElementById('species').value = pet.species || '';
            document.getElementById('age').value = pet.age ?? 0;
            document.getElementById('gender').value = pet.gender || 'male';
            document.getElementById('status').value = pet.status || 'available';
            document.getElementById('description').value = pet.description || '';

            const currentImage = document.getElementById('current-image');
            const imageUrl = pet.image_url || pet.image_path;

            if (imageUrl) {
                currentImage.src = imageUrl;
            }

            loading.classList.add('hidden');
            form.classList.remove('hidden');

        } catch (error) {
            loading.classList.add('hidden');
            showError(error.message);
        }
    }

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        imageInput.value = '';
        imageName.textContent = 'Belum ada foto baru dipilih.';
        imagePreview.src = '';
        previewContainer.classList.add('hidden');
    }

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];

        if (!file) {
            clearPreview();
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            showError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            clearPreview();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            showError('Ukuran foto maksimal 2 MB.');
            clearPreview();
            return;
        }

        errorBox.classList.add('hidden');

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        imagePreview.src = previewUrl;
        imageName.textContent = file.name;
        previewContainer.classList.remove('hidden');
    });

    document.getElementById('remove-image').addEventListener('click', clearPreview);

    form.addEventListener('submit', async event => {
        event.preventDefault();

        errorBox.classList.add('hidden');
        successBox.classList.add('hidden');

        const image = imageInput.files[0];

        if (image && image.size > 2 * 1024 * 1024) {
            showError('Ukuran foto maksimal 2 MB.');
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        const formData = new FormData(form);
        formData.append('_method', 'PUT');

        try {
            const response = await fetch(
                `${API_URL}/pets/${encodeURIComponent(petId)}`,
                {
                    method: 'POST',
                    headers,
                    body: formData
                }
            );

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 401) {
                    sessionStorage.removeItem('petcare_token');
                    sessionStorage.removeItem('petcare_user');
                    window.location.href = '/login';
                    return;
                }

                if (response.status === 403) {
                    throw new Error('Kamu tidak memiliki akses untuk mengubah data hewan.');
                }

                if (response.status === 404) {
                    throw new Error('Data hewan tidak ditemukan.');
                }

                throw new Error(getErrorMessage(result));
            }

            showSuccess('Data hewan berhasil diperbarui!');

            setTimeout(() => {
                window.location.href = '/admin/pets';
            }, 1200);

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan →';
        }
    });

    loadPet();
});
</script>
@endpush
