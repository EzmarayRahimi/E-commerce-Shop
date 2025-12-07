# How to Run the E-commerce Shop

## 🎯 Complete Step-by-Step Guide

This guide will walk you through running the project from scratch.

---

## Prerequisites Check

Before starting, make sure you have:

- [ ] Windows computer
- [ ] At least 500MB free disk space
- [ ] Administrator access (for installing software)

---

## Part 1: Install Required Software (One-Time Setup)

### Step 1: Install Laragon

1. Go to https://laragon.org/download/
2. Download "Laragon Full" (includes everything)
3. Run the installer
4. Click "Next" through all steps
5. Click "Finish"
6. Laragon will open automatically

**What is Laragon?**
Laragon is a portable development environment that includes:
- Apache (web server)
- PHP (programming language)
- MySQL (database)
- HeidiSQL (database manager)

### Step 2: Install Node.js

1. Go to https://nodejs.org/
2. Download the "LTS" version (recommended)
3. Run the installer
4. Click "Next" through all steps
5. Make sure "Add to PATH" is checked
6. Click "Install"
7. Wait for installation to complete
8. **Restart your computer** (important!)

**What is Node.js?**
Node.js is required to run the React frontend and npm (package manager).

---

## Part 2: Place the Project

### Step 3: Copy Project to Laragon

1. Locate your `ecommerce-shop` folder
2. Copy the entire folder
3. Navigate to: `C:\laragon\www\`
4. Paste the folder here
5. Final path should be: `C:\laragon\www\ecommerce-shop\`

**Why this location?**
Laragon serves websites from the `www` folder. This makes your backend accessible at `http://localhost/ecommerce-shop/backend/`

---

## Part 3: Start Laragon

### Step 4: Launch Laragon

1. Open Laragon (if not already open)
2. You'll see the main window with service status
3. Click the big "Start All" button
4. Wait 10-20 seconds
5. Apache should show a green light ✅
6. MySQL should show a green light ✅

**Troubleshooting:**
- If Apache is red: Another program might be using port 80 (like Skype). Close it and restart Laragon.
- If MySQL is red: Port 3306 might be in use. Check Task Manager for other MySQL instances.

---

## Part 4: Create Database

### Step 5: Open HeidiSQL

1. In Laragon, click the "Database" button
2. Select "Open HeidiSQL"
3. HeidiSQL will open and connect automatically
4. You'll see the connection on the left side

### Step 6: Create Database

1. In HeidiSQL, right-click on the left panel (where it shows "Unnamed")
2. Select "Create new" → "Database"
3. In the popup:
   - Name: `ecommerce_shop`
   - Collation: `utf8mb4_general_ci`
4. Click "OK"
5. You'll see `ecommerce_shop` appear in the list

### Step 7: Import Database Schema

1. Click on `ecommerce_shop` to select it
2. Go to menu: File → Run SQL file...
3. Navigate to: `C:\laragon\www\ecommerce-shop\database\`
4. Select `ecommerce.sql`
5. Click "Open"
6. Wait for "Query executed successfully" message
7. Click on `ecommerce_shop` and expand it
8. You should see 6 tables:
   - users
   - categories
   - products
   - cart_items
   - orders
   - order_items

### Step 8: Verify Data

1. Click on the `products` table
2. Click the "Data" tab at the top
3. You should see 18 products listed
4. Click on the `users` table
5. You should see 3 users (admin, user, jane)

**Success!** Your database is ready.

---

## Part 5: Setup Frontend

### Step 9: Open Command Prompt

1. Press `Windows + R` on your keyboard
2. Type: `cmd`
3. Press Enter
4. A black window (Command Prompt) will open

### Step 10: Navigate to Frontend Folder

In the Command Prompt, type this command and press Enter:

```
cd C:\laragon\www\ecommerce-shop\frontend
```

You should see the path change to show you're in the frontend folder.

### Step 11: Install Dependencies

Type this command and press Enter:

```
npm install
```

**What happens now:**
- npm will download all required packages
- This takes 2-3 minutes
- You'll see a progress bar
- Many lines of text will scroll by (this is normal)
- Wait until you see "added X packages" message
- The command prompt will return

**If you see errors:**
- Make sure Node.js is installed
- Make sure you restarted your computer after installing Node.js
- Try: `npm cache clean --force` then `npm install` again

---

## Part 6: Start the Application

### Step 12: Start Frontend Server

In the same Command Prompt, type:

```
npm start
```

**What happens now:**
- React will compile the application
- This takes 30-60 seconds
- You'll see "Compiled successfully!"
- Your default browser will open automatically
- The app will load at: `http://localhost:3000`

**Keep this Command Prompt window open!** Closing it will stop the frontend.

### Step 13: Verify Backend

Open a new browser tab and visit:

```
http://localhost/ecommerce-shop/backend/
```

You should see a page that says "E-commerce API" with a list of endpoints.

