<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BannerSeeder extends Seeder
{
    /** Adds a starter banner only when none exist, so admin changes are never overwritten. */
    public function run(): void
    {
        if (Banner::exists()) {
            return;
        }

        $path = 'banners/hospital-building.jpg';
        Storage::disk('public')->put($path, file_get_contents(public_path(config('hospital.building_photo'))));

        Banner::create([
            'image' => $path,
            'image_position' => 'center',
            'title' => config('hospital.name'),
            'badge_text' => 'Your Health.',
            'badge_highlight' => 'Our Commitment.',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
