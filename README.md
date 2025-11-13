# 📦 Laravel RESTful API - Customers & Invoices Management

A professional RESTful API built with **Laravel**, providing endpoints to manage **Customers** and **Invoices** with authentication using **Laravel Sanctum**.  
This project also includes an **admin setup route**, filtering, pagination, and structured API versioning.

---

## 🚀 Features

-  **Authentication** using Laravel Sanctum   
-  **Customer management** (CRUD operations)  
-  **Invoice management** with bulk insert and filtering  
-  **Request validation** with Form Requests  
-  **Eloquent Resources** for consistent JSON responses  
-  **Filtering system** for Customers and Invoices  
-  **Modular controllers & clean architecture**

---

## 🧰 Tech Stack

| Tool / Library | Purpose |
|----------------|----------|
| **Laravel 10+** | PHP Framework |
| **Laravel Sanctum** | API authentication |
| **MySQL / SQLite** | Database |
| **Composer** | Dependency management |
| **Postman** | API testing |

---

## ⚙️ Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/3laaElsadany/Laravel_CustomerBilling_API.git
   cd Laravel_CustomerBilling_API
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create `.env` file**
   ```bash
   cp .env.example .env
   ```

4. **Generate the application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure your database** in `.env`  
   Example:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Run the server**
   ```bash
   php artisan serve
   ```

---

## 👑 Admin Setup

Initialize the admin account and get an access token:

**GET** `http://127.0.0.1:8000/setup`

Response:
```json
{
  "message": "Admin setup completed successfully.",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@admin.com"
  },
  "token": "your_sanctum_token_here"
}
```

Use this token as a Bearer token in all authenticated requests.

---

## 🧾 API Endpoints

### 🔐 Authentication

| Method | Endpoint | Description |
|--------|-----------|-------------|
| `GET` | `/setup` | Create admin and get token |

### 👥 Customers

| Method | Endpoint | Description |
|--------|-----------|-------------|
| `GET` | `/api/v1/customers` | List all customers |
| `POST` | `/api/v1/customers` | Create new customer |
| `GET` | `/api/v1/customers/{id}` | Show specific customer |
| `PUT/PATCH` | `/api/v1/customers/{id}` | Update customer |
| `DELETE` | `/api/v1/customers/{id}` | Delete customer |

### 💰 Invoices

| Method | Endpoint | Description |
|--------|-----------|-------------|
| `GET` | `/api/v1/invoices` | List all invoices |
| `GET` | `/api/v1/invoices/{id}` | Show invoice |
| `POST` | `/api/v1/invoices/bulk-insert` | Bulk insert invoices |

---

## 🧪 Testing

You can use **Postman** to test the API endpoints.  
Ensure to include the `Authorization` header:

```
Authorization: Bearer <your_token>
```
---
