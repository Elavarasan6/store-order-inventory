@extends('layouts.app')

@section('title', 'Store Billing')

@section('content')
<div class="reference-billing">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <p class="text-primary fw-bold small text-uppercase mb-1">Point of sale</p>
                    <h1 class="h4 fw-bold mb-0">New Order</h1>
                </div>
                <span class="badge soft-success rounded-pill px-3 py-2">Counter Online</span>
            </div>
                <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                    @csrf
                    <h2 class="h6 fw-bold mb-3">Customer</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small text-secondary mb-1">Existing Customer</label>
                            <select id="customerSelect" class="form-select">
                                <option value="">Select an existing customer or enter a new customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-email="{{ $customer->email }}">
                                        {{ $customer->name }} — {{ $customer->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary mb-1">Email</label>
                            <input type="email" name="customer[email]" id="customerEmail" class="form-control" value="{{ old('customer.email') }}" placeholder="e.g. thomas@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary mb-1">Name</label>
                            <input type="text" name="customer[name]" id="customerName" class="form-control" value="{{ old('customer.name') }}" placeholder="Customer name or auto-filled email" required>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-9">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h2 class="h6 fw-bold mb-0">Products</h2>
                            </div>
                            <div class="border rounded-3 overflow-hidden">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3">Product</th>
                                                <th style="width:90px">Qty</th>
                                                <th style="width:100px">Price</th>
                                                <th style="width:105px">Line Total</th>
                                                <th style="width:50px"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemRows"></tbody>
                                    </table>
                                </div>
                                <button type="button" class="btn border-0 text-primary w-100 py-3 text-start ps-3" id="addRow">
                                    <i class="bi bi-plus-lg me-2"></i>Add another product
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="border border-warning rounded-3 p-3 h-100" style="background:#fffdf7">
                                <h2 class="h6 fw-bold mb-3"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Low Stock Alert</h2>
                                @forelse ($lowStock as $product)
                                    <div class="d-flex justify-content-between small py-1">
                                        <span>{{ $product->name }}</span>
                                        <strong class="text-danger">{{ $product->stock_quantity }} left</strong>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">No low-stock products.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <h2 class="h6 fw-bold mt-4 mb-3">Payment</h2>
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-5">
                            <div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between py-1"><span>Subtotal</span><strong id="orderSubtotal">₹0.00</strong></div>
                                <div class="d-flex justify-content-between py-1"><span>Tax</span><strong id="orderTax">₹0.00</strong></div>
                                <div class="d-flex justify-content-between border-top mt-2 pt-2"><span class="fw-bold">Grand Total</span><strong class="fs-5" id="grandTotal">₹0.00</strong></div>
                                <label for="amountPaid" class="form-label small text-secondary mt-3 mb-1">Amount Given by Customer</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">₹</span>
                                    <input type="number" name="amount_paid" id="amountPaid" class="form-control" min="0" step="0.01" value="{{ old('amount_paid') }}" placeholder="Enter amount">
                                    <button type="button" class="btn btn-success" id="paidButton"><i class="bi bi-check2-circle me-1"></i>Paid</button>
                                </div>
                                <div class="d-flex justify-content-between pt-3"><span>Change to Return</span><strong id="balance">₹0.00</strong></div>
                                <div class="text-end small text-secondary mt-1" id="paymentStatus">Leave blank if payment will be recorded later.</div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <button class="btn btn-success btn-lg px-5 py-3" type="submit"><i class="bi bi-receipt me-2"></i>Generate Bill</button>
                        </div>
                    </div>
                </form>
                <datalist id="productChoices">
                    @foreach ($productData as $product)
                        <option value="{{ $product['name'] }}">{{ $product['stock'] }} units available</option>
                    @endforeach
                </datalist>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const products = @json($productData);
const customerSelect = document.getElementById('customerSelect');
const customerEmail = document.getElementById('customerEmail');
const customerName = document.getElementById('customerName');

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
            <input type="text" list="productChoices" class="form-control product-search" placeholder="Type or choose a product" autocomplete="off" required>
            <input type="hidden" name="items[${index}][product_id]" class="product-id">
        </td>
        <td><input type="number" name="items[${index}][quantity]" class="form-control quantity-input" min="1" value="1" required></td>
        <td class="unit-price">-</td>
        <td class="line-total">₹0.00</td>
        <td><button type="button" class="btn btn-light icon-action text-danger remove-row" title="Remove"><i class="bi bi-x-lg"></i></button></td>`;
    rows.appendChild(tr);
    tr.querySelector('.product-search').addEventListener('input', updateTotals);
    tr.querySelector('.product-search').addEventListener('change', updateTotals);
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
        const search = row.querySelector('.product-search');
        const productId = row.querySelector('.product-id');
        const quantity = Math.max(0, parseInt(row.querySelector('.quantity-input').value || '0', 10));
        const typedName = search.value.trim().toLowerCase();
        const product = products.find(item => item.name.toLowerCase() === typedName);

        if (!product) {
            productId.value = '';
            search.setCustomValidity('Please choose a product from the list.');
            row.querySelector('.unit-price').textContent = '-';
            row.querySelector('.line-total').textContent = money(0);
            return;
        }

        search.setCustomValidity('');
        productId.value = String(product.id);

        const lineSubtotal = product.price * quantity;
        const lineTax = lineSubtotal * product.tax / 100;
        const lineTotal = lineSubtotal + lineTax;

        row.querySelector('.unit-price').textContent = money(product.price);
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
document.getElementById('paidButton').addEventListener('click', () => {
    const grandTotalText = document.getElementById('grandTotal').textContent
        .replace('₹', '')
        .replace(',', '')
        .trim();
    const grandTotal = parseFloat(grandTotalText || '0');

    if (grandTotal <= 0) {
        document.getElementById('paymentStatus').textContent = 'Add at least one product before selecting Paid.';
        document.getElementById('paymentStatus').className = 'text-end small text-danger';
        return;
    }

    document.getElementById('amountPaid').value = grandTotal.toFixed(2);
    document.getElementById('amountPaid').dispatchEvent(new Event('input', { bubbles: true }));
});
customerSelect.addEventListener('change', () => {
    const option = customerSelect.options[customerSelect.selectedIndex];
    if (!option || !option.value) {
        customerEmail.value = '';
        customerName.value = '';
        return;
    }

    customerEmail.value = option.dataset.email;
    customerName.value = option.dataset.name;
});

customerEmail.addEventListener('blur', async event => {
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
