# 💰 Expense Tracker

## 📌 Project Overview

Expense Tracker is a REST API-based backend application built using Laravel.
It allows users to manage daily expenses, track income, set monthly budgets, and generate financial reports.

---

## 🚀 Features

### 🔐 Authentication

* User Registration
* User Login (Laravel Sanctum Token-based)

### 💸 Expense Management

* Add Expense
* List Expenses (user-wise)
* Delete Expense
* Category-based classification

### 💰 Income Management

* Add Income
* Track income sources

### 🎯 Budget Management

* Set monthly budget
* Update existing budget

### 📊 Reports & Analytics

* Monthly Expense Summary
* Budget vs Expense comparison
* Category-wise Expense Report
* Pie Chart Data (React ready)
* Daily Expense Trend

---

## 🛠️ Tech Stack

* Backend: Laravel (PHP)
* Database: MySQL / MariaDB
* Authentication: Laravel Sanctum
* API Type: REST API

---

## 📂 Project Structure

```id="9s6m2p"
app/
 ├── Models/
 ├── Http/
 │    ├── Controllers/
 │    └── Middleware/

routes/
 ├── api.php

database/
 ├── migrations/
```

---

## 🗄️ Database Tables

* users
* categories
* expenses
* incomes
* budgets

---

## 📊 Database Relationships Flowchart

```id="flow123"
                    ┌──────────────┐
                    │    Users     │
                    │--------------│
                    │ id (PK)      │
                    │ name         │
                    │ email        │
                    └──────┬───────┘
                           │ 1
          ┌────────────────┼────────────────┐
          │                │                │
     hasMany          hasMany          hasMany
          │                │                │
          ▼                ▼                ▼

   ┌──────────────┐  ┌──────────────┐  ┌──────────────┐
   │   Expenses   │  │   Incomes    │  │   Budgets    │
   │--------------│  │--------------│  │--------------│
   │ id (PK)      │  │ id (PK)      │  │ id (PK)      │
   │ user_id (FK) │  │ user_id (FK) │  │ user_id (FK) │
   │ category_id  │  │ amount       │  │ amount       │
   │ amount       │  │ source       │  │ month        │
   │ date         │  │ date         │  │ year         │
   └──────┬───────┘  └──────────────┘  └──────────────┘
          │
          │ belongsTo
          ▼
   ┌──────────────┐
   │  Categories  │
   │--------------│
   │ id (PK)      │
   │ name         │
   │ type         │
   └──────────────┘
```

---

## 🔗 Relationships Summary

* User → hasMany → Expenses
* User → hasMany → Incomes
* User → hasMany → Budgets
* Expense → belongsTo → User
* Expense → belongsTo → Category
* Category → hasMany → Expenses
* Income → belongsTo → User
* Budget → belongsTo → User

---

## 🎯 Budget Logic

* User sets monthly budget
* System compares total expenses

```id="logic1"
Total Expenses vs Budget
```

### Output:

* Within Budget ✅
* Over Budget ❌

---

## 📈 Reports APIs

* Monthly Summary
* Category-wise Report
* Pie Chart Data
* Daily Trend

---

## ⚙️ Installation

```bash id="inst123"
git clone <repo-url>
cd expense-tracker
composer install
cp .env.example .env
php artisan key:generate
```

---

## 🗄️ Database Setup

```sql id="db123"
CREATE DATABASE expense_tracker;
```

```id="env123"
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=your_password
```

```bash id="mig123"
php artisan migrate
```

---

## ▶️ Run Project

```bash id="run123"
php artisan serve
```

---

## 🔐 Authentication

```id="auth123"
Authorization: Bearer {token}
```

---

## 📡 API Endpoints

### Auth

* POST /api/register
* POST /api/login

### Expenses

* POST /api/expenses
* GET /api/expenses
* DELETE /api/expenses/{id}

### Budget

* POST /api/budget

### Reports

* GET /api/reports/monthly
* GET /api/reports/category-wise
* GET /api/reports/pie-chart
* GET /api/reports/daily-trend

---

## 🧩 Frontend (Upcoming)

* React Dashboard
* Charts (Pie, Line)
* Budget UI

---

## 👨‍💻 Author

Pratap Pawar
