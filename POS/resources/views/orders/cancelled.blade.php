@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Cancelled Orders</h2>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Active Orders</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total (₱)</th>
            <th>Date</th>
            <th width="120">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->customer_name ?? 'N/A' }}</td>
            <td>{{ number_format($order->total, 2) }}</td>
            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
            <td>
                <form action="{{ route('orders.restore', $order) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success btn-sm" onclick="return confirm('Restore this order?')">
                        Restore
                    </button>
                </form>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete this order?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No cancelled orders.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
