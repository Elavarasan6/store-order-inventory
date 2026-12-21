@extends('layouts.app')

@section('title', 'Store Billing')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Point of sale</p>
        <h1 class="h3 fw-bold mb-1">Create a new bill</h1>
        <p class="text-secondary mb-0">Select a customer and add products to generate an invoice.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 mb-4">New Order</h1>
                <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                    @csrf
                    <h2 class="h6 text-secondary">Customer</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer[email]" id="customerEmail" class="form-control" value="{{ old('customer.email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="customer[name]" id="customerName" class="form-control" value="{{ old('customer.name') }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h6 text-secondary mb-0">Products</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addRow">Add Product</button>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th><th style="width:100px">Qty</th><th>Unit Price</th>
                                    <th>Tax</th><th>Subtotal</th><th>Tax Amount</th><th>Total</th><th></th>
                                </tr>
                            </thead>
                            <tbody id="itemRows"></tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <table class="table">
                                <tr><th>Subtotal</th><td class="text-end" id="orderSubtotal">₹0.00</td></tr>
                                <tr><th>Total Tax</th><td class="text-end" id="orderTax">₹0.00</td></tr>
                                <tr><th>Grand Total</th><td class="text-end fw-bold" id="grandTotal">₹0.00</td></tr>
                                <tr>
                                    <th><label for="amountPaid" class="mb-0">Amount Paid</label></th>
                                    <td><input type="number" name="amount_paid" id="amountPaid" class="form-control" min="0" step="0.01" value="{{ old('amount_paid') }}" placeholder="Optional"></td>
                                </tr>
                                <tr><th>Change to Return</th><td class="text-end" id="balance">₹0.00</td></tr>
                                <tr><td colspan="2" class="text-end small text-secondary" id="paymentStatus">Leave blank if payment will be recorded later.</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="d-grid d-md-flex justify-content-md-end">
                        <button class="btn btn-success btn-lg" type="submit">Generate Bill</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card border-warning">
            <div class="card-header bg-warning-subtle fw-bold">Low Stock Alert</div>
            <div class="card-body">
                @forelse ($lowStock as $product)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $product->name }}</span>
                        <strong class="text-danger">{{ $product->stock_quantity }} left</strong>
                    </div>
                @empty
                    <p class="text-muted mb-0">No low-stock products.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const products = @json($productData);

const rows = document.getElementById('itemRows');
let rowIndex = 0;

function money(value) {
    return '₹' + value.toFixed(2);
}

function addRow() {
    const index = rowIndex++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${index}][product_id]" class="form-select product-select" required>
                <option value="">Select product</option>
                ${products.map(product => `<option value="${product.id}">${product.name} (${product.stock} left)</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${index}][quantity]" class="form-control quantity-input" min="1" value="1" required></td>
        <td class="unit-price">-</td>
        <td class="tax-percent">-</td>
        <td class="line-subtotal">₹0.00</td>
        <td class="line-tax">₹0.00</td>
        <td class="line-total">₹0.00</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">Remove</button></td>`;
    rows.appendChild(tr);
    tr.querySelector('.product-select').addEventListener('change', updateTotals);
    tr.querySelector('.quantity-input').addEventListener('input', updateTotals);
    tr.querySelector('.remove-row').addEventListener('click', () => {
        tr.remove();
        updateTotals();
    });
}

function updateTotals() {
    let subtotal = 0;
    let taxTotal = 0;

    rows.querySelectorAll('tr').forEach(row => {
        const select = row.querySelector('.product-select');
        const quantity = Math.max(0, parseInt(row.querySelector('.quantity-input').value || '0', 10));
        const product = products.find(item => String(item.id) === select.value);

        if (!product) {
            row.querySelector('.unit-price').textContent = '-';
            row.querySelector('.tax-percent').textContent = '-';
            row.querySelector('.line-subtotal').textContent = money(0);
            row.querySelector('.line-tax').textContent = money(0);
            row.querySelector('.line-total').textContent = money(0);
            return;
        }

        const lineSubtotal = product.price * quantity;
        const lineTax = lineSubtotal * product.tax / 100;
        const lineTotal = lineSubtotal + lineTax;

        row.querySelector('.unit-price').textContent = money(product.price);
        row.querySelector('.tax-percent').textContent = product.tax.toFixed(2) + '%';
        row.querySelector('.line-subtotal').textContent = money(lineSubtotal);
        row.querySelector('.line-tax').textContent = money(lineTax);
        row.querySelector('.line-total').textContent = money(lineTotal);

        subtotal += lineSubtotal;
        taxTotal += lineTax;
    });

    const grandTotal = subtotal + taxTotal;
    document.getElementById('orderSubtotal').textContent = money(subtotal);
    document.getElementById('orderTax').textContent = money(taxTotal);
    document.getElementById('grandTotal').textContent = money(grandTotal);

    const paid = parseFloat(document.getElementById('amountPaid').value || '0');
    const amountPaidInput = document.getElementById('amountPaid');
    const paymentStatus = document.getElementById('paymentStatus');

    amountPaidInput.min = grandTotal > 0 ? grandTotal.toFixed(2) : '0';

    if (paid === 0) {
        document.getElementById('balance').textContent = 'Not recorded';
        paymentStatus.textContent = 'Leave blank if payment will be recorded later.';
        paymentStatus.className = 'text-end small text-secondary';
        amountPaidInput.setCustomValidity('');
    } else if (paid < grandTotal) {
        const shortage = grandTotal - paid;
        document.getElementById('balance').textContent = '₹0.00';
        paymentStatus.textContent = `Payment shortage: ${money(shortage)}`;
        paymentStatus.className = 'text-end small text-danger';
        amountPaidInput.setCustomValidity(`Amount paid must be at least ${money(grandTotal)}.`);
    } else {
        document.getElementById('balance').textContent = money(paid - grandTotal);
        paymentStatus.textContent = 'Payment amount is sufficient.';
        paymentStatus.className = 'text-end small text-success';
        amountPaidInput.setCustomValidity('');
    }
}

document.getElementById('addRow').addEventListener('click', addRow);
document.getElementById('amountPaid').addEventListener('input', updateTotals);
document.getElementById('customerEmail').addEventListener('blur', async event => {
    const email = event.target.value.trim();
    if (!email) return;

    const response = await fetch(`{{ url('customers/lookup') }}?email=${encodeURIComponent(email)}`);
    if (response.ok) {
        const data = await response.json();
        document.getElementById('customerName').value = data.customer.name;
    }
});

addRow();
</script>
@endpush
