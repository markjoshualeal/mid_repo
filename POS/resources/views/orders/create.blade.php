@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">Create New Order</h2>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary mb-3">← Back to Orders</a>


    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf

            <div class="mb-3">
                <label for="customer_name" class="form-label">Customer Name</label>
                <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Optional">
            </div>

            <div class="mb-3">
                <label class="form-label">Products</label>
                <div id="products-container">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <select name="products[0][id]" class="form-select" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} (₱{{ number_format($product->price, 2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="products[0][quantity]" class="form-control" placeholder="Quantity" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-product w-100">X</button>
                        </div>
                    </div>
                </div>
                <button type="button" id="add-product" class="btn btn-outline-primary mt-2">+ Add Another</button>
            </div>

            <div class="mb-3">
                <label for="amount_paid" class="form-label">Amount Paid (₱)</label>
                <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Total:</label>
                <p id="total-display" class="fs-5 fw-semibold">₱0.00</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Change:</label>
                <p id="change-display" class="fs-5 fw-semibold">₱0.00</p>
            </div>

            <button type="submit" class="btn btn-success">Save Order</button>
        </form>
    </div>
</div>

<script>
    let productIndex = 1;

    document.getElementById('add-product').addEventListener('click', function () {
        let container = document.getElementById('products-container');
        let row = document.createElement('div');
        row.classList.add('row', 'mb-2');

        row.innerHTML = `
            <div class="col-md-6">
                <select name="products[${productIndex}][id]" class="form-select" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (₱{{ number_format($product->price, 2) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="products[${productIndex}][quantity]" class="form-control" placeholder="Quantity" min="1" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-product w-100">X</button>
            </div>
        `;

        container.appendChild(row);
        productIndex++;
    });

    function calculateTotal() {
        let total = 0;

        document.querySelectorAll('#products-container .row').forEach(row => {
            const priceText = row.querySelector('select option:checked')?.textContent || '';
            const priceMatch = priceText.match(/\₱([\d,.]+)/);
            const price = priceMatch ? parseFloat(priceMatch[1].replace(/,/g, '')) : 0;
            const quantity = parseInt(row.querySelector('input[name*="[quantity]"]')?.value || 0);

            if (price && quantity) {
                total += price * quantity;
            }
        });

        document.getElementById('total-display').textContent = "₱" + total.toFixed(2);

        const amountPaid = parseFloat(document.getElementById('amount_paid')?.value || 0);
        const change = amountPaid - total;
        document.getElementById('change-display').textContent = "₱" + (change >= 0 ? change.toFixed(2) : "0.00");
    }

    document.addEventListener('input', function () {
        calculateTotal();
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-product')) {
            e.target.closest('.row').remove();
        }
    });
</script>
@endsection
