<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task A | Dashboard</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Dropzone CSS -->
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <style>
        :root { --sidebar-width: 260px; --primary-color: #4f46e5; }
        body { background-color: #f3f4f6; overflow-x: hidden; }
        #sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            background: #1e1b4b; 
            color: white;
            transition: all 0.3s;
        }
        #content { 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            min-height: 100vh; 
        }
        .nav-link { color: #a5b4fc; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .nav-link i { margin-right: 10px; width: 20px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .dropzone { border: 2px dashed var(--primary-color); border-radius: 12px; background: #fff; }
    </style>
</head>
<body>
    <div id="sidebar">
        <div class="p-4 mb-3 border-bottom border-secondary text-center">
            <h4 class="fw-bold mb-0">HIPSTER <span class="text-primary">TASK A</span></h4>
        </div>
        <nav class="nav flex-column mt-4">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                <i class="fas fa-file-import"></i> Bulk Import
            </a>
            <a class="nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="{{ url('/gallery') }}">
                <i class="fas fa-images"></i> Product Gallery
            </a>
        </nav>
    </div>

    <div id="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    @yield('scripts')
</body>
</html>
