<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create(Product $product)
    {
        return view('inventory.sales.create', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'discount' => 'required|numeric|min:0',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'payment_received' => 'required|numeric|min:0',
            'sale_date' => 'required|date',
        ]);

        $product = Product::findOrFail($validated['product_id']);


        if ($validated['quantity'] > $product->current_stock) {
            return back()->withErrors(['quantity' => "Insufficient stock. Available: {$product->current_stock} units."])->withInput();
        }

        $unitPrice = $product->sell_price;
        $grossAmount = $validated['quantity'] * $unitPrice;
        $discount = $validated['discount'];
        $netAmount = $grossAmount - $discount;
        $vatRate = $validated['vat_rate'];
        $vatAmount = round($netAmount * ($vatRate / 100), 2);
        $totalAmount = $netAmount + $vatAmount;
        $paymentReceived = $validated['payment_received'];
        $dueAmount = $totalAmount - $paymentReceived;

        if ($paymentReceived > $totalAmount) {
            return back()->withErrors(['payment_received' => "Payment cannot exceed total amount of {$totalAmount} TK."])->withInput();
        }

        DB::transaction(function () use ($product, $validated, $unitPrice, $grossAmount, $discount, $netAmount, $vatRate, $vatAmount, $totalAmount, $paymentReceived, $dueAmount) {

            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $unitPrice,
                'gross_amount' => $grossAmount,
                'discount' => $discount,
                'net_amount' => $netAmount,
                'vat_rate' => $vatRate,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount,
                'payment_received' => $paymentReceived,
                'due_amount' => $dueAmount,
                'sale_date' => $validated['sale_date'],
            ]);

            $product->decrement('current_stock', $validated['quantity']);

            $cogs = $validated['quantity'] * $product->purchase_price;

            // ─── Journal Entry: Sale Revenue Recognition ───
            $journalEntry = JournalEntry::create([
                'sale_id' => $sale->id,
                'entry_date' => $validated['sale_date'],
                'description' => "Sale of {$product->name} — {$validated['quantity']} units",
                'entry_type' => 'sale',
            ]);

            $lines = [];

            // Debit: Cash / Bank (payment received)
            if ($paymentReceived > 0) {
                $lines[] = [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => 'Cash / Bank',
                    'debit' => $paymentReceived,
                    'credit' => 0,
                ];
            }

            // Debit: Accounts Receivable (due amount)
            if ($dueAmount > 0) {
                $lines[] = [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => 'Accounts Receivable',
                    'debit' => $dueAmount,
                    'credit' => 0,
                ];
            }

            // Debit: Discount Allowed
            if ($discount > 0) {
                $lines[] = [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => 'Discount Allowed',
                    'debit' => $discount,
                    'credit' => 0,
                ];
            }

            // Credit: Sales Revenue (gross amount)
            $lines[] = [
                'journal_entry_id' => $journalEntry->id,
                'account_name' => 'Sales Revenue',
                'debit' => 0,
                'credit' => $grossAmount,
            ];

            // Credit: VAT Payable
            if ($vatAmount > 0) {
                $lines[] = [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => 'VAT Payable',
                    'debit' => 0,
                    'credit' => $vatAmount,
                ];
            }

            // Debit: Cost of Goods Sold
            $lines[] = [
                'journal_entry_id' => $journalEntry->id,
                'account_name' => 'Cost of Goods Sold',
                'debit' => $cogs,
                'credit' => 0,
            ];

            // Credit: Inventory
            $lines[] = [
                'journal_entry_id' => $journalEntry->id,
                'account_name' => 'Inventory',
                'debit' => 0,
                'credit' => $cogs,
            ];

            JournalEntryLine::insert($lines);
        });

        return redirect()
            ->route('inventory.products.index')
            ->with('success', "Sale recorded: {$validated['quantity']} units of \"{$product->name}\" — Total: {$totalAmount} TK, Received: {$paymentReceived} TK, Due: {$dueAmount} TK");
    }
}
