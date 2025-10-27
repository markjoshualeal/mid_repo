@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 fw-bold">Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card glass-card products p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-box-seam fs-3 text-dark"></i>
                    <h5 class="card-title fw-bold fs-5 mb-0">Products</h5>
                </div>
                <p class="fs-3 fw-bold">{{ $totalProducts }}</p>
                <a href="{{ route('products.index') }}" class="stretched-link text-decoration-none small fw-semibold text-dark">See More →</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card glass-card orders p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-cart4 fs-3 text-dark"></i>
                    <h5 class="card-title fw-bold fs-5 mb-0">Orders Today</h5>
                </div>
                <p class="fs-3 fw-bold">{{ $todayOrders }}</p>
                <a href="{{ route('orders.index') }}" class="stretched-link text-decoration-none small fw-semibold text-dark">See More →</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card glass-card sales p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-cash-coin fs-3 text-dark"></i>
                    <h5 class="card-title fw-bold fs-5 mb-0">Sales Today</h5>
                </div>
                <p class="fs-3 fw-bold">₱{{ number_format($todaySales, 2) }}</p>
                <a href="{{ route('reports.index') }}" class="stretched-link text-decoration-none small fw-semibold text-dark">See More →</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card glass-card cancelled p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-x-circle fs-3 text-dark"></i>
                    <h5 class="card-title fw-bold fs-5 mb-0">Cancelled Orders</h5>
                </div>
                <p class="fs-3 fw-bold">{{ $cancelledToday }}</p>
                <a href="{{ route('orders.cancelled') }}" class="stretched-link text-decoration-none small fw-semibold text-dark">See More →</a>
            </div>
        </div>
    </div>
</div>

{{-- Hover effect fix for cards --}}
<style>
    .hover-card {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        border: none;
        border-radius: 16px;
    }
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }
    .card-body ul .list-group-item {
        border: none;
        background: rgba(255,255,255,0.9);
        border-radius: 6px;
        margin-bottom: 6px;
    }
</style>
@endsection
