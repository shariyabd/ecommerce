@extends('inventory.layout')
@section('title', 'Record Sale')

@section('inv-content')
    <div class="page-header">
        <h1>Record Sale — {{ $product->name }}</h1>
        <p>Sell price: <strong>{{ number_format($product->sell_price, 2) }} TK</strong> &middot;
           Available stock: <strong>{{ $product->current_stock }} units</strong></p>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; max-width:900px;">
        {{-- Form --}}
        <div class="card">
            <h2 style="font-size:1.1rem; margin-bottom:1.25rem;">Sale Details</h2>
            <form method="POST" action="{{ route('inventory.sales.store') }}" id="saleForm">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="form-group">
                    <label for="sale_date">Sale Date</label>
                    <input type="date" name="sale_date" id="sale_date" class="form-control"
                           value="{{ old('sale_date', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity (Units)</label>
                    <input type="number" name="quantity" id="quantity" class="form-control"
                           value="{{ old('quantity', 1) }}" min="1" max="{{ $product->current_stock }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="discount">Discount (TK)</label>
                        <input type="number" name="discount" id="discount" class="form-control"
                               value="{{ old('discount', 0) }}" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="vat_rate">VAT Rate (%)</label>
                        <input type="number" name="vat_rate" id="vat_rate" class="form-control"
                               value="{{ old('vat_rate', 5) }}" step="0.01" min="0" max="100" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="payment_received">Payment Received (TK)</label>
                    <input type="number" name="payment_received" id="payment_received" class="form-control"
                           value="{{ old('payment_received', 0) }}" step="0.01" min="0" required>
                </div>

                <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-success">✅ Record Sale</button>
                    <a href="{{ route('inventory.products.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Live Calculation --}}
        <div class="card" id="calcCard">
            <h2 style="font-size:1.1rem; margin-bottom:1.25rem;">💰 Calculation Preview</h2>
            <div style="display:flex; flex-direction:column; gap:.75rem; font-size:.9rem;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Gross Amount</span>
                    <span id="calcGross" style="font-weight:600;">0.00 TK</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">− Discount</span>
                    <span id="calcDiscount" style="font-weight:600; color:#dc2626;">0.00 TK</span>
                </div>
                <hr style="border:none; border-top:1px solid #e5e7eb;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Net Amount</span>
                    <span id="calcNet" style="font-weight:600;">0.00 TK</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">+ VAT</span>
                    <span id="calcVat" style="font-weight:600; color:#ca8a04;">0.00 TK</span>
                </div>
                <hr style="border:none; border-top:1px solid #e5e7eb;">
                <div style="display:flex; justify-content:space-between; font-size:1.05rem;">
                    <span style="font-weight:700;">Total Amount</span>
                    <span id="calcTotal" style="font-weight:700; color:#166534;">0.00 TK</span>
                </div>
                <hr style="border:none; border-top:1px solid #e5e7eb;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Payment</span>
                    <span id="calcPayment" style="font-weight:600; color:#16a34a;">0.00 TK</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Due</span>
                    <span id="calcDue" style="font-weight:600; color:#dc2626;">0.00 TK</span>
                </div>
                <hr style="border:none; border-top:1px solid #e5e7eb;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">COGS ({{ number_format($product->purchase_price, 2) }} × qty)</span>
                    <span id="calcCogs" style="font-weight:600;">0.00 TK</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const unitPrice = {{ $product->sell_price }};
        const purchasePrice = {{ $product->purchase_price }};

        function calc() {
            const qty = parseInt(document.getElementById('quantity').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const vatRate = parseFloat(document.getElementById('vat_rate').value) || 0;
            const payment = parseFloat(document.getElementById('payment_received').value) || 0;

            const gross = qty * unitPrice;
            const net = gross - discount;
            const vat = Math.round(net * (vatRate / 100) * 100) / 100;
            const total = net + vat;
            const due = total - payment;
            const cogs = qty * purchasePrice;

            document.getElementById('calcGross').textContent = gross.toFixed(2) + ' TK';
            document.getElementById('calcDiscount').textContent = discount.toFixed(2) + ' TK';
            document.getElementById('calcNet').textContent = net.toFixed(2) + ' TK';
            document.getElementById('calcVat').textContent = vat.toFixed(2) + ' TK';
            document.getElementById('calcTotal').textContent = total.toFixed(2) + ' TK';
            document.getElementById('calcPayment').textContent = payment.toFixed(2) + ' TK';
            document.getElementById('calcDue').textContent = due.toFixed(2) + ' TK';
            document.getElementById('calcCogs').textContent = cogs.toFixed(2) + ' TK';
        }

        document.querySelectorAll('#saleForm input[type=number]').forEach(el => {
            el.addEventListener('input', calc);
        });

        calc();
    </script>
@endsection