**If you see an error:**
- Make sure Laragon is running (green lights)
- Check that the project is in `C:\laragon\www\ecommerce-shop\`

---

## Part 7: Test the Application

### Step 14: Browse the Homepage

1. You should see the homepage with:
   - Navigation bar at top
   - Hero section with "Welcome to ShopHub"
   - Featured products section
   - Footer at bottom

2. Click around:
   - Click "Products" in the navbar
   - Browse the product listing
   - Click on any product to see details

### Step 15: Test Login

1. Click "Login" in the top right
2. Enter:
   - Email: `user@shop.com`
   - Password: `password123`
3. Click "Sign in"
4. You should be redirected to the homepage
5. The navbar should now show "Hi, John Doe"
6. A cart icon should appear

### Step 16: Test Shopping Cart

1. Click on any product
2. On the product detail page, click "Add to Cart"
3. You should see "Added to cart successfully!"
4. The cart icon should show a count badge
5. Click the cart icon
6. You should see your item in the cart
7. Try changing the quantity
8. Try removing the item

### Step 17: Test Admin Panel

1. Click "Logout" in the navbar
2. Click "Login" again
3. Enter:
   - Email: `admin@shop.com`
   - Password: `password123`
4. Click "Sign in"
5. You should see an "Admin" link in the navbar
6. Click "Admin"
7. You should see the admin panel with:
   - "Add Product" button
   - Table of all products
   - Edit and Delete buttons

8. Try adding a product:
   - Click "Add Product"
   - Fill in the form
   - Click "Create Product"
   - Your product should appear in the table

**Success!** Everything is working.

---

## Part 8: Daily Usage

### How to Start the Project (After Initial Setup)

Every time you want to work on the project:

1. **Start Laragon**
   - Open Laragon
   - Click "Start All"
   - Wait for green lights

2. **Start Frontend**
   - Open Command Prompt
   - Type: `cd C:\laragon\www\ecommerce-shop\frontend`
   - Type: `npm start`
   - Wait for browser to open

That's it! The project is now running.

### How to Stop the Project

1. **Stop Frontend**
   - Go to the Command Prompt window
   - Press `Ctrl + C`
   - Type `Y` and press Enter

2. **Stop Laragon**
   - Open Laragon
   - Click "Stop All"

---

## Part 9: Troubleshooting

### Problem: "npm is not recognized"

**Solution:**
1. Make sure Node.js is installed
2. Restart your computer
3. Open a new Command Prompt
4. Try again

### Problem: "Port 3000 already in use"

**Solution:**
1. Close any other React apps
2. Or use a different port:
   ```
   set PORT=3001 && npm start
   ```

### Problem: "Database connection failed"

**Solution:**
1. Make sure Laragon is running
2. Check MySQL is green in Laragon
3. Verify database name is `ecommerce_shop`
4. Check `backend/config/database.php` for correct credentials

### Problem: "Cannot find module"

**Solution:**
1. Delete the `node_modules` folder in frontend
2. Delete `package-lock.json` in frontend
3. Run `npm install` again

### Problem: Images not showing

**Solution:**
- This is normal if you haven't added images
- The app shows placeholders automatically
- Optional: Use `download-images.html` to get images

### Problem: "CORS error" in browser console

**Solution:**
1. Make sure frontend is on `http://localhost:3000`
2. Check `backend/config/cors.php` has correct origin
3. Restart both frontend and Laragon

---

## Part 10: Next Steps

### Explore the Code

1. Open the project in a code editor (VS Code recommended)
2. Read the comments in the code
3. Start with these files:
   - `frontend/src/App.js` - Main app structure
   - `frontend/src/pages/Home.js` - Homepage
   - `backend/api/products.php` - API example

### Customize the Project

1. Change colors in `frontend/tailwind.config.js`
2. Add your own products via Admin Panel
3. Modify text content in the pages
4. Add new features

### Learn More

1. Read `PROJECT_OVERVIEW.md` for technical details
2. Check `TESTING_GUIDE.md` for testing procedures
3. Review `FAQ.md` for common questions

---

## Quick Reference

### URLs
- Frontend: `http://localhost:3000`
- Backend: `http://localhost/ecommerce-shop/backend`
- phpMyAdmin: `http://localhost/phpmyadmin`

### Credentials
- Admin: `admin@shop.com` / `password123`
- User: `user@shop.com` / `password123`

### Commands
- Install: `npm install` (in frontend folder)
- Start: `npm start` (in frontend folder)
- Stop: `Ctrl + C` (in Command Prompt)

### Folders
- Project: `C:\laragon\www\ecommerce-shop`
- Frontend: `C:\laragon\www\ecommerce-shop\frontend`
- Backend: `C:\laragon\www\ecommerce-shop\backend`

---

## Need Help?

1. Check `FAQ.md` for common issues
2. Review `SETUP_INSTRUCTIONS.md` for detailed setup
3. Read code comments for explanations
4. Check browser console (F12) for errors

---

**Congratulations!** You now know how to run the E-commerce Shop project. Happy coding! 🚀
