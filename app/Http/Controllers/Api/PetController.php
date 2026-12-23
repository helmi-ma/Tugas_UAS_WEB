<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PetController extends Controller
{
    // Katalog, pencarian, filter, sorting dan pagination hewan
    public function index(Request $request)
    {
        // Validasi parameter
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'gender' => 'nullable|in:male,female',
            'status' => 'nullable|in:available,adopted',
            'min_age' => 'nullable|integer|min:0',
            'max_age' => [
                'nullable',
                'integer',
                'min:0',
                ...($request->filled('min_age') ? ['gte:min_age'] : [])
            ],
            'sort_by' => 'nullable|in:name,age,created_at',
            'sort_order' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1'
        ]);

        // Mengambil data hewan beserta kategori
        $query = Pet::with('category');

        // Pencarian berdasarkan nama, spesies dan ras
        if ($request->filled('search')) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('species', 'like', '%' . $search . '%')
                    ->orWhere('breed', 'like', '%' . $search . '%');
            });
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $validated['category_id']);
        }

        // Filter jenis kelamin
        if ($request->filled('gender')) {
            $query->where('gender', $validated['gender']);
        }

        // Filter status adopsi
        if ($request->filled('status')) {
            $query->where('status', $validated['status']);
        }

        // Filter usia minimum
        if ($request->filled('min_age')) {
            $query->where('age', '>=', $validated['min_age']);
        }

        // Filter usia maksimum
        if ($request->filled('max_age')) {
            $query->where('age', '<=', $validated['max_age']);
        }

        // Pengurutan data
        $sortBy = $validated['sort_by'] ?? 'created_at';
        $sortOrder = $validated['sort_order'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder)
            ->orderBy('id', $sortOrder);

        // Pagination
        $perPage = $validated['per_page'] ?? 10;

        $pets = $query->paginate($perPage)
            ->withQueryString();

        // Response JSON
        return response()->json([
            'message' => 'Daftar hewan berhasil diambil',
            'data' => $pets->items(),
            'pagination' => [
                'current_page' => $pets->currentPage(),
                'last_page' => $pets->lastPage(),
                'per_page' => $pets->perPage(),
                'total' => $pets->total(),
                'from' => $pets->firstItem(),
                'to' => $pets->lastItem(),
                'next_page_url' => $pets->nextPageUrl(),
                'prev_page_url' => $pets->previousPageUrl()
            ]
        ], 200);
    }

    private function validatedPet(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'required|integer|min:0|max:4294967295',
            'gender' => 'required|in:male,female',
            'description' => 'nullable|string|max:5000',
            'status' => $creating ? 'sometimes|in:available' : 'sometimes|in:available,adopted',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_path' => 'missing',
        ]);

        unset($data['image']);
        return $data;
    }

    // File hanya disimpan satu kali, walaupun transaksi database perlu diulang.
    private function savePhoto(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('pets', 'public');
        abort_unless($path, 500, 'Foto gagal disimpan');
        return $path;
    }

    // Jangan menghapus file di luar folder hewan atau yang masih dirujuk.
    private function removeUnusedPhoto(?string $path): void
    {
        if (!$path) {
            return;
        }

        try {
            if (!preg_match('~^pets/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)$~iD', $path)) {
                Log::warning('Lokasi foto perlu diperiksa manual', ['path' => $path]);
                return;
            }
            if (Pet::where('image_path', $path)->exists()) {
                return;
            }
            if (!Storage::disk('public')->delete($path)) {
                Log::warning('Pembersihan foto gagal', ['path' => $path]);
            }
        } catch (Throwable $error) {
            Log::warning('Periksa ulang foto hewan', [
                'path' => $path,
                'exception' => get_class($error),
            ]);
        }
    }

    private function checkCategory(int $categoryId): void
    {
        if (!Category::whereKey($categoryId)->sharedLock()->first()) {
            throw ValidationException::withMessages(['category_id' => 'Kategori sudah tidak tersedia.']);
        }
    }

    public function store(Request $request)
    {
        $data = $this->validatedPet($request, true);
        $data['status'] = 'available';
        $data['image_path'] = $this->savePhoto($request);
        try {
            $pet = DB::transaction(function () use ($data) {
                $this->checkCategory($data['category_id']);
                return Pet::create($data);
            }, 3);
        } catch (Throwable $error) {
            $this->removeUnusedPhoto($data['image_path']);
            throw $error;
        }

        return response()->json([
            'message' => 'Hewan berhasil ditambahkan',
            'data' => $pet->load('category'),
        ], 201);
    }

    public function show(Pet $pet)
    {
        return response()->json([
            'message' => 'Detail hewan berhasil diambil',
            'data' => $pet->load('category'),
        ]);
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $this->validatedPet($request, false);
        $photo = $this->savePhoto($request);
        try {
            [$current, $previous] = DB::transaction(function () use ($pet, $data, $photo) {
                $this->checkCategory($data['category_id']);
                $locked = Pet::whereKey($pet->id)->lockForUpdate()->firstOrFail();
                if (isset($data['status']) && $data['status'] !== $locked->status) {
                    return [null, null];
                }

                unset($data['status']);
                $old = $locked->image_path;
                if ($photo) {
                    $data['image_path'] = $photo;
                }
                $locked->update($data);
                return [$locked, $old];
            }, 3);
        } catch (Throwable $error) {
            $this->removeUnusedPhoto($photo);
            throw $error;
        }

        if (!$current) {
            $this->removeUnusedPhoto($photo);
            return response()->json([
                'message' => 'Perubahan status harus melalui keputusan adopsi',
            ], 409);
        }
        if ($photo) {
            $this->removeUnusedPhoto($previous);
        }

        return response()->json([
            'message' => 'Data hewan berhasil diperbarui',
            'data' => $current->load('category'),
        ]);
    }

    public function destroy(Pet $pet)
    {
        [$deleted, $previous] = DB::transaction(function () use ($pet) {
            $current = Pet::whereKey($pet->id)->lockForUpdate()->firstOrFail();
            if ($current->adoptionApplications()->exists()) {
                return [false, null];
            }
            $path = $current->image_path;
            return [$current->delete(), $path];
        }, 3);

        if (!$deleted) {
            return response()->json([
                'message' => 'Hewan tidak dapat dihapus karena memiliki riwayat pengajuan adopsi',
            ], 409);
        }

        $this->removeUnusedPhoto($previous);
        return response()->json(['message' => 'Hewan berhasil dihapus']);
    }
}
