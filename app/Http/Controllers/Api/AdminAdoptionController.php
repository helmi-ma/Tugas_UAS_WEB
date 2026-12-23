<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAdoptionController extends Controller
{
    private const RELATIONS = ['user:id,name,email', 'pet.category'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected',
            'pet_id' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $query = AdoptionApplication::with(self::RELATIONS);
        foreach (['status', 'pet_id'] as $key) {
            if (isset($filters[$key])) {
                $query->where($key, $filters[$key]);
            }
        }

        $page = $query->latest()->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 10)->withQueryString();

        return response()->json([
            'message' => 'Daftar pengajuan berhasil diambil',
            'data' => $page->items(),
            'pagination' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'from' => $page->firstItem(),
                'to' => $page->lastItem(),
                'next_page_url' => $page->nextPageUrl(),
                'prev_page_url' => $page->previousPageUrl(),
            ],
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'message' => 'Detail pengajuan berhasil diambil',
            'data' => AdoptionApplication::with(self::RELATIONS)->findOrFail($id),
        ]);
    }

    public function approve($id)
    {
        return $this->decide($id, true);
    }

    public function reject($id)
    {
        return $this->decide($id, false);
    }

    private function decide($id, bool $approve)
    {
        $petId = AdoptionApplication::findOrFail($id)->pet_id;

        return DB::transaction(function () use ($id, $petId, $approve) {
            // Urutan kunci sama dengan pengajuan adopter di Tahap 9.
            $pet = Pet::whereKey($petId)->lockForUpdate()->firstOrFail();
            $application = AdoptionApplication::whereKey($id)
                ->where('pet_id', $pet->id)->lockForUpdate()->firstOrFail();

            if ($application->status !== 'pending') {
                return response()->json(['message' => 'Pengajuan sudah diputuskan'], 409);
            }

            $rejected = 0;
            if ($approve) {
                $alreadyApproved = AdoptionApplication::where('pet_id', $pet->id)
                    ->where('status', 'approved')->exists();

                if ($pet->status !== 'available' || $alreadyApproved) {
                    return response()->json(['message' => 'Hewan sudah diadopsi'], 409);
                }

                $pet->update(['status' => 'adopted']);
                $rejected = AdoptionApplication::where('pet_id', $pet->id)
                    ->where('id', '<>', $application->id)
                    ->where('status', 'pending')
                    ->update(['status' => 'rejected']);
            }

            $application->update(['status' => $approve ? 'approved' : 'rejected']);

            return response()->json([
                'message' => $approve ? 'Pengajuan disetujui' : 'Pengajuan ditolak',
                'data' => $application->load(self::RELATIONS),
                'auto_rejected_count' => $rejected,
            ]);
        }, 3);
    }
}
