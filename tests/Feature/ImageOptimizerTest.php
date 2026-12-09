<?php

namespace Tests\Feature;

use App\Services\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizerTest extends TestCase
{
    public function test_can_convert_uploaded_image_to_webp(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.jpg', 600, 400);

        $path = ImageOptimizer::storeAsWebp($file, 'students/photos', 'public');

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);
        
        $contents = Storage::disk('public')->get($path);
        $this->assertNotEmpty($contents);
        
        // WebP signature check: starts with RIFF and has WEBP
        $this->assertStringStartsWith('RIFF', $contents);
        $this->assertStringContainsString('WEBP', $contents);
    }

    public function test_can_convert_png_with_resizing(): void
    {
        Storage::fake('public');

        // 2000px wide image should resize to max 1200px
        $file = UploadedFile::fake()->image('large.png', 2000, 1000);

        $path = ImageOptimizer::storeAsWebp($file, 'students/photos', 'public', 80, 1200);

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);
    }
}
