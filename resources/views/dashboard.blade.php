@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
        <nav class="navbar">
            <a href="/dashboard" class="brand">🛒 Ecommerce App</a>
            <div class="nav-right">
                <span class="user-name">{{ $user['name'] ?? 'User' }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </nav>

        <div class="main-content">
            <div class="card" style="max-width:700px;">
                <div class="welcome-section">
                    <div class="avatar">{{ strtoupper(substr($user['name'] ?? 'U', 0, 1)) }}</div>
                    <h1>Welcome, {{ $user['name'] ?? 'User' }}!</h1>
                    <p class="subtitle">{{ $user['email'] ?? '' }} — Logged in via SSO</p>
                </div>

                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.25rem;">🛍️ Featured Products</h2>
                <p style="font-size:0.8125rem;color:#6b7280;margin-bottom:0.5rem;">Browse our latest arrivals</p>
                <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid #e5e7eb; text-align:center;">
                    <a href="{{ route('inventory.products.index') }}" class="btn"
                        style="display:inline-flex; align-items:center; gap:.5rem; width:auto; padding:.65rem 1.5rem;">
                        📦 Go to Inventory Management
                    </a>
                </div>
                <div class="product-grid">
                    <div class="product-card">
                        <div class="product-icon">👟</div>
                        <div class="name">Running Shoes</div>
                        <div class="price">$89.99</div>
                    </div>
                    <div class="product-card">
                        <div class="product-icon">👜</div>
                        <div class="name">Leather Bag</div>
                        <div class="price">$149.99</div>
                    </div>
                    <div class="product-card">
                        <div class="product-icon">⌚</div>
                        <div class="name">Smart Watch</div>
                        <div class="price">$299.99</div>
                    </div>
                    <div class="product-card">
                        <div class="product-icon">🎧</div>
                        <div class="name">Headphones</div>
                        <div class="price">$199.99</div>
                    </div>
                </div>
            </div>
        </div>
@endsection