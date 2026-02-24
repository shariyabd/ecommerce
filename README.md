# Ecommerce Application

A Laravel 11 inventory management application with SSO authentication, product management, sales tracking, and journal entry reporting.

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL
- A running [Auth Server](http://127.0.0.1:8000) (SSO provider)

## Setup

### 1. Clone the repository

```bash
git clone git@github.com:shariyabd/ecommerce.git
cd ecommerce
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and update the following values:

**Database:**
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

**SSO (Auth Server):**
```dotenv
SSO_HOST=http://127.0.0.1:8000
SSO_CLIENT_ID=your_client_id
SSO_CLIENT_SECRET=your_client_secret
SSO_CALLBACK_URL=http://127.0.0.1:8001/auth/callback
```

> Get `SSO_CLIENT_ID` and `SSO_CLIENT_SECRET` by registering this application as an OAuth client on the Auth Server.

### 4. Create the database

```sql
CREATE DATABASE ecommerce_app;
```

### 5. Run migrations and seed

```bash
php artisan migrate
php artisan db:seed --class=InventorySeeder
```

### 6. Run the application

```bash
# Terminal 1 – Laravel server
php artisan serve --port=8001

# Terminal 2 – Vite dev server
npm run dev
```

Or run everything at once:

```bash
composer run dev
```

The app will be available at **http://127.0.0.1:8001**.
