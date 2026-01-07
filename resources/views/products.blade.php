@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Product Catalog</h2>
            <p class="text-muted mb-0">Browse and manage your imported inventory.</p>
        </div>
        <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
            <i class="fas fa-plus me-2"></i> Import New
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm product-card overflow-hidden">
                    <div class="position-relative">
                        @if($product->primary_image)
                            <img src="{{ Storage::url($product->primary_image) }}" class="card-img-top" alt="{{ $product->name }}"
                                style="height: 220px; object-fit: cover;">
                        @else
                            <div class="position-relative">
                                <img src="{{ asset('images/placeholder.svg') }}" class="card-img-top opacity-75" alt="Placeholder"
                                    style="height: 220px; object-fit: cover;">
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 p-2">
                            <span class="badge bg-white text-dark shadow-sm rounded-pill px-3 py-2 fw-bold">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">
                                {{ $product->sku }}
                            </span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $product->name }}</h5>
                        <p class="card-text text-secondary mb-0 small text-truncate-3">
                            {{ $product->description }}
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0 d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="far fa-clock me-1"></i>
                            {{ $product->updated_at->diffForHumans() }}</small>
                        <button class="btn btn-link p-0 text-primary fw-semibold text-decoration-none">
                            View <i class="fas fa-chevron-right ms-1 small"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="bg-white p-5 rounded-4 shadow-sm border">
                    <i class="fas fa-box-open fa-4x text-muted mb-4 opacity-50"></i>
                    <h4 class="text-dark">Inventory is empty</h4>
                    <p class="text-muted mb-4">Start by importing your CSV data to see products here.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-5 py-2">Go to Import</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center pagination-wrapper">
        {{ $products->links() }}
    </div>

    <style>
        .product-card {
            transition: all 0.3s cubic-bezier(.25, .8, .25, 1);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .text-truncate-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bg-primary-subtle {
            background-color: #eef2ff !important;
        }

        .text-primary {
            color: #4f46e5 !important;
        }

        .border-primary-subtle {
            border-color: #c7d2fe !important;
        }

        /* Premium Pagination Styling */
        .pagination-wrapper .pagination {
            gap: 8px;
        }

        .pagination-wrapper .page-item .page-link {
            border: none;
            border-radius: 12px;
            padding: 10px 18px;
            color: #4b5563;
            font-weight: 500;
            background-color: #f3f4f6;
            transition: all 0.2s;
        }

        .pagination-wrapper .page-item.active .page-link {
            background-color: #4f46e5;
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .pagination-wrapper .page-item .page-link:hover:not(.active) {
            background-color: #e5e7eb;
            color: #1f2937;
        }

        .pagination-wrapper .page-item.disabled .page-link {
            background-color: transparent;
            color: #9ca3af;
        }
    </style>
@endsection