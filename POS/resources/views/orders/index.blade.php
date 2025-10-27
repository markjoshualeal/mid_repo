@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Orders</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-success">+ New Order</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-modern">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total (₱)</th>
            <th>Status</th>
            <th>Date</th>
            <th width="150">Actions</th>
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
            <td>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">View</a>
                @if($order->status === 'active')
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Void</button>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">No orders yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
