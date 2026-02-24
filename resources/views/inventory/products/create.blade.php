@extends('inventory.layout')
@section('title', 'Add Product')

@section('inv-content')
    <div class="page-header">
        <h1>Add New Product</h1>
        <p>Enter product details with purchase price, sell price, and opening stock</p>
    </div>

    <div class="card" style="max-width:600px;">
        <form method="POST" action="{{ route('inventory.products.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name') }}" placeholder="e.g. Widget A" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="purchase_price">Purchase Price (TK)</label>
                    <input type="number" name="purchase_price" id="purchase_price" class="form-control"
                           value="{{ old('purchase_price') }}" step="0.01" min="0" placeholder="100.00" required>
                </div>
                <div class="form-group">
                    <label for="sell_price">Sell Price (TK)</label>
                    <input type="number" name="sell_price" id="sell_price" class="form-control"
                           value="{{ old('sell_price') }}" step="0.01" min="0" placeholder="200.00" required>
                </div>
            </div>

            <div class="form-group">
                <label for="opening_stock">Opening Stock (Units)</label>
                <input type="number" name="opening_stock" id="opening_stock" class="form-control"
                       value="{{ old('opening_stock') }}" min="0" placeholder="50" required>
            </div>

            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">💾 Save Product</button>
                <a href="{{ route('inventory.products.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
