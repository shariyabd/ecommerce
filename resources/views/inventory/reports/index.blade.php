@extends('inventory.layout')
@section('title', 'Financial Report')

@section('inv-content')
    <div class="page-header">
        <h1>📊 Date-wise Financial Report</h1>
        <p>Total sales revenue, expenses, and profit breakdown by date</p>
    </div>

    {{-- Date Filter --}}
    <form method="GET" action="{{ route('inventory.reports') }}" class="filter-bar">
        <div class="form-group">
            <label for="from_date">From Date</label>
            <input type="date" name="from_date" id="from_date" class="form-control"
                   value="{{ $fromDate }}" style="width:180px;">
        </div>
        <div class="form-group">
            <label for="to_date">To Date</label>
            <input type="date" name="to_date" id="to_date" class="form-control"
                   value="{{ $toDate }}" style="width:180px;">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
        <a href="{{ route('inventory.reports') }}" class="btn btn-outline btn-sm">Clear</a>
    </form>

    @if($report->isEmpty())
        <div class="card" style="text-align:center; padding:3rem;">
            <div style="font-size:3rem; margin-bottom:1rem;">📊</div>
            <h2 style="margin-bottom:.5rem;">No sales data yet</h2>
            <p style="color:#6b7280;">Make some sales to see your financial report.</p>
        </div>
    @else
        {{-- Summary Cards --}}
        <div class="stat-grid">
            <div class="stat-card">
                <div class="label">Total Sales (Gross)</div>
                <div class="value blue">{{ number_format($grandTotals->total_sales, 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Expense (COGS)</div>
                <div class="value red">{{ number_format($grandTotals->total_cogs, 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Discount</div>
                <div class="value yellow">{{ number_format($grandTotals->total_discount, 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Total VAT Collected</div>
                <div class="value">{{ number_format($grandTotals->total_vat, 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Net Profit</div>
                <div class="value green">{{ number_format($grandTotals->total_sales - $grandTotals->total_discount - $grandTotals->total_cogs, 2) }} TK</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Due</div>
                <div class="value red">{{ number_format($grandTotals->total_due, 2) }} TK</div>
            </div>
        </div>

        {{-- Detailed Table --}}
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th class="text-right">Total Sell (Gross)</th>
                        <th class="text-right">Discount</th>
                        <th class="text-right">Net Sales</th>
                        <th class="text-right">VAT</th>
                        <th class="text-right">Total Amount</th>
                        <th class="text-right">Expense (COGS)</th>
                        <th class="text-right">Net Profit</th>
                        <th class="text-right">Received</th>
                        <th class="text-right">Due</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report as $row)
                        @php $netProfit = $row->total_sales - $row->total_discount - $row->total_cogs; @endphp
                        <tr>
                            <td style="font-weight:600;">{{ \Carbon\Carbon::parse($row->sale_date)->format('d M Y') }}</td>
                            <td class="text-right">{{ number_format($row->total_sales, 2) }}</td>
                            <td class="text-right" style="color:#ca8a04;">{{ number_format($row->total_discount, 2) }}</td>
                            <td class="text-right">{{ number_format($row->total_net_sales, 2) }}</td>
                            <td class="text-right">{{ number_format($row->total_vat, 2) }}</td>
                            <td class="text-right" style="font-weight:600;">{{ number_format($row->total_amount, 2) }}</td>
                            <td class="text-right" style="color:#dc2626;">{{ number_format($row->total_cogs, 2) }}</td>
                            <td class="text-right" style="color:{{ $netProfit >= 0 ? '#166534' : '#dc2626' }}; font-weight:700;">
                                {{ number_format($netProfit, 2) }}
                            </td>
                            <td class="text-right" style="color:#166534;">{{ number_format($row->total_received, 2) }}</td>
                            <td class="text-right" style="color:#dc2626;">{{ number_format($row->total_due, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:rgba(99,102,241,.06); font-weight:700; font-size:.9rem;">
                        <td>Grand Total</td>
                        <td class="text-right">{{ number_format($grandTotals->total_sales, 2) }}</td>
                        <td class="text-right" style="color:#ca8a04;">{{ number_format($grandTotals->total_discount, 2) }}</td>
                        <td class="text-right">{{ number_format($grandTotals->total_net_sales, 2) }}</td>
                        <td class="text-right">{{ number_format($grandTotals->total_vat, 2) }}</td>
                        <td class="text-right">{{ number_format($grandTotals->total_amount, 2) }}</td>
                        <td class="text-right" style="color:#dc2626;">{{ number_format($grandTotals->total_cogs, 2) }}</td>
                        <td class="text-right" style="color:{{ ($grandTotals->total_sales - $grandTotals->total_discount - $grandTotals->total_cogs) >= 0 ? '#166534' : '#dc2626' }};">
                            {{ number_format($grandTotals->total_sales - $grandTotals->total_discount - $grandTotals->total_cogs, 2) }}
                        </td>
                        <td class="text-right" style="color:#166534;">{{ number_format($grandTotals->total_received, 2) }}</td>
                        <td class="text-right" style="color:#dc2626;">{{ number_format($grandTotals->total_due, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
@endsection
