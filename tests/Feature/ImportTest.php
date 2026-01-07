<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ImportTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_upload_route_dispatches_job()
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Bus::fake();

        $content = "sku,name,price\nTSK1,Test Product,10.50";
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('test.csv', $content);

        $response = $this->post(route('import.store'), [
            'csv_file' => $file
        ]);

        $response->assertSessionHas('success');
        \Illuminate\Support\Facades\Bus::assertDispatched(\App\Jobs\ProcessCsvImport::class);
    }

    public function test_job_logic_upserts_products()
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $csvContent = "sku,name,price\nPROD1,Product One,100\nPROD2,Product Two,200";
        $path = 'imports/test_job.csv';
        \Illuminate\Support\Facades\Storage::put($path, $csvContent);

        $job = new \App\Jobs\ProcessCsvImport($path, 'test_job_id');
        $job->handle();

        $this->assertDatabaseHas('products', ['sku' => 'PROD1', 'name' => 'Product One']);
        $this->assertDatabaseHas('products', ['sku' => 'PROD2', 'price' => 200]);

        // Test Update
        $csvContentUpdate = "sku,name,price\nPROD1,Product One Updated,150";
        \Illuminate\Support\Facades\Storage::put($path, $csvContentUpdate);
        $job->handle();

        $this->assertDatabaseHas('products', ['sku' => 'PROD1', 'name' => 'Product One Updated', 'price' => 150]);
        $this->assertDatabaseCount('products', 2); // Should not increase count
    }
}
