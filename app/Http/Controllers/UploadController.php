<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Jobs\ProcessImageUpload;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file',
                'dzuuid' => 'required',
                'dzchunkindex' => 'required|integer',
                'dztotalchunkcount' => 'required|integer',
            ]);

            $file = $request->file('file');

            // Capture metadata BEFORE moving the file
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();

            $uuid = $request->input('dzuuid');
            $chunkIndex = $request->input('dzchunkindex');
            $totalChunks = $request->input('dztotalchunkcount');

            $tempPath = storage_path('app/chunks/' . $uuid);
            if (!file_exists($tempPath)) {
                if (!mkdir($tempPath, 0777, true)) {
                    return response()->json(['error' => 'Failed to create chunks directory'], 500);
                }
            }

            // Move the chunk to temp directory
            $file->move($tempPath, (string)$chunkIndex);

            // Check if all chunks uploaded
            $files = array_diff(scandir($tempPath), ['.', '..']);
            if (count($files) >= $totalChunks) {
                return $this->mergeChunks($uuid, $totalChunks, $originalName, $mimeType);
            }

            return response()->json(['status' => 'chunk_uploaded']);
        } catch (\Exception $e) {
            Log::error('Upload error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function mergeChunks($uuid, $totalChunks, $originalName, $mimeType)
    {
        $tempPath = storage_path('app/chunks/' . $uuid);
        $finalPath = 'uploads/' . Str::random(40) . '_' . $originalName;
        $fullFinalPath = storage_path('app/' . $finalPath);

        // Make sure uploads dir exists
        if (!file_exists(dirname($fullFinalPath))) {
            mkdir(dirname($fullFinalPath), 0777, true);
        }

        $out = fopen($fullFinalPath, 'wb');

        for ($i = 0; $i < $totalChunks; $i++) {
            $in = fopen($tempPath . '/' . $i, 'rb');
            stream_copy_to_stream($in, $out);
            fclose($in);
            unlink($tempPath . '/' . $i);
        }
        fclose($out);
        rmdir($tempPath);

        // Create Upload Record
        $upload = Upload::create([
            'session_id' => $uuid,
            'filename' => basename($finalPath),
            'original_name' => $originalName,
            'path' => $finalPath,
            'mime_type' => $mimeType,
            'status' => 'processing',
            'total_chunks' => $totalChunks,
            'uploaded_chunks' => $totalChunks,
        ]);

        // Dispatch Job
        ProcessImageUpload::dispatch($upload);

        return response()->json(['status' => 'completed', 'upload_id' => $upload->id]);
    }
}
