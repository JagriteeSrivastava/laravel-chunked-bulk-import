<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function show()
    {
        $recentUploads = \App\Models\Upload::latest()->take(10)->get();
        return view('import', compact('recentUploads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('csv_file')->store('imports');

        $jobId = Str::uuid();

        // Initialize stats to avoid undefined in UI
        $stats = [
            'total' => 0,
            'imported' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
        ];
        \Illuminate\Support\Facades\Cache::put('import_result_' . $jobId, $stats, 3600);

        \App\Jobs\ProcessCsvImport::dispatch($path, $jobId);

        return back()->with('success', 'Import started! Job ID: ' . $jobId);
    }

    public function gallery()
    {
        $products = Product::with('primaryImage')->latest()->paginate(12);
        return view('products', compact('products'));
    }

    public function status($jobId)
    {
        $result = \Illuminate\Support\Facades\Cache::get('import_result_' . $jobId);
        return response()->json($result);
    }
}
