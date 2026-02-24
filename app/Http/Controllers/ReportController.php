<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{

    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $cacheKey = 'inventory.report.' . md5($fromDate . '|' . $toDate);
        $cacheTtl = 300;

        $report = Cache::remember($cacheKey, $cacheTtl, function () use ($fromDate, $toDate) {
            $query = Sale::query()
                ->join('products', 'products.id', '=', 'sales.product_id')
                ->select(
                    'sales.sale_date',
                    DB::raw('SUM(sales.gross_amount) as total_sales'),
                    DB::raw('SUM(sales.discount) as total_discount'),
                    DB::raw('SUM(sales.net_amount) as total_net_sales'),
                    DB::raw('SUM(sales.vat_amount) as total_vat'),
                    DB::raw('SUM(sales.total_amount) as total_amount'),
                    DB::raw('SUM(sales.payment_received) as total_received'),
                    DB::raw('SUM(sales.due_amount) as total_due'),
                    DB::raw('SUM(sales.quantity * products.purchase_price) as total_cogs')
                )
                ->groupBy('sales.sale_date')
                ->orderBy('sales.sale_date', 'desc');

            if ($fromDate) {
                $query->where('sales.sale_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->where('sales.sale_date', '<=', $toDate);
            }

            return $query->get();
        });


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


    public function journalEntries(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $cacheKey = 'inventory.journal-entries.' . md5($fromDate . '|' . $toDate);
        $cacheTtl = 300;

        $entries = Cache::remember($cacheKey, $cacheTtl, function () use ($fromDate, $toDate) {
            $query = JournalEntry::with(['lines', 'sale.product'])
                ->orderBy('entry_date', 'desc')
                ->orderBy('id', 'desc');

            if ($fromDate) {
                $query->where('entry_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->where('entry_date', '<=', $toDate);
            }

            return $query->get();
        });

        return view('inventory.journal-entries.index', compact('entries', 'fromDate', 'toDate'));
    }
}
