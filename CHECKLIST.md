# Setup Checklist ✅

Use this checklist to ensure everything is set up correctly.

## Pre-Setup

- [ ] Downloaded Laragon from https://laragon.org/
- [ ] Installed Laragon
- [ ] Downloaded Node.js from https://nodejs.org/
- [ ] Installed Node.js
- [ ] Restarted computer (if needed)

## Project Placement

- [ ] Copied `ecommerce-shop` folder to `C:\laragon\www\`
- [ ] Final path is: `C:\laragon\www\ecommerce-shop\`

## Laragon Setup

- [ ] Opened Laragon
- [ ] Clicked "Start All" button
- [ ] Apache shows green light
- [ ] MySQL shows green light
- [ ] Waited for services to fully start

## Database Setup

- [ ] Clicked "Database" button in Laragon
- [ ] Opened HeidiSQL
- [ ] Created new database named `ecommerce_shop`
- [ ] Selected the `ecommerce_shop` database
- [ ] Went to File → Run SQL file
- [ ] Selected `C:\laragon\www\ecommerce-shop\database\ecommerce.sql`
- [ ] Clicked Open/Execute
- [ ] Saw "Query executed successfully" message
- [ ] Verified tables exist (users, products, categories, cart_items, orders, order_items)
- [ ] Verified sample data exists (check products table has 18 rows)

## Backend Verification

- [ ] Opened browser
- [ ] Visited: `http://localhost/ecommerce-shop/backend/`
- [ ] Saw API landing page (not an error)
- [ ] Tested API: `http://localhost/ecommerce-shop/backend/api/products.php`
- [ ] Saw JSON response with products

## Frontend Setup

- [ ] Opened Command Prompt or PowerShell
- [ ] Navigated to: `cd C:\laragon\www\ecommerce-shop\frontend`
- [ ] Ran: `npm install`
- [ ] Waited for installation to complete (2-3 minutes)
- [ ] No error messages appeared
- [ ] Saw "added X packages" message

## Frontend Start

- [ ] In same command prompt, ran: `npm start`
- [ ] Waited for compilation
- [ ] Browser opened automatically to `http://localhost:3000`
- [ ] Homepage loaded successfully
- [ ] No errors in browser console (F12)

## Images Setup (Optional)

- [ ] Created folder: `frontend/public/assets/`
- [ ] Created folder: `frontend/public/assets/images/`
- [ ] Opened `download-images.html` in browser
- [ ] Downloaded placeholder images (or skipped - app works without them)

## Feature Testing

### Homepage
- [ ] Homepage displays correctly
- [ ] Hero section visible
- [ ] Featured products show (6 products)
- [ ] Footer displays
- [ ] Navbar displays

### Products Page
- [ ] Clicked "Products" in navbar
- [ ] Products page loads
- [ ] Products display in grid
- [ ] Search box works
- [ ] Category filter works
- [ ] Pagination works (if applicable)

### Product Detail
- [ ] Clicked on a product
- [ ] Product detail page loads
- [ ] Image displays (or placeholder)
- [ ] Price and description show
- [ ] Quantity selector works
- [ ] "Add to Cart" button visible

### Registration
- [ ] Clicked "Register"
- [ ] Registration form displays
- [ ] Filled in test data:
  - Name: Test User
  - Email: test@test.com
  - Password: test123
  - Confirm: test123
- [ ] Clicked "Create account"
- [ ] Registration successful
- [ ] Redirected to homepage
- [ ] Navbar shows "Hi, Test User"

### Login
- [ ] Logged out
- [ ] Clicked "Login"
- [ ] Tested user login:
  - Email: user@shop.com
  - Password: password123
- [ ] Login successful
- [ ] Navbar shows "Hi, John Doe"
- [ ] Cart icon visible

### Shopping Cart
- [ ] Went to product detail page
- [ ] Added product to cart
- [ ] Success message appeared
- [ ] Cart count updated in navbar
- [ ] Clicked cart icon
- [ ] Cart page displays
- [ ] Product shows in cart
- [ ] Quantity controls work
- [ ] Total price correct
- [ ] Remove button works

### Admin Panel
- [ ] Logged out
- [ ] Logged in as admin:
  - Email: admin@shop.com
  - Password: password123
- [ ] "Admin" link appears in navbar
- [ ] Clicked "Admin"
- [ ] Admin panel loads
- [ ] Products table displays
- [ ] Clicked "Add Product"
- [ ] Form appears
- [ ] Created test product
- [ ] Product appears in table
- [ ] Edited a product
- [ ] Changes saved
- [ ] Deleted test product
- [ ] Product removed

## Responsive Testing

- [ ] Pressed F12 to open DevTools
- [ ] Clicked device toolbar icon (mobile view)
- [ ] Tested mobile view (375px)
  - Navbar collapses to hamburger
  - Products show 1 column
  - Everything accessible
- [ ] Tested tablet view (768px)
  - Products show 2 columns
  - Layout looks good
- [ ] Tested desktop view (1920px)
  - Products show 3-4 columns
  - Full navbar visible

## Error Checking

- [ ] Opened browser console (F12)
- [ ] Checked Console tab
- [ ] No red errors (warnings are okay)
- [ ] Checked Network tab
- [ ] API calls return 200 status
- [ ] No 404 or 500 errors

## Final Verification

- [ ] All features work as expected
- [ ] No critical errors
- [ ] Application runs smoothly
- [ ] Can navigate between pages
- [ ] Can perform CRUD operations
- [ ] Authentication works
- [ ] Cart functionality works

## Documentation Review

- [ ] Read `README.md`
- [ ] Read `QUICK_START.md`
- [ ] Skimmed `SETUP_INSTRUCTIONS.md`
- [ ] Reviewed `PROJECT_OVERVIEW.md`
- [ ] Checked `FAQ.md` for common issues

## Backup (Recommended)

- [ ] Exported database from HeidiSQL
- [ ] Saved export file as backup
- [ ] Copied entire project folder as backup

---

## If Everything is Checked ✅

**Congratulations!** Your e-commerce shop is fully set up and working!

### Next Steps:
1. Explore the code and read comments
2. Try customizing colors or text
3. Add your own products
4. Experiment with features
5. Use for your thesis/project

---

## If Something Failed ❌

### Quick Fixes:

**Database Issues:**
- Restart Laragon
- Re-import SQL file
- Check database name spelling

**Frontend Issues:**
- Delete `node_modules` folder
- Run `npm install` again
- Check Node.js is installed

**Backend Issues:**
- Verify Laragon is running
- Check Apache is green
- Test backend URL in browser

**Still Stuck?**
- Check `FAQ.md` for your specific error
- Review `SETUP_INSTRUCTIONS.md` step by step
- Check browser console for error messages

---

## Support Resources

1. **FAQ.md** - Common questions and answers
2. **SETUP_INSTRUCTIONS.md** - Detailed setup guide
3. **TESTING_GUIDE.md** - How to test features
4. **PROJECT_OVERVIEW.md** - Technical documentation

---

**Remember**: Setup issues are normal! Take your time and follow each step carefully. 🚀
