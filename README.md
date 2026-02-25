#  Ecommerce Application (SSO Client)

A Laravel 11 inventory management system with centralized **Single Sign-On (SSO)** authentication, product management, sales tracking, and automated journal entry reporting.

This application uses a central **Auth Server** for authentication via OAuth2 Authorization Code Flow.

---

#  Features

- Single Sign-On authentication via Auth Server
- Product & inventory management
- Sales tracking with discount and VAT calculation
- Automatic journal entries
- Opening stock accounting
- Token-based OAuth authentication
- Database queue & cache support
- Laravel 11 architecture

---

#  Tech Stack

- Laravel 11
- OAuth2 Authorization Code Flow
- MySQL
- Vite Asset Bundler
- Inventory Accounting System

---

# Requirements

Make sure your system has:

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm
- MySQL / MariaDB
- Git

---

# Important — Setup Order

You **must run the Auth Server first** before setting up this application.

Auth Server URL:

```
http://127.0.0.1:8000
```

This app requires:

- SSO Client ID
- SSO Client Secret

Generated from Auth Server.

---

# ⚡ Installation Guide (Complete Setup)

Follow all steps carefully.

---

## 1️ Clone Repository

```bash
git clone git@github.com:shariyabd/ecommerce.git
cd ecommerce
```

---

## 2️ Install Dependencies

```bash
composer install
npm install
```

---

## 3 Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

---

## 4 Configure Application URL

Update `.env`:

```env
APP_URL=http://127.0.0.1:8001
```

---

## 5 Create Database

Create database manually:

```sql
CREATE DATABASE ecommerce_app;
```

---

## 6 Configure Database Connection

Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## 7 Configure SSO Connection (Required)

Update `.env`:

```env
SSO_HOST=http://127.0.0.1:8000
SSO_CLIENT_ID=your-client-id
SSO_CLIENT_SECRET=your-client-secret
SSO_CALLBACK_URL=http://127.0.0.1:8001/auth/callback
```

---

# 🔑 How to Get `SSO_CLIENT_ID` and `SSO_CLIENT_SECRET`

You obtain these from the **Auth Server**.

### Option 1 — Seeder (Recommended)

Run on Auth Server:

```bash
php artisan db:seed
```

Copy the generated:

```
Client ID
Client Secret
```

---

### Option 2 — Create Client Manually

```bash
php artisan sso:clients create \
--name="Ecommerce App" \
--redirect="http://127.0.0.1:8001/auth/callback"
```

---

### Option 3 — Refresh Client Secret

```bash
php artisan sso:clients refresh-secret --id=CLIENT_ID
```

---

## 8 Create Required Tables

This project uses:

- database queue
- database cache

Generate tables:

```bash
php artisan cache:table
php artisan queue:table
php artisan migrate
```

---

## 9️⃣ Seed Inventory Demo Data

```bash
php artisan db:seed --class=InventorySeeder
```

This creates:

- Sample product
- Opening stock entry
- Sale record
- Journal entries
- Inventory update

### Sample Data Created

| Item | Value |
|---|---|
| Product | Sample Product |
| Opening Stock | 50 units |
| Purchase Price | 100 |
| Sell Price | 200 |
| Sale Quantity | 10 units |
| Discount | 50 |
| VAT | 5% |

---



## 10 Link Storage (Recommended)

```bash
php artisan storage:link
```

---

## 11 Run Application

```bash
php artisan serve --port=8001
```

Application runs at:

```
http://127.0.0.1:8001
```

---

#  Authentication Flow

1. User visits Ecommerce app
2. Click login
3. Redirect → Auth Server
4. User authenticates once
5. Auth Server returns authorization code
6. App exchanges code → access token
7. User logged in

---

#  Inventory Accounting Workflow

The system automatically:

- Records opening stock
- Updates product inventory
- Calculates cost of goods sold
- Records journal entries
- Handles VAT and discounts
- Tracks payment and due amount

Journal entries include:

- Inventory
- Owner Equity
- Sales Revenue
- VAT Payable
- Cost of Goods Sold
- Accounts Receivable

---

#  OAuth Callback URL

Must match Auth Server configuration exactly:

```
http://127.0.0.1:8001/auth/callback
```

Mismatch causes authentication failure.

---

# ⚠️ Important Notes

- Auth Server must run first.
- Redirect URL must match exactly.
- Client secret should never be committed.
- Never commit `.env` file.
- Use HTTPS in production.

---

#  Troubleshooting

## Clear Cache

```bash
php artisan optimize:clear
```

---

## Reset Database

```bash
php artisan migrate:fresh --seed
```

---

## Permission Issues (Linux)

```bash
chmod -R 775 storage bootstrap/cache
```

---

## OAuth Login Not Working

Check:

- Auth Server running
- Correct client ID
- Correct client secret
- Callback URL match
- Session configuration

---

# Production Deployment Notes

Before production:

- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Use HTTPS
- Configure secure session cookies
- Configure queue workers
- Use production database credentials

---

# 👨‍💻 Author

Laravel SSO Ecommerce Client Application.

---

