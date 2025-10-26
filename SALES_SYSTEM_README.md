# Sales System

A comprehensive Laravel-based sales management system with full CRUD functionality for sales, products, and customers.

## Features

### Sales Management
- Create, view, edit, and delete sales
- Add multiple products to each sale
- Automatic total calculation including tax and discounts
- Stock management (automatically reduces stock when sales are created)
- Sale status tracking (pending, completed, cancelled)
- Sales history and reporting

### Product Management
- Complete product catalog with SKU, pricing, and inventory tracking
- Stock quantity management
- Product activation/deactivation
- Product search and filtering

### Customer Management
- Customer database with contact information
- Address management
- Sales history per customer
- Customer relationship tracking

### User Interface
- Modern, responsive Bootstrap 5 design
- Intuitive navigation with Font Awesome icons
- Real-time form validation
- Dynamic sale item management
- Professional sales receipts and summaries

## Installation

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Configuration**
   - Update your `.env` file with database credentials
   - Run migrations: `php artisan migrate`
   - Seed sample data: `php artisan db:seed`

4. **Start Development Server**
   ```bash
   php artisan serve
   ```

## Database Structure

### Tables
- `users` - System users/salespeople
- `products` - Product catalog
- `customers` - Customer information
- `sales` - Sales transactions
- `sale_items` - Individual items within each sale

### Key Relationships
- Sales belong to customers and users
- Sale items belong to sales and products
- Products have many sale items
- Customers have many sales

## Usage

### Creating a Sale
1. Navigate to Sales → New Sale
2. Select a customer
3. Add products with quantities
4. Set tax and discount amounts
5. Add notes if needed
6. Save the sale

### Managing Products
1. Go to Products section
2. Create new products with SKU, price, and stock
3. Edit existing products
4. Monitor stock levels

### Customer Management
1. Access Customers section
2. Add new customers with contact details
3. View customer sales history
4. Edit customer information

## Key Features

### Stock Management
- Automatic stock reduction when sales are completed
- Stock validation before allowing sales
- Stock restoration when sales are deleted or edited

### Financial Calculations
- Automatic subtotal calculation
- Tax and discount application
- Real-time total updates in the UI

### Data Integrity
- Foreign key constraints
- Validation rules
- Transaction rollback on errors

## Default Login
- Email: admin@example.com
- Password: password

## Sample Data
The seeder creates:
- 5 additional users
- 20 sample products
- 15 sample customers
- 30 sample sales with random items

## Technology Stack
- Laravel 11
- PHP 8.2+
- MySQL/PostgreSQL/SQLite
- Bootstrap 5
- Font Awesome 6
- JavaScript (Vanilla)

## File Structure
```
app/
├── Models/
│   ├── Sale.php
│   ├── SaleItem.php
│   ├── Product.php
│   └── Customer.php
├── Http/Controllers/
│   ├── SalesController.php
│   ├── ProductsController.php
│   └── CustomersController.php
resources/views/
├── layouts/app.blade.php
├── sales/
├── products/
└── customers/
database/
├── migrations/
└── factories/
```

This sales system provides a complete solution for managing sales transactions, inventory, and customer relationships in a modern, user-friendly interface.
