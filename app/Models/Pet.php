<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'species',
        'breed',
        'age',
        'gender',
        'description',
        'image_path',
        'status',
    ];

    protected $appends = [
        'image_url',
    ];

    // Relasi dengan kategori
    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'category_id' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi dengan pengajuan adopsi
    public function adoptionApplications()
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    // Menghasilkan URL foto hewan
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') ||
            str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return asset('storage/' . $this->image_path);
    }

}
