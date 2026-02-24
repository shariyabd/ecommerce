@extends('inventory.layout')
@section('title', 'Products')

@section('inv-content')
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1>Products</h1>
            <p>Manage your product inventory and stock levels</p>
        </div>
        <a href="{{ route('inventory.products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    @if($products->isEmpty())
        <div class="card" style="text-align:center; padding:3rem;">
            <div style="font-size:3rem; margin-bottom:1rem;">📦</div>
            <h2 style="margin-bottom:.5rem;">No products yet</h2>
            <p style="color:#6b7280; margin-bottom:1.5rem;">Add your first product to get started with inventory tracking.</p>
            <a href="{{ route('inventory.products.create') }}" class="btn btn-primary">+ Add Product</a>
        </div>
    @else
        <div class="stat-grid">
            <div class="stat-card">
                <div class="label">Total Products</div>
                <div class="value blue">{{ $products->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Stock Value</div>
                <div class="value green">{{ number_format($products->sum(fn($p) => $p->current_stock * $p->purchase_price), 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Units in Stock</div>
                <div class="value">{{ $products->sum('current_stock') }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Sales Made</div>
                <div class="value yellow">{{ $products->sum('sales_count') }}</div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th class="text-right">Purchase Price</th>
                        <th class="text-right">Sell Price</th>
                        <th class="text-center">Opening Stock</th>
                        <th class="text-center">Current Stock</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:600;">{{ $product->name }}</td>
                            <td class="text-right">{{ number_format($product->purchase_price, 2) }} TK</td>
                            <td class="text-right">{{ number_format($product->sell_price, 2) }} TK</td>
                            <td class="text-center">{{ $product->opening_stock }}</td>
                            <td class="text-center" style="font-weight:700;">{{ $product->current_stock }}</td>
                            <td class="text-center">
                                @if($product->current_stock > 10)
                                    <span class="badge badge-success">In Stock</span>
                                @elseif($product->current_stock > 0)
                                    <span class="badge badge-danger">Low Stock</span>
                                @else
                                    <span class="badge badge-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($product->current_stock > 0)
                                    <a href="{{ route('inventory.sales.create', $product) }}" class="btn btn-success btn-sm">Sell</a>
                                @else
                                    <span style="color:#6b7280; font-size:.8rem;">No stock</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
