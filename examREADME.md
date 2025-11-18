# Sales System

##  Description / Overview
The **Sales System** is a web-based application designed to manage and track sales transactions, products, and customer information efficiently.  
It provides an organized dashboard for admins to monitor sales performance, update product inventory, and manage customer records through a clean and user-friendly interface.

---

##  Objectives
- To develop a simple and efficient sales management system.
- To provide CRUD (Create, Read, Update, Delete) operations for customers and products.
- To record and view all completed sales transactions.
- To enhance user experience through a responsive and intuitive web design.
- To apply PHP, Laravel, and database integration for real-world system development.

---

##  Features / Functionality
###  Customers Module
- Add, view, edit, and delete customer information.
- View total sales per customer.

###  Sales Module
- Create new sales transactions.
- Display list of all sales with ID, customer name, date, total amount, and status.
- View detailed sale information.

###  Products Module
- Manage products with fields like SKU, name, price, and stock.
- Edit or delete existing products.
- Update product availability status.

### Authentication
- Login system for admin users.
- Default credentials provided for system access.

---
##  Installation Instructions
1. **Clone or Download the Project**
git clone https://github.com/Mh3lm4r/SalesSystem.git

2. **Navigate to the Project Directory**
cd sales-system

3. **Install Dependencies**
composer install
npm install

4. **Set Up Environment File**
cp .env.example .env
-Update your database credentials in the .env file.

5.  **Run Database Migrations**
php artisan migrate
php artisan db:seed

6. **Start the Development Server**
php artisan serve

7.  **Access the Application**
Open your browser and go to:
http://127.0.0.1:8000

## Usage
1.**Go to the Login Page and sign in using the default credentials:**
-Email: admin@example.com
-Password: password

2.**Use the navigation bar to access:**
-Sales – to view and manage all transactions
-Products – to add or modify product details
-Customers – to view customer information and sales history

3.**Click + New Sale, + New Product, or + New Customer to add new records.**

## Code Snippet
### Adding a New Product (Controller)
public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'sku' => 'required|unique:products',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
    ]);

    Product::create([
        'name' => $request->name,
        'sku' => $request->sku,
        'price' => $request->price,
        'stock' => $request->stock,
        'status' => 'Active',
    ]);

    return redirect()->route('products.index')->with('success', 'Product added successfully!');
}

### Displaying Sales Table (Blade Template)
<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Customer</th>
      <th>Date</th>
      <th>Total Amount</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($sales as $sale)
    <tr>
      <td>#{{ $sale->id }}</td>
      <td>{{ $sale->customer->name }}</td>
      <td>{{ $sale->created_at->format('M d, Y') }}</td>
      <td>${{ number_format($sale->total_amount, 2) }}</td>
      <td><span class="badge bg-success">Completed</span></td>
      <td>
        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-primary btn-sm">
          <i class="fa fa-eye"></i>
        </a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

### Login Function (Controller)
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        return redirect()->intended('/sales');
    }

    return back()->withErrors(['email' => 'Invalid credentials.']);
}
--- 

## Contributors

 - *Soriano, Mhelmar B.*

 - Developed for DMMMSU System Integration and Architecture 2 (AY 2025-26).


