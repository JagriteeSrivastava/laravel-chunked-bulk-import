<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Jobs\ProcessCsvImport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

class ProductUpsertTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_upserts_products_correctly()
    {
        // 1. Arrange: Create a product that will be updated
        Product::create([
            'sku' => 'SKU001',
            'name' => 'Old Name',
            'price' => 10.00
        ]);

        // 2. Mock CSV data with one update and one new record
        Storage::fake('local');
        $csvContent = "sku,name,description,price\n";
        $csvContent .= "SKU001,New Name,Description Update,20.00\n"; // Update
        $csvContent .= "SKU002,Inserted,New Insert,30.00\n";          // Insert

        $path = 'temp/test_import.csv';
        Storage::disk('local')->put($path, $csvContent);

        // 3. Act: Process the import
        $job = new ProcessCsvImport($path, 'test-job-id');
        $job->handle();

        // 4. Assert
        $this->assertDatabaseHas('products', [
            'sku' => 'SKU001',
            'name' => 'New Name',
            'price' => 20.00
        ]);

        $this->assertDatabaseHas('products', [
            'sku' => 'SKU002',
            'name' => 'Inserted'
        ]);

        $this->assertEquals(2, Product::count());
    }
}
