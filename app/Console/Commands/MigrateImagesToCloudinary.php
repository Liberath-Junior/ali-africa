<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\CloudinaryImageService;
use Illuminate\Console\Command;
use Throwable;

class MigrateImagesToCloudinary extends Command
{
    protected $signature = 'images:migrate-cloudinary';

    protected $description = 'Migrate existing product and editorial images to Cloudinary';

    public function handle(CloudinaryImageService $cloudinary): int
    {
        $failures = 0;

        $this->info('Starting product image migration...');

        $products = Product::whereNotNull('image')->get();

        foreach ($products as $product) {
            try {
                // Skip images already hosted on Cloudinary.
                if (str_contains($product->image, 'res.cloudinary.com')) {
                    $this->line("Skipped: {$product->name}");
                    continue;
                }

                $relativePath = ltrim($product->image, '/');

                $filePath = storage_path(
                    'app/public/' . $relativePath
                );

                if (!file_exists($filePath)) {
                    $this->error(
                        "Missing local image for {$product->name}: {$relativePath}"
                    );

                    $failures++;
                    continue;
                }

                $publicId = 'ali-africa/products/' .
                    pathinfo($relativePath, PATHINFO_FILENAME);

                $url = $cloudinary->upload($filePath, $publicId);

                $product->update([
                    'image' => $url,
                ]);

                $this->info("Uploaded: {$product->name}");
            } catch (Throwable $e) {
                $this->error(
                    "Failed: {$product->name} - {$e->getMessage()}"
                );

                $failures++;
            }
        }

        $this->newLine();
        $this->info('Starting editorial image migration...');

        $editorialImages = [
            'hero-spirits.jpg',
            'wine-feature.jpg',
            'bottle-detail.jpg',
        ];

        foreach ($editorialImages as $filename) {
            try {
                $filePath = storage_path(
                    'app/public/images/editorial/' . $filename
                );

                if (!file_exists($filePath)) {
                    $this->error("Missing editorial image: {$filename}");
                    $failures++;
                    continue;
                }

                $publicId = 'ali-africa/editorial/' .
                    pathinfo($filename, PATHINFO_FILENAME);

                $url = $cloudinary->upload($filePath, $publicId);

                $this->info("Uploaded: {$filename}");
                $this->line($url);
            } catch (Throwable $e) {
                $this->error(
                    "Failed: {$filename} - {$e->getMessage()}"
                );

                $failures++;
            }
        }

        $this->newLine();

        if ($failures > 0) {
            $this->warn("Migration finished with {$failures} failure(s).");
            return self::FAILURE;
        }

        $this->info('All image migrations completed successfully.');

        return self::SUCCESS;
    }
}
