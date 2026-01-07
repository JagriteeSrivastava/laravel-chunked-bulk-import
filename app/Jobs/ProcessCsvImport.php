<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessCsvImport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $filePath;
    protected $jobId;

    public function __construct($filePath, $jobId)
    {
        $this->filePath = $filePath;
        $this->jobId = $jobId;
    }

    public function handle(): void
    {
        $path = \Illuminate\Support\Facades\Storage::path($this->filePath);
        if (!file_exists($path)) {
            // Fallback or retry? For now just log or fail.
            // In test with Storage::fake, Storage::path() gives the temp path.
        }
        $file = fopen($path, 'r');
        $header = fgetcsv($file);

        $batchSize = 1000;
        $rows = [];

        $stats = [
            'total' => 0,
            'imported' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
        ];

        $processedSkus = [];

        while (($data = fgetcsv($file)) !== false) {
            $stats['total']++;

            if (count($data) !== count($header)) {
                $stats['invalid']++;
                continue;
            }

            $row = array_combine($header, $data);
            $sku = trim($row['sku'] ?? '');

            if (empty($sku)) {
                $stats['invalid']++;
                continue;
            }

            if (isset($processedSkus[$sku])) {
                $stats['duplicates']++;
                // Still add to rows to ensure the last occurrence in CSV wins (upsert behavior)
                // but don't count towards imported/updated again
            } else {
                $processedSkus[$sku] = true;
            }

            $rows[] = [
                'sku' => $sku,
                'name' => $row['name'] ?? null,
                'price' => $row['price'] ?? null,
                'description' => $row['description'] ?? null,
                'image_from_csv' => $row['image'] ?? null,
                'updated_at' => now(),
            ];

            if (count($rows) >= $batchSize) {
                $this->processBatch($rows, $stats);
                $rows = [];
            }
        }

        if (!empty($rows)) {
            $this->processBatch($rows, $stats);
        }

        fclose($file);

        // Store results in Cache
        \Illuminate\Support\Facades\Cache::put('import_result_' . $this->jobId, $stats, 3600);
    }

    protected function processBatch($rows, &$stats)
    {
        $skus = array_column($rows, 'sku');
        // Find which SKUs already exist in DB
        $existingSkus = \App\Models\Product::whereIn('sku', $skus)->pluck('sku')->toArray();
        $existingSkusSet = array_flip($existingSkus);

        // Count new vs existing for unique SKUs in this batch
        $batchSeen = [];
        foreach ($skus as $sku) {
            if (isset($batchSeen[$sku])) continue;
            $batchSeen[$sku] = true;

            if (isset($existingSkusSet[$sku])) {
                $stats['updated']++;
            } else {
                $stats['imported']++;
            }
        }

        \App\Models\Product::upsert(
            $rows,
            ['sku'],
            ['name', 'price', 'description', 'image_from_csv', 'updated_at']
        );
    }
}
