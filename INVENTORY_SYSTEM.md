# Inventory Management System

A Laravel-based Inventory Management System with **double-entry accounting journal entries** and **date-wise financial reporting**. The system tracks products, records sales with discount/VAT calculations, automatically generates proper accounting journal entries for every transaction, and provides a filterable financial report.

---

## Table of Contents

- [Business Scenario](#business-scenario)
- [System Architecture](#system-architecture)
- [Database Schema](#database-schema)
- [How It Works](#how-it-works)
  - [1. Product Entry & Opening Stock](#1-product-entry--opening-stock)
  - [2. Sale Recording & Calculations](#2-sale-recording--calculations)
  - [3. Journal Entry Generation](#3-journal-entry-generation)
  - [4. Date-wise Financial Report](#4-date-wise-financial-report)
- [Worked Example](#worked-example)
- [API Routes](#api-routes)

---

## Business Scenario

A product is entered into the system:

| Field           | Value    |
|-----------------|----------|
| Purchase Price  | 100 TK   |
| Sell Price      | 200 TK   |
| Opening Stock   | 50 units |

A sale is then recorded:

| Field              | Value    |
|--------------------|----------|
| Sold Quantity       | 10 units |
| Discount Given      | 50 TK    |
| VAT Rate            | 5%       |
| Customer Payment    | 1,000 TK |
| Rest                | Due      |

---

## System Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                        User Interface                            │
│  (Product Form • Sale Form • Journal Entries • Financial Report) │
└─────────────┬──────────────────────────────────────┬─────────────┘
              │                                      │
              ▼                                      ▼
┌─────────────────────────┐          ┌──────────────────────────────┐
│   ProductController     │          │      SaleController          │
│  • create product       │          │  • record sale               │
│  • opening stock entry  │          │  • calculate amounts         │
│                         │          │  • generate journal entries  │
└─────────┬───────────────┘          └──────────┬───────────────────┘
          │                                     │
          ▼                                     ▼
┌──────────────────────────────────────────────────────────────────┐
│                    Database (MySQL)                               │
│  products │ sales │ journal_entries │ journal_entry_lines         │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                                  ▼
                    ┌──────────────────────────┐
                    │    ReportController       │
                    │  • date-wise report       │
                    │  • journal entries view   │
                    └──────────────────────────┘
```

---

## Database Schema

### `products`

| Column          | Type           | Description               |
|-----------------|----------------|---------------------------|
| `id`            | bigint (PK)    | Auto-increment ID         |
| `name`          | string         | Product name              |
| `purchase_price`| decimal(12,2)  | Cost price per unit       |
| `sell_price`    | decimal(12,2)  | Selling price per unit    |
| `opening_stock` | integer        | Initial stock quantity    |
| `current_stock` | integer        | Live stock after sales    |

### `sales`

| Column             | Type           | Description                          |
|--------------------|----------------|--------------------------------------|
| `id`               | bigint (PK)    | Auto-increment ID                    |
| `product_id`       | FK → products  | Related product                      |
| `quantity`         | integer        | Units sold                           |
| `unit_price`       | decimal(12,2)  | Sell price per unit (at time of sale) |
| `gross_amount`     | decimal(12,2)  | `quantity × unit_price`              |
| `discount`         | decimal(12,2)  | Flat discount applied                |
| `net_amount`       | decimal(12,2)  | `gross_amount − discount`            |
| `vat_rate`         | decimal(5,2)   | VAT percentage                       |
| `vat_amount`       | decimal(12,2)  | `net_amount × (vat_rate / 100)`      |
| `total_amount`     | decimal(12,2)  | `net_amount + vat_amount`            |
| `payment_received` | decimal(12,2)  | Amount paid by customer              |
| `due_amount`       | decimal(12,2)  | `total_amount − payment_received`    |
| `sale_date`        | date           | Date of the sale                     |

### `journal_entries`

| Column        | Type                | Description                              |
|---------------|---------------------|------------------------------------------|
| `id`          | bigint (PK)         | Auto-increment ID                        |
| `sale_id`     | FK → sales (nullable)| Linked sale (null for opening stock)    |
| `entry_date`  | date                | Date of the journal entry                |
| `description` | string              | Human-readable description               |
| `entry_type`  | string              | `'opening_stock'` or `'sale'`            |

### `journal_entry_lines`

| Column             | Type               | Description                     |
|--------------------|--------------------|---------------------------------|
| `id`               | bigint (PK)        | Auto-increment ID               |
| `journal_entry_id` | FK → journal_entries| Parent journal entry           |
| `account_name`     | string             | Account being debited/credited  |
| `debit`            | decimal(12,2)      | Debit amount (0 if credit line) |
| `credit`           | decimal(12,2)      | Credit amount (0 if debit line) |

---

## How It Works

### 1. Product Entry & Opening Stock

**File:** `ProductController@store`

When a new product is created with opening stock, the system:

1. **Creates the Product** record with `current_stock = opening_stock`
2. **Calculates inventory value:** `purchase_price × opening_stock`
3. **Generates an Opening Stock Journal Entry** (if inventory value > 0):

| Account         | Debit               | Credit              |
|-----------------|---------------------|---------------------|
| Inventory       | inventory_value     |                     |
| Owner's Equity  |                     | inventory_value     |

> **Accounting Logic:** The opening stock is an asset (Inventory) funded by the owner's investment (Owner's Equity). This follows the accounting equation: **Assets = Liabilities + Equity**.

---

### 2. Sale Recording & Calculations

**File:** `SaleController@store`

When a sale is submitted, the system calculates all financial figures **server-side** using the product's sell price:

```
Gross Amount   = quantity × sell_price
Net Amount     = Gross Amount − discount
VAT Amount     = Net Amount × (vat_rate / 100)
Total Amount   = Net Amount + VAT Amount
Due Amount     = Total Amount − payment_received
COGS           = quantity × purchase_price
```

**Validation** (via `StoreSaleRequest`):
- Quantity must not exceed `current_stock`
- Payment cannot exceed total amount
- All monetary values must be ≥ 0
- VAT rate must be between 0–100%

The entire operation (sale creation, stock update, journal entries) runs inside a **database transaction** for data integrity.

---

### 3. Journal Entry Generation

**File:** `SaleController@store`

For each sale, the system automatically generates a **complete double-entry journal entry** with the following lines:

#### Sale Revenue Entry

| Account              | Debit          | Credit         | Condition                    |
|----------------------|----------------|----------------|------------------------------|
| Cash / Bank          | payment_received |              | If payment_received > 0     |
| Accounts Receivable  | due_amount     |                | If due_amount > 0           |
| Discount Allowed     | discount       |                | If discount > 0             |
| Sales Revenue        |                | gross_amount   | Always                      |
| VAT Payable          |                | vat_amount     | If vat_amount > 0           |

#### COGS (Cost of Goods Sold) Entry

| Account              | Debit          | Credit         |
|----------------------|----------------|----------------|
| Cost of Goods Sold   | COGS           |                |
| Inventory            |                | COGS           |

> **Key Principle:** Every journal entry is **self-balancing** — Total Debits = Total Credits. Both entries are stored under a single `JournalEntry` record with `entry_type = 'sale'`.

---

### 4. Date-wise Financial Report

**File:** `ReportController@index`

The financial report aggregates all sales data **grouped by date**, with optional date-range filtering:

#### Query Parameters

| Parameter   | Type   | Description                 |
|-------------|--------|-----------------------------|
| `from_date` | date   | Start date (inclusive)      |
| `to_date`   | date   | End date (inclusive)        |

#### Report Columns (per date)

| Column            | Description                                     |
|-------------------|-------------------------------------------------|
| Total Sales       | Sum of `gross_amount`                           |
| Total Discount    | Sum of `discount`                               |
| Total Net Sales   | Sum of `net_amount`                             |
| Total VAT         | Sum of `vat_amount`                             |
| Total Amount      | Sum of `total_amount` (what customer owes)       |
| Total Received    | Sum of `payment_received`                       |
| Total Due         | Sum of `due_amount`                             |
| Total COGS        | Sum of `quantity × purchase_price` (expense)     |

The report also computes **Grand Totals** across all dates in the filtered range.

#### Journal Entries View

**File:** `ReportController@journalEntries`

A separate view lists all journal entries with their debit/credit lines, also filterable by date range. This allows auditing each transaction's accounting impact.

---

## Worked Example

Using the business scenario above:

### Step 1: Add Product

**Input:**
- Name: "Product A"
- Purchase Price: 100 TK
- Sell Price: 200 TK
- Opening Stock: 50 units

**Opening Stock Journal Entry:**

| # | Account        | Debit       | Credit      |
|---|----------------|-------------|-------------|
| 1 | Inventory      | 5,000.00 TK |            |
| 2 | Owner's Equity |             | 5,000.00 TK|

> Inventory value = 100 × 50 = **5,000 TK**

---

### Step 2: Record Sale

**Input:**
- Quantity: 10 units
- Discount: 50 TK
- VAT Rate: 5%
- Payment Received: 1,000 TK

**Server-side Calculations:**

```
Gross Amount   = 10 × 200                 = 2,000.00 TK
Discount       =                            =    50.00 TK
Net Amount     = 2,000 − 50               = 1,950.00 TK
VAT Amount     = 1,950 × 5%               =    97.50 TK
Total Amount   = 1,950 + 97.50            = 2,047.50 TK
Payment Received =                          = 1,000.00 TK
Due Amount     = 2,047.50 − 1,000         = 1,047.50 TK
COGS           = 10 × 100                 = 1,000.00 TK
```

**Stock Update:** 50 → 40 units

---

### Step 3: Auto-generated Journal Entry

**Sale Revenue Entry:**

| # | Account             | Debit         | Credit        |
|---|---------------------|---------------|---------------|
| 1 | Cash / Bank         | 1,000.00 TK   |               |
| 2 | Accounts Receivable | 1,047.50 TK   |               |
| 3 | Discount Allowed    |    50.00 TK    |               |
| 4 | Sales Revenue       |               | 2,000.00 TK   |
| 5 | VAT Payable         |               |    97.50 TK   |

**Verification:** Debits (1,000 + 1,047.50 + 50) = **2,097.50** = Credits (2,000 + 97.50) = **2,097.50** ✅

**COGS Entry:**

| # | Account              | Debit         | Credit        |
|---|----------------------|---------------|---------------|
| 6 | Cost of Goods Sold   | 1,000.00 TK   |               |
| 7 | Inventory            |               | 1,000.00 TK   |

**Verification:** Debit 1,000 = Credit 1,000 ✅

---

### Step 4: Financial Report

For the sale date, the report row would show:

| Date       | Total Sales | Discount | Net Sales  | VAT     | Total Amount | Received   | Due        | COGS       |
|------------|-------------|----------|------------|---------|--------------|------------|------------|------------|
| 2026-02-24 | 2,000.00    | 50.00    | 1,950.00   | 97.50   | 2,047.50     | 1,000.00   | 1,047.50   | 1,000.00   |

---

## API Routes

All inventory routes are under the `/inventory` prefix and require SSO authentication.

| Method | URI                                | Action                    | Description                        |
|--------|------------------------------------|---------------------------|------------------------------------|
| GET    | `/inventory/products`              | `ProductController@index` | List all products                  |
| GET    | `/inventory/products/create`       | `ProductController@create`| Show product creation form         |
| POST   | `/inventory/products`              | `ProductController@store` | Store new product + journal entry  |
| GET    | `/inventory/sales/create/{product}`| `SaleController@create`   | Show sale form for a product       |
| POST   | `/inventory/sales`                 | `SaleController@store`    | Record sale + journal entries      |
| GET    | `/inventory/journal-entries`       | `ReportController@journalEntries` | View all journal entries |
| GET    | `/inventory/reports`               | `ReportController@index`  | Date-wise financial report         |
