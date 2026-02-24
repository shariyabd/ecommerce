<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index()
    {
        $products = Cache::remember('inventory.products.list', 300, function () {
            return Product::withCount('sales')->latest()->get();
        });

        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();
        $validated['current_stock'] = $validated['opening_stock'];

        $product = Product::create($validated);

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

        Cache::forget('inventory.products.list');
        Cache::forget('inventory.journal-entries');

        return redirect()
            ->route('inventory.products.index')
            ->with('success', "Product \"{$product->name}\" added with {$product->opening_stock} units opening stock.");
    }
}
