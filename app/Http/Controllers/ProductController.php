<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount('sales')->latest()->get();
        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'opening_stock' => 'required|integer|min:0',
        ]);

        $validated['current_stock'] = $validated['opening_stock'];

        $product = Product::create($validated);

        // Create opening stock journal entry
        // Debit: Inventory (asset increases)
        // Credit: Owner's Equity / Capital (equity increases)
        $inventoryValue = $product->purchase_price * $product->opening_stock;

        if ($inventoryValue > 0) {
            $journalEntry = JournalEntry::create([
                'entry_date' => now()->toDateString(),
                'description' => "Opening stock — {$product->name} ({$product->opening_stock} units @ {$product->purchase_price} TK)",
                'entry_type' => 'opening_stock',
            ]);

            JournalEntryLine::insert([
                [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => 'Inventory',
                    'debit' => $inventoryValue,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $journalEntry->id,
                    'account_name' => "Owner's Equity",
                    'debit' => 0,
                    'credit' => $inventoryValue,
                ],
            ]);
        }

        return redirect()
            ->route('inventory.products.index')
            ->with('success', "Product \"{$product->name}\" added with {$product->opening_stock} units opening stock.");
    }
}
