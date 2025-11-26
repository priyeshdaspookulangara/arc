# ARCA ERP API Documentation

## Authentication

### POST /auth/register
Register a new user.
- **Request Body:**
  ```json
  {
    "name": "John Doe",
    "email": "john.doe@example.com",
    "password": "password123"
  }
  ```
- **Response:**
  ```json
  {
    "success": true,
    "message": "User registered successfully"
  }
  ```

### POST /auth/login
Login a user.
- **Request Body:**
  ```json
  {
    "email": "john.doe@example.com",
    "password": "password123"
  }
  ```
- **Response:**
  ```json
  {
    "success": true,
    "message": "Login successful",
    "data": {
      "token": "jwt-token-123",
      "user": {
        "id": 1,
        "name": "John Doe",
        "role": "user"
      }
    }
  }
  ```

### GET /auth/me
Get the current user's information and permissions.
- **Response:**
  ```json
  {
    "success": true,
    "message": "User data",
    "data": {
      "role": "user",
      "permissions": [
        "GL.VIEW",
        "GL.JOURNAL.CREATE",
        "AP.INVOICE.READ"
      ]
    }
  }
  ```

## FinanceCore

### General Ledger (GL)
- **POST /finance/gl/add-account:** Add a new account to the chart of accounts.
- **POST /finance/gl/journal-entry:** Create a new journal entry.
- **GET /finance/gl/chart:** Get the chart of accounts.
- **GET /finance/gl/trial-balance:** Get the trial balance.
- **GET /finance/gl/pnl:** Get the profit and loss statement.
- **GET /finance/gl/balance-sheet:** Get the balance sheet.

### Accounts Payable (AP)
- **POST /finance/ap/vendor/create:** Create a new vendor.
- **POST /finance/ap/invoice/create:** Create a new vendor invoice.
- **POST /finance/ap/payment/create:** Create a new payment.
- **GET /finance/ap/vendors:** Get a list of vendors.
- **GET /finance/ap/aging:** Get the accounts payable aging report.

### Accounts Receivable (AR)
- **POST /finance/ar/customer/create:** Create a new customer.
- **POST /financear/invoice/create:** Create a new customer invoice.
- **POST /finance/ar/receipt/create:** Create a new receipt.
- **GET /finance/ar/customers:** Get a list of customers.
- **GET /finance/ar/aging:** Get the accounts receivable aging report.

... and so on for the other modules.
