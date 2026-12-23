<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Pet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new \RuntimeException('Data contoh hanya untuk lingkungan local atau testing.');
        }
        $this->call(CategorySeeder::class);

        // Urutan kolom: nama, ras, usia dalam bulan, gender, status.
        $groups = [
            'Kucing' => ['Felis catus', [
                ['Kiko', 'Persia', 12, 'male', 'available'],
                ['Luna', 'Anggora', 8, 'female', 'available'],
                ['Simba', 'Maine Coon', 36, 'male', 'adopted'],
                ['Nala', 'Persia', 18, 'female', 'available'],
                ['Oyen', 'Domestik', 5, 'male', 'available'],
                ['Mimi', 'Siam', 24, 'female', 'adopted'],
                ['Bolu', 'Persia', 20, 'male', 'available'],
                ['Lili', 'Ragdoll', 7, 'female', 'available'],
                ['Leo', 'Bengal', 48, 'male', 'adopted'],
                ['Cici', 'British Shorthair', 3, 'female', 'available'],
            ]],
            'Anjing' => ['Canis lupus familiaris', [
                ['Max', 'Golden Retriever', 24, 'male', 'available'],
                ['Bella', 'Poodle', 14, 'female', 'available'],
                ['Rex', 'Beagle', 32, 'male', 'adopted'],
                ['Daisy', 'Labrador Retriever', 6, 'female', 'available'],
                ['Rocky', 'Husky', 21, 'male', 'available'],
                ['Ruby', 'Corgi', 40, 'female', 'adopted'],
                ['Benji', 'Pomeranian', 10, 'male', 'available'],
                ['Zoe', 'Shih Tzu', 4, 'female', 'available'],
                ['Bobby', 'Kintamani', 60, 'male', 'adopted'],
                ['Sasha', 'Beagle', 16, 'female', 'available'],
            ]],
            'Kelinci' => ['Oryctolagus cuniculus', [
                ['Taro', 'Holland Lop', 6, 'male', 'available'],
                ['Mochi', 'Rex', 9, 'female', 'available'],
                ['Bimo', 'Anggora', 18, 'male', 'adopted'],
                ['Pipi', 'Netherland Dwarf', 2, 'female', 'available'],
                ['Chiko', 'Lionhead', 12, 'male', 'available'],
                ['Kiki', 'Holland Lop', 15, 'female', 'adopted'],
                ['Panda', 'Dutch', 5, 'male', 'available'],
                ['Coco', 'Mini Rex', 8, 'female', 'available'],
                ['Snow', 'Flemish Giant', 30, 'male', 'adopted'],
                ['Moka', 'Lionhead', 11, 'female', 'available'],
            ]],
        ];

        $count = DB::transaction(function () use ($groups) {
            $created = 0;
            foreach ($groups as $categoryName => [$species, $rows]) {
                $category = Category::where('name', $categoryName)->lockForUpdate()->first();
                if (!$category) {
                    throw new \RuntimeException("Kategori {$categoryName} belum tersedia.");
                }

                foreach ($rows as [$name, $breed, $age, $gender, $status]) {
                    // Dukung penanda lama dan data yang deskripsinya sudah diedit.
                    $marker = "[PetCare-T8-{$name}]";
                    $exists = Pet::where('description', 'like', $marker . '%')
                        ->orWhere(function ($query) use ($category, $name, $species, $breed) {
                            $query->where('category_id', $category->id)
                                ->where('name', $name)
                                ->where('species', $species)
                                ->where('breed', $breed);
                        })->exists();

                    if ($exists) {
                        continue;
                    }
                    Pet::create([
                        'category_id' => $category->id,
                        'name' => $name,
                        'species' => $species,
                        'breed' => $breed,
                        'age' => $age,
                        'gender' => $gender,
                        'status' => $status,
                        'description' => "{$marker} {$categoryName} ras {$breed} untuk pengujian katalog.",
                        'image_path' => null,
                    ]);
                    $created++;
                }
            }
            return $created;
        });

        $this->command?->info("Hewan baru: {$count}. Sudah ada: " . (30 - $count));
    }
}
