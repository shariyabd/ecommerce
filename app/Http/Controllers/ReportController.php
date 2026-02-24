<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Date-wise financial report with optional date range filter.
     */
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = Sale::query()
            ->select(
                'sale_date',
                DB::raw('SUM(gross_amount) as total_sales'),
                DB::raw('SUM(discount) as total_discount'),
                DB::raw('SUM(net_amount) as total_net_sales'),
                DB::raw('SUM(vat_amount) as total_vat'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('SUM(payment_received) as total_received'),
                DB::raw('SUM(due_amount) as total_due'),
                DB::raw('SUM(quantity * (SELECT purchase_price FROM products WHERE products.id = sales.product_id)) as total_cogs')
            )
            ->groupBy('sale_date')
            ->orderBy('sale_date', 'desc');

        if ($fromDate) {
            $query->where('sale_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->where('sale_date', '<=', $toDate);
        }

        $report = $query->get();

        // Compute grand totals
        $grandTotals = (object) [
            'total_sales' => $report->sum('total_sales'),
            'total_discount' => $report->sum('total_discount'),
            'total_net_sales' => $report->sum('total_net_sales'),
            'total_vat' => $report->sum('total_vat'),
            'total_amount' => $report->sum('total_amount'),
            'total_received' => $report->sum('total_received'),
            'total_due' => $report->sum('total_due'),
            'total_cogs' => $report->sum('total_cogs'),
        ];

        return view('inventory.reports.index', compact('report', 'grandTotals', 'fromDate', 'toDate'));
    }

    /**
     * Journal entries list with optional date filter.
     */
    public function journalEntries(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = JournalEntry::with('lines', 'sale.product')
            ->orderBy('entry_date', 'desc')
            ->orderBy('id', 'desc');

        if ($fromDate) {
            $query->where('entry_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->where('entry_date', '<=', $toDate);
        }

        $entries = $query->get();

        return view('inventory.journal-entries.index', compact('entries', 'fromDate', 'toDate'));
    }
}
