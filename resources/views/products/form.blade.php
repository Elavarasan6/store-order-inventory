@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Product Code</label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $product->code ?? '') }}" required>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" min="0" step="0.01" value="{{ old('price', $product->price ?? '') }}" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Purchase / Cost Price</label>
        <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" min="0" step="0.01" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required>
        @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Tax Percentage</label>
        <input type="number" name="tax_percentage" class="form-control @error('tax_percentage') is-invalid @enderror" min="0" max="100" step="0.01" value="{{ old('tax_percentage', $product->tax_percentage ?? 0) }}" required>
        @error('tax_percentage')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Stock Quantity</label>
        <input type="number" name="stock_quantity" class="form-control @error('stock_quantity') is-invalid @enderror" min="0" step="1" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
        @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
