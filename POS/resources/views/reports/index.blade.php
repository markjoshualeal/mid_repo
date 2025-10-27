@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-3">Reports</h2>

<form method="GET" action="{{ route('reports.index') }}" class="mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-auto">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-auto">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success">Filter</button>
        </div>
    </div>
</form>

<div class="mb-3">
    <p><strong>Total Sales:</strong> ₱{{ number_format($totalSales, 2) }}</p>
    <p><strong>Total Orders:</strong> {{ $totalOrders }}</p>
</div>

<table class="table table-modern">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total (₱)</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->customer_name ?? 'N/A' }}</td>
            <td>{{ number_format($order->total, 2) }}</td>
            <td>
                @if($order->status === 'cancelled')
                    <span class="badge bg-danger">Cancelled</span>
                @else
                    <span class="badge bg-success">Active</span>
                @endif
            </td>
            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">No records found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
