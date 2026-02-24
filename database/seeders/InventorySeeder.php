<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $product = Product::create([
                'name' => 'Sample Product',
                'purchase_price' => 100.00,
                'sell_price' => 200.00,
                'opening_stock' => 50,
                'current_stock' => 50,
            ]);

            // Opening stock journal entry
            $inventoryValue = $product->purchase_price * $product->opening_stock;

            $openingEntry = JournalEntry::create([
                'entry_date' => now()->toDateString(),
                'description' => "Opening stock — {$product->name} (50 units @ 100.00 TK)",
                'entry_type' => 'opening_stock',
            ]);

            JournalEntryLine::insert([
                [
                    'journal_entry_id' => $openingEntry->id,
                    'account_name' => 'Inventory',
                    'debit' => $inventoryValue,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $openingEntry->id,
                    'account_name' => "Owner's Equity",
                    'debit' => 0,
                    'credit' => $inventoryValue,
                ],
            ]);

            // ─── Step 2: Record sale ───
            $quantity = 10;
            $unitPrice = $product->sell_price;
            $grossAmount = $quantity * $unitPrice;
            $discount = 50.00;
            $netAmount = $grossAmount - $discount;
            $vatRate = 5.00;
            $vatAmount = round($netAmount * ($vatRate / 100), 2);
            $totalAmount = $netAmount + $vatAmount;
            $paymentReceived = 1000.00;
            $dueAmount = $totalAmount - $paymentReceived;
            $cogs = $quantity * $product->purchase_price;

            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'gross_amount' => $grossAmount,
                'discount' => $discount,
                'net_amount' => $netAmount,
                'vat_rate' => $vatRate,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount,
                'payment_received' => $paymentReceived,
                'due_amount' => $dueAmount,
                'sale_date' => now()->toDateString(),
            ]);

            $product->decrement('current_stock', $quantity);

            // Sale journal entry
            $saleEntry = JournalEntry::create([
                'sale_id' => $sale->id,
                'entry_date' => now()->toDateString(),
                'description' => "Sale of {$product->name} — {$quantity} units",
                'entry_type' => 'sale',
            ]);

            JournalEntryLine::insert([
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Cash / Bank',
                    'debit' => $paymentReceived,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Accounts Receivable',
                    'debit' => $dueAmount,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Discount Allowed',
                    'debit' => $discount,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Sales Revenue',
                    'debit' => 0,
                    'credit' => $grossAmount,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'VAT Payable',
                    'debit' => 0,
                    'credit' => $vatAmount,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Cost of Goods Sold',
                    'debit' => $cogs,
                    'credit' => 0,
                ],
                [
                    'journal_entry_id' => $saleEntry->id,
                    'account_name' => 'Inventory',
                    'debit' => 0,
                    'credit' => $cogs,            
                ],
            ]);
        });
    }
}
