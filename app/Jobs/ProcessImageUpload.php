<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessImageUpload implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $upload;

    public function __construct(\App\Models\Upload $upload)
    {
        $this->upload = $upload;
    }

    public function handle(): void
    {
        $path = storage_path('app/' . $this->upload->path);

        if (!file_exists($path)) {
            $this->upload->update(['status' => 'failed']);
            return;
        }

        if ($this->upload->checksum) {
            $calculated = md5_file($path);
            if ($calculated !== $this->upload->checksum) {
                $this->upload->update(['status' => 'checksum_mismatch']);
                return;
            }
        }

        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $image = $manager->read($path);

        $variants = [];
        $sizes = [256, 512, 1024];

        foreach ($sizes as $size) {
            $variantPath = 'uploads/variants/' . $size . '_' . $this->upload->filename;
            $fullVariantPath = storage_path('app/public/' . $variantPath);

            if (!file_exists(dirname($fullVariantPath))) {
                mkdir(dirname($fullVariantPath), 0777, true);
            }

            // Resize respecting aspect ratio
            $image->scale(width: $size);
            $image->save($fullVariantPath);

            $variants[$size] = $variantPath;
        }

        $this->upload->update([
            'status' => 'completed',
            'variants' => $variants
        ]);


        // Link to product by matching filename (excluding extension) to SKU OR image_from_csv
        $filename = $this->upload->original_name;
        $skuCandidate = pathinfo($filename, PATHINFO_FILENAME);

        $product = \App\Models\Product::where('sku', $skuCandidate)
            ->orWhere('image_from_csv', $filename)
            ->orWhere('image_from_csv', $skuCandidate)
            ->first();

        if ($product) {
            $isPrimary = !$product->primaryImage()->exists();

            \App\Models\ProductImage::updateOrCreate([
                'product_id' => $product->id,
                'upload_id' => $this->upload->id,
            ], [
                'path_original' => $this->upload->path,
                'path_256' => $variants[256] ?? null,
                'path_512' => $variants[512] ?? null,
                'path_1024' => $variants[1024] ?? null,
                'is_primary' => $isPrimary
            ]);

            if ($isPrimary) {
                $product->update(['primary_image' => $variants[512] ?? null]);
            }
        }
    }
}
