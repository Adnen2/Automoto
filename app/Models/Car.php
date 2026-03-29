<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['brand_id', 'name', 'slug', 'year', 'fuel', 'power', 'price', 'consumption', 'description', 'image', 'is_new', 'is_published'];

    protected $appends = ['image_url'];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return $this->fallbackImageDataUri();
        }

        if (Str::startsWith($this->image, ['http://', 'https://', 'data:image'])) {
            return $this->image;
        }

        return asset('storage/'.$this->image);
    }

    private function fallbackImageDataUri(): string
    {
        $brand = e($this->brand?->name ?? 'AutoMoto');
        $name = e($this->name);

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0f172a" />
      <stop offset="55%" stop-color="#1d4ed8" />
      <stop offset="100%" stop-color="#38bdf8" />
    </linearGradient>
  </defs>
  <rect width="1200" height="800" fill="url(#bg)" />
  <circle cx="950" cy="120" r="180" fill="rgba(255,255,255,0.10)" />
  <circle cx="240" cy="680" r="220" fill="rgba(245,158,11,0.20)" />
  <text x="80" y="170" fill="#ffffff" font-family="Arial, sans-serif" font-size="60" font-weight="700">{$brand}</text>
  <text x="80" y="250" fill="#bfdbfe" font-family="Arial, sans-serif" font-size="92" font-weight="800">{$name}</text>
  <path d="M232 508h102l64-112h356l112 24 80 88h40c18 0 32 14 32 32v36H968c0-41-33-74-74-74s-74 33-74 74H482c0-41-33-74-74-74s-74 33-74 74H232v-68Z" fill="rgba(255,255,255,0.96)"/>
  <circle cx="408" cy="576" r="58" fill="#0f172a"/>
  <circle cx="894" cy="576" r="58" fill="#0f172a"/>
  <circle cx="408" cy="576" r="28" fill="#94a3b8"/>
  <circle cx="894" cy="576" r="28" fill="#94a3b8"/>
</svg>
SVG;

        return 'data:image/svg+xml;charset=UTF-8,'.rawurlencode($svg);
    }
}
