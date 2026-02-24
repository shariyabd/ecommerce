<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Index on sales.sale_date — used heavily in date-range filters and GROUP BY
        Schema::table('sales', function (Blueprint $table) {
            $table->index('sale_date');
            $table->index(['sale_date', 'product_id']); // composite for report joins
        });

        // Index on journal_entries.entry_date — used in date-range filters
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->index('entry_date');
            $table->index('entry_type');
        });

        // Index on journal_entry_lines.account_name — useful for account-level queries
        Schema::table('journal_entry_lines', function (Blueprint $table) {
            $table->index('account_name');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex(['sale_date']);
            $table->dropIndex(['sale_date', 'product_id']);
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex(['entry_date']);
            $table->dropIndex(['entry_type']);
        });

        Schema::table('journal_entry_lines', function (Blueprint $table) {
            $table->dropIndex(['account_name']);
        });
    }
};
