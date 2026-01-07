@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h4 class="mb-0">Bulk Import Products</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="form-label">Step 1: Upload CSV</label>
                <input type="file" name="csv_file" class="form-control" required accept=".csv">
                <div class="form-text">Expected columns: sku, name, description, price</div>
            </div>

            <button type="submit" class="btn btn-primary">Import CSV</button>
        </form>

        <hr class="my-5">

        <h4 class="mb-3">Import Results</h4>
        <div id="import-results" style="display: none;">
            <div class="row text-center mb-4">
                <div class="col-md-2 border-end">
                    <div class="h3 fw-bold mb-0" id="stat-total">0</div>
                    <small class="text-muted">Total Rows</small>
                </div>
                <div class="col-md-2 border-end">
                    <div class="h3 fw-bold mb-0 text-success" id="stat-imported">0</div>
                    <small class="text-muted">Imported</small>
                </div>
                <div class="col-md-2 border-end">
                    <div class="h3 fw-bold mb-0 text-primary" id="stat-updated">0</div>
                    <small class="text-muted">Updated</small>
                </div>
                <div class="col-md-3 border-end">
                    <div class="h3 fw-bold mb-0 text-warning" id="stat-duplicates">0</div>
                    <small class="text-muted">Duplicates in CSV</small>
                </div>
                <div class="col-md-3">
                    <div class="h3 fw-bold mb-0 text-danger" id="stat-invalid">0</div>
                    <small class="text-muted">Invalid Rows</small>
                </div>
            </div>
            <div class="alert alert-info py-2" id="import-status-text">
                Import is processing...
            </div>
        </div>

        <h4 class="mb-3">Step 2: Upload Images</h4>
        <form action="{{ route('upload.store') }}" class="dropzone mb-5" id="image-dropzone">
            @csrf
        </form>

        <div class="mt-5">
            <h4 class="mb-3">Image Upload Results</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                    <thead class="bg-light">
                        <tr>
                            <th>File</th>
                            <th>Status</th>
                            <th>Matched SKU</th>
                            <th>Variants</th>
                            <th>Uploaded</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUploads as $upload)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $upload->original_name }}</div>
                            </td>
                            <td>
                                @if($upload->status === 'completed')
                                    <span class="badge bg-success">Success</span>
                                @elseif($upload->status === 'processing')
                                    <span class="badge bg-warning text-dark">Processing</span>
                                @elseif($upload->status === 'failed' || $upload->status === 'checksum_mismatch')
                                    <span class="badge bg-danger">Error: {{ $upload->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $upload->status }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ pathinfo($upload->original_name, PATHINFO_FILENAME) }}</span>
                            </td>
                            <td>
                                @if($upload->status === 'completed' && is_array($upload->variants))
                                    <div class="d-flex gap-1">
                                        @foreach($upload->variants as $size => $path)
                                            <a href="{{ Storage::url($path) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0" style="font-size: 0.7rem;">{{ $size }}</a>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $upload->created_at->diffForHumans() }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No recent image uploads found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    @if(session('success') && str_contains(session('success'), 'Job ID:'))
        const jobId = "{{ explode('Job ID: ', session('success'))[1] ?? '' }}";
        if (jobId) {
            document.getElementById('import-results').style.display = 'block';
            pollStatus(jobId);
        }
    @endif

    function pollStatus(id) {
        const interval = setInterval(async () => {
            try {
                const response = await fetch(`/import/status/${id}`);
                if (!response.ok) return;
                const data = await response.json();
                
                if (data && typeof data === 'object') {
                    document.getElementById('stat-total').innerText = data.total ?? 0;
                    document.getElementById('stat-imported').innerText = data.imported ?? 0;
                    document.getElementById('stat-updated').innerText = data.updated ?? 0;
                    document.getElementById('stat-invalid').innerText = data.invalid ?? 0;
                    document.getElementById('stat-duplicates').innerText = data.duplicates ?? 0;

                    if (data.total > 0 && (data.imported + data.updated + data.invalid + data.duplicates) >= data.total) {
                        document.getElementById('import-status-text').innerText = "Import completed successfully!";
                        document.getElementById('import-status-text').className = "alert alert-success py-2";
                        // clearInterval(interval); // Keep polling or stop? Usually stop.
                    } else {
                        document.getElementById('import-status-text').innerText = "Processing rows... (" + (data.imported + data.updated + data.invalid + data.duplicates) + "/" + data.total + ")";
                    }
                }
            } catch (e) {
                console.error("Polling error", e);
            }
        }, 1000);
    }

    Dropzone.options.imageDropzone = {
        paramName: "file",
        chunking: true,
        forceChunking: true,
        url: "{{ route('upload.store') }}",
        maxFilesize: 10, // MB
        chunkSize: 1000000, // 1MB
        retryChunks: true,
        retryChunksLimit: 3,
        acceptedFiles: 'image/*',
        init: function() {
            this.on("success", function(file, response) {
                console.log("Uploaded successfully", response);
                // Refresh to show in results table
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            });
        }
    };
</script>
@endsection