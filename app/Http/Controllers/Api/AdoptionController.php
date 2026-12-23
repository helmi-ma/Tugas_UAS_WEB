<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdoptionController extends Controller
{
    // Mengajukan adopsi hewan
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'pet_id' => 'required|integer|exists:pets,id',
            'reason' => 'required|string|min:10|max:1000',
            'user_id' => 'missing',
            'status' => 'missing'
        ]);

        // Mengambil pengguna yang sedang login
        $user = $request->user();

        return DB::transaction(function () use ($validated, $user) {

            // Mengambil dan mengunci data hewan
            $pet = Pet::where('id', $validated['pet_id'])
                      ->lockForUpdate()
                      ->firstOrFail();

            // Memastikan hewan masih tersedia
            if ($pet->status !== 'available') {
                return response()->json([
                    'message' => 'Hewan sudah tidak tersedia untuk diadopsi'
                ], 409);
            }

            // Memeriksa pengajuan aktif yang sama
            $existingApplication = AdoptionApplication::where(
                    'user_id', $user->id
                )
                ->where('pet_id', $pet->id)
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($existingApplication) {
                return response()->json([
                    'message' => 'Anda sudah mengajukan adopsi untuk hewan ini'
                ], 409);
            }

            // Menyimpan pengajuan adopsi
            $adoption = AdoptionApplication::create([
                'user_id' => $user->id,
                'pet_id' => $pet->id,
                'reason' => $validated['reason'],
                'status' => 'pending'
            ]);

            return response()->json([
                'message' => 'Pengajuan adopsi berhasil dikirim',
                'data' => $adoption->load('pet.category')
            ], 201);
        });
    }

    // Menampilkan riwayat adopsi pengguna
    public function myAdoptions(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1'
        ]);

        // Hanya mengambil pengajuan milik pengguna login
        $query = AdoptionApplication::with('pet.category')
            ->where('user_id', $request->user()->id);

        // Filter status pengajuan
        if ($request->filled('status')) {
            $query->where('status', $validated['status']);
        }

        // Mengurutkan pengajuan terbaru
        $query->orderBy('created_at', 'desc')
              ->orderBy('id', 'desc');

        // Pagination
        $perPage = $validated['per_page'] ?? 10;

        $adoptions = $query->paginate($perPage)
                           ->withQueryString();

        return response()->json([
            'message' => 'Riwayat adopsi berhasil diambil',
            'data' => $adoptions->items(),
            'pagination' => [
                'current_page' => $adoptions->currentPage(),
                'last_page' => $adoptions->lastPage(),
                'per_page' => $adoptions->perPage(),
                'total' => $adoptions->total(),
                'from' => $adoptions->firstItem(),
                'to' => $adoptions->lastItem(),
                'next_page_url' => $adoptions->nextPageUrl(),
                'prev_page_url' => $adoptions->previousPageUrl()
            ]
        ], 200);
    }

    // Menampilkan detail pengajuan milik pengguna
    public function show(Request $request, $id)
    {
        $adoption = AdoptionApplication::with('pet.category')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$adoption) {
            return response()->json([
                'message' => 'Pengajuan adopsi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail pengajuan adopsi berhasil diambil',
            'data' => $adoption
        ], 200);
    }
}