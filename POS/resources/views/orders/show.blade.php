@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">Order #{{ $order->id }}</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Back to Orders</a>
        <button onclick="window.print()" class="btn btn-dark">🖨 Print Receipt</button>
    </div>

    <div class="card p-4 shadow-sm receipt">
        <h4 class="text-center fw-bold mb-3">{{ config('app.name', 'POS') }}</h4>
        <p class="text-center text-muted small">Receipt</p>
        <p><strong>Customer:</strong> {{ $order->customer_name ?? 'N/A' }}</p>
        <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>

        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (₱)</th>
                    <th>Qty</th>
                    <th>Subtotal (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Total</td>
                    <td>₱{{ number_format($order->total, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Amount Paid</td>
                    <td>₱{{ number_format($order->amount_paid, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Change</td>
                    <td>₱{{ number_format($order->change, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .receipt, .receipt * {
        visibility: visible;
    }
    .receipt {
        margin: 0;
        padding: 0;
        border: none;
        box-shadow: none;
        width: 100%;
    }
    .btn, .sidebar {
        display: none !important;
    }
}
</style>

<script>
function printReceipt() {
    let receipt = document.getElementById('receipt').innerHTML;
    let w = window.open('', 'PrintWindow');
    w.document.write('<html><head><title>Receipt</title>');
    w.document.write('<style>body { font-family: Arial; padding: 20px; } table { width: 100%; border-collapse: collapse; } table, th, td { border: 1px solid black; }</style>');
    w.document.write('</head><body>');
    w.document.write(receipt);
    w.document.write('</body></html>');
    w.document.close();
    w.print();
}
</script>
@endsection
