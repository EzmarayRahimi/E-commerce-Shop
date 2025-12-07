# E-commerce Shop - React + PHP + MySQL

A complete, beginner-friendly e-commerce application built with React, TailwindCSS, PHP, and MySQL.

## Project Structure

```
ecommerce-shop/
├── frontend/               # React application
│   ├── public/
│   │   └── assets/
│   │       └── images/    # Product images
│   └── src/
│       ├── components/    # Reusable components
│       ├── pages/         # Page components
│       ├── context/       # React context (cart, auth)
│       └── services/      # API calls
├── backend/               # PHP API
│   ├── api/              # API endpoints
│   ├── config/           # Database configuration
│   ├── uploads/          # Uploaded product images
│   └── index.php         # Entry point
└── database/             # SQL files
    └── ecommerce.sql     # Database schema + sample data
```

## Setup Instructions for Laragon

### 1. Install Laragon
- Download and install Laragon from https://laragon.org/
- Make sure Apache, PHP, and MySQL are enabled

### 2. Database Setup
1. Start Laragon
2. Click "Database" → Open HeidiSQL or phpMyAdmin
3. Create a new database named `ecommerce_shop`
4. Import the file: `database/ecommerce.sql`

### 3. Backend Setup
1. Copy the entire project to Laragon's `www` folder:
   - Default path: `C:\laragon\www\ecommerce-shop`
2. The backend will be accessible at: `http://localhost/ecommerce-shop/backend`

### 4. Frontend Setup
1. Open terminal in the `frontend` folder
2. Install dependencies:
   ```
   npm install
   ```
3. Start the development server:
   ```
   npm start
   ```
4. Frontend will open at: `http://localhost:3000`

### 5. Download Product Images
Product images are included in the SQL file as sample data. The images will be referenced from the `public/assets/images` folder.

## Default Admin Credentials
- Email: admin@shop.com
- Password: password123

## Default User Credentials
- Email: user@shop.com
- Password: password123

## Features

### Frontend
- ✅ Homepage with hero section and featured products
- ✅ Product listing with search, filter, and pagination
- ✅ Product details page with image gallery
- ✅ Shopping cart (add, remove, update quantity)
- ✅ User authentication (login/register)
- ✅ Admin panel for product management
- ✅ Fully responsive design with TailwindCSS

### Backend
- ✅ RESTful API endpoints
- ✅ Session-based authentication
- ✅ PDO with prepared statements
- ✅ File upload handling
- ✅ CORS enabled for local development

## API Endpoints

### Products
- GET `/api/products.php` - Get all products
- GET `/api/products.php?id=1` - Get single product
- POST `/api/products.php` - Create product (admin)
- PUT `/api/products.php` - Update product (admin)
- DELETE `/api/products.php` - Delete product (admin)

### Authentication
- POST `/api/auth.php?action=register` - Register user
- POST `/api/auth.php?action=login` - Login user
- POST `/api/auth.php?action=logout` - Logout user
- GET `/api/auth.php?action=check` - Check session

### Cart
- GET `/api/cart.php` - Get cart items
- POST `/api/cart.php` - Add to cart
- PUT `/api/cart.php` - Update cart item
- DELETE `/api/cart.php` - Remove from cart

## Technologies Used

- **Frontend**: React 18, TailwindCSS, React Router
- **Backend**: PHP 8, MySQL, PDO
- **Development**: Laragon (Apache, MySQL)

## Notes for University Thesis

This project demonstrates:
1. Modern frontend development with React and component-based architecture
2. RESTful API design principles
3. Secure database operations with prepared statements
4. Session-based authentication
5. Responsive web design with TailwindCSS
6. File upload handling
7. CRUD operations
8. State management with React Context API

All code is well-commented and follows best practices for readability and maintainability.
