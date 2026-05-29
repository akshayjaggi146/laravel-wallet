# Wallet-Based Order and Withdrawal System

## Overview

This is a simple Laravel application that simulates a wallet system where users can:

* Add money to their wallet
* View wallet balance
* Purchase products using wallet balance
* Request withdrawals
* Track wallet transaction history

Withdrawal requests are processed in the background using a Laravel scheduled command.

---

## Tech Stack

* Laravel
* MySQL
* REST APIs

---

## Setup Instructions

### 1. Clone the Project

```bash
git clone <repository-url>
cd wallet-system
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

Copy `.env.example` to `.env`

```bash
cp .env.example .env
```

Update database credentials in `.env`.

```env
DB_DATABASE=wallet_system
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed Sample Products

```bash
php artisan db:seed
```

### 7. Start Application

```bash
php artisan serve
```

### 8. Start Scheduler (Required for Withdrawal Processing)

```bash
php artisan schedule:work
```

---

## Main Features

### Wallet

* Add money to wallet
* View current wallet balance

### Products & Orders

* View available products
* Purchase products using wallet balance
* Order status tracking

### Withdrawals

* Create withdrawal requests
* Withdrawal requests are stored as `pending`
* Background process automatically handles pending withdrawals

### Transaction Logs

Every wallet-related activity is recorded:

* Wallet top-up
* Order payment
* Withdrawal processing

This provides a complete audit trail of wallet balance changes.

---

## Available APIs

### Products

```http
GET /api/products
```

### Wallet

```http
GET /api/wallet/balance/{userId}

POST /api/wallet/add-money

GET /api/wallet/transactions/{userId}
```

### Orders

```http
POST /api/orders

GET /api/orders
```

### Withdrawals

```http
POST /api/withdrawals

GET /api/withdrawals
```

---

## Background Processing

Pending withdrawals are processed by a Laravel scheduled command:

```bash
php artisan withdrawals:process
```

The scheduler runs this command automatically and updates:

* Wallet balance
* Withdrawal status
* Transaction logs

---

## Notes

* Database transactions are used to maintain data consistency.
* Row-level locking (`lockForUpdate`) is used to prevent concurrent wallet updates.
* All wallet balance changes are recorded in the transaction log for auditing purposes.
