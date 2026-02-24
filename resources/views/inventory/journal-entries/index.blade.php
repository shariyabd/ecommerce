@extends('inventory.layout')
@section('title', 'Journal Entries')

@section('inv-content')
    <div class="page-header">
        <h1>📒 Journal Entries</h1>
        <p>Double-entry accounting records for all transactions</p>
    </div>

    {{-- Date Filter --}}
    <form method="GET" action="{{ route('inventory.journal-entries') }}" class="filter-bar">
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
        <a href="{{ route('inventory.journal-entries') }}" class="btn btn-outline btn-sm">Clear</a>
    </form>

    @if($entries->isEmpty())
        <div class="card" style="text-align:center; padding:3rem;">
            <div style="font-size:3rem; margin-bottom:1rem;">📒</div>
            <h2 style="margin-bottom:.5rem;">No journal entries yet</h2>
            <p style="color:#6b7280;">Add products and make sales to generate accounting entries.</p>
        </div>
    @else
        @foreach($entries as $entry)
            <div class="journal-card">
                <div class="j-header" onclick="this.parentElement.querySelector('.j-body').classList.toggle('hidden')">
                    <div>
                        <div class="j-title">{{ $entry->description }}</div>
                        <div class="j-date">{{ $entry->entry_date->format('d M Y') }} &middot;
                            <span class="badge {{ $entry->entry_type === 'sale' ? 'badge-success' : 'badge-info' }}">{{ ucfirst(str_replace('_', ' ', $entry->entry_type)) }}</span>
                        </div>
                    </div>
                    <span style="color:#6b7280;">▼</span>
                </div>
                <div class="j-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Account</th>
                                <th class="text-right">Debit (TK)</th>
                                <th class="text-right">Credit (TK)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalDebit = 0; $totalCredit = 0; @endphp
                            @foreach($entry->lines as $line)
                                @php $totalDebit += $line->debit; $totalCredit += $line->credit; @endphp
                                <tr>
                                    <td style="{{ $line->credit > 0 ? 'padding-left:2.5rem;' : '' }} font-weight:500;">
                                        {{ $line->account_name }}
                                    </td>
                                    <td class="text-right" style="color:{{ $line->debit > 0 ? '#166534' : '#6b7280' }}">
                                        {{ $line->debit > 0 ? number_format($line->debit, 2) : '—' }}
                                    </td>
                                    <td class="text-right" style="color:{{ $line->credit > 0 ? '#dc2626' : '#6b7280' }}">
                                        {{ $line->credit > 0 ? number_format($line->credit, 2) : '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:rgba(99,102,241,.06); font-weight:700;">
                                <td>Total</td>
                                <td class="text-right" style="color:#166534;">{{ number_format($totalDebit, 2) }}</td>
                                <td class="text-right" style="color:#dc2626;">{{ number_format($totalCredit, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endforeach
    @endif

    <style>
        .hidden { display: none; }
    </style>
@endsection
