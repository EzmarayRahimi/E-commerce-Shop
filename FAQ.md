# Frequently Asked Questions (FAQ)

## General Questions

### Q: What is this project?
**A:** A complete e-commerce web application built with React (frontend), PHP (backend), and MySQL (database). It's designed for learning and can be used as a university thesis project.

### Q: Do I need internet to run this?
**A:** No! After initial setup (downloading Node.js, installing npm packages), the entire application runs offline on your local machine.

### Q: What skill level is required?
**A:** Beginner to intermediate. The code is well-commented and follows best practices. Basic knowledge of HTML, CSS, JavaScript, and PHP is helpful but not required.

### Q: Can I use this for my thesis?
**A:** Yes! The project is designed for educational purposes. All code is original and well-documented.

---

## Setup Questions

### Q: Where do I put the project folder?
**A:** Place it in Laragon's www folder: `C:\laragon\www\ecommerce-shop\`

### Q: What is Laragon?
**A:** Laragon is a local development environment for Windows that includes Apache (web server), PHP, and MySQL. It's easier than XAMPP or WAMP.

### Q: Do I need to install PHP and MySQL separately?
**A:** No! Laragon includes everything. Just install Laragon and you're good to go.

### Q: What version of Node.js should I use?
**A:** Use the LTS (Long Term Support) version from nodejs.org. Currently, that's version 18 or 20.

### Q: How long does setup take?
**A:** About 10-15 minutes for first-time setup, including installing Laragon and Node.js.

---

## Database Questions

### Q: How do I create the database?
**A:** 
1. Start Laragon
2. Click "Database" → "Open HeidiSQL"
3. Create database named `ecommerce_shop`
4. Import the file `database/ecommerce.sql`

### Q: What if the database import fails?
**A:** Make sure:
- MySQL is running in Laragon (green light)
- Database name is exactly `ecommerce_shop`
- You're importing the correct file
- No other database with same name exists

### Q: Can I change the database name?
**A:** Yes, but you must also update `backend/config/database.php` with the new name.

### Q: Where is the database stored?
**A:** Laragon stores MySQL data in `C:\laragon\data\mysql\`

### Q: How do I view the database?
**A:** Use HeidiSQL (included with Laragon) or phpMyAdmin. Click "Database" button in Laragon.

---

## Frontend Questions

### Q: What is npm?
**A:** npm (Node Package Manager) is a tool that installs JavaScript libraries and dependencies for your React project.

### Q: Why does `npm install` take so long?
**A:** It's downloading all required packages (React, TailwindCSS, etc.). First time takes 2-3 minutes. Subsequent installs are faster.

### Q: What if `npm install` fails?
**A:** Try:
1. Delete `node_modules` folder
2. Delete `package-lock.json` file
3. Run `npm cache clean --force`
4. Run `npm install` again

### Q: Can I use yarn instead of npm?
**A:** Yes! Replace `npm install` with `yarn install` and `npm start` with `yarn start`.

### Q: What port does the frontend use?
**A:** Default is 3000. If that's busy, React will ask to use 3001.

### Q: How do I stop the frontend server?
**A:** Press `Ctrl + C` in the command prompt where it's running.

### Q: Can I change the port?
**A:** Yes! Run: `set PORT=3001 && npm start` (Windows) or edit package.json.

---

## Backend Questions

### Q: What URL is the backend?
**A:** `http://localhost/ecommerce-shop/backend/`

### Q: How do I test if backend is working?
**A:** Visit `http://localhost/ecommerce-shop/backend/` in your browser. You should see an API landing page.

### Q: What if I get "Database connection failed"?
**A:** Check:
- Laragon is running
- MySQL is started (green in Laragon)
- Database `ecommerce_shop` exists
- Credentials in `backend/config/database.php` are correct

### Q: What are the default database credentials?
**A:**
- Host: localhost
- Database: ecommerce_shop
- User: root
- Password: (empty)

### Q: Can I change the backend folder name?
**A:** Yes, but update the API URL in `frontend/src/services/api.js` to match.

---

## Login & Authentication Questions

### Q: What are the login credentials?
**A:**
- Admin: admin@shop.com / password123
- User: user@shop.com / password123

### Q: Can I create new accounts?
**A:** Yes! Use the Register page. New accounts are created as regular users (not admin).

### Q: How do I make a user an admin?
**A:** 
1. Open HeidiSQL
2. Go to `users` table
3. Find the user
4. Change `role` from 'user' to 'admin'

### Q: Why can't I access the admin panel?
**A:** You must be logged in as an admin. Regular users cannot access /admin.

### Q: How long do sessions last?
**A:** Until you close the browser or click logout. PHP sessions expire after 24 minutes of inactivity by default.

### Q: Are passwords secure?
**A:** Yes! Passwords are hashed using bcrypt (password_hash function). They're never stored in plain text.

---

## Features Questions

### Q: Can I add my own products?
**A:** Yes! Login as admin, go to Admin Panel, click "Add Product".

### Q: Where do product images go?
**A:** Frontend: `frontend/public/assets/images/`
Backend uploads: `backend/uploads/`

### Q: What if I don't have product images?
**A:** The app automatically shows placeholder images if the image file is missing.

### Q: How do I download product images?
**A:** Open `download-images.html` in your browser for instructions.

### Q: Can users checkout and pay?
**A:** Not in this version. The project focuses on core e-commerce features. Checkout can be added as an enhancement.

### Q: Can I add more categories?
**A:** Yes! Add them directly in the database `categories` table using HeidiSQL.

---

## Error Messages

### Q: "npm is not recognized"
**A:** Node.js is not installed or not in PATH. Install Node.js from nodejs.org and restart your computer.

### Q: "Port 3000 already in use"
**A:** Another app is using port 3000. Close it or use a different port: `set PORT=3001 && npm start`

### Q: "CORS error" in browser console
**A:** Make sure:
- Frontend is on `http://localhost:3000`
- Backend CORS is configured in `backend/config/cors.php`
- Both frontend and backend are running

### Q: "Failed to fetch" errors
**A:** Check:
- Laragon is running
- Backend URL in `frontend/src/services/api.js` is correct
- No typos in API endpoints

### Q: "Cannot find module" error
**A:** Run `npm install` in the frontend folder.

### Q: Images not showing
**A:** This is normal if you haven't added images. The app shows placeholders automatically.

---

## Customization Questions

### Q: How do I change the site colors?
**A:** Edit `frontend/tailwind.config.js` and modify the color palette.

### Q: How do I change the site name?
**A:** Search for "ShopHub" in the code and replace with your name.

### Q: Can I add more pages?
**A:** Yes! Create a new component in `frontend/src/pages/` and add a route in `App.js`.

### Q: How do I modify the database?
**A:** Edit `database/ecommerce.sql` and re-import, or use HeidiSQL to modify directly.

### Q: Can I add product reviews?
**A:** Yes! You'd need to:
1. Create a `reviews` table
2. Add API endpoints
3. Create frontend components
4. Connect them together

---

## Deployment Questions

### Q: Can I deploy this online?
**A:** Yes! You'd need:
- Web hosting with PHP and MySQL
- Upload backend files
- Build frontend (`npm run build`)
- Upload build files
- Update API URLs

### Q: What hosting do I need?
**A:** Any hosting with:
- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx
- Examples: Hostinger, Bluehost, DigitalOcean

### Q: Is this production-ready?
**A:** It's a learning project. For production, add:
- HTTPS
- Environment variables
- Better error handling
- Logging
- Testing
- Security hardening

---

## Troubleshooting

### Q: Nothing works! What do I do?
**A:** Check this order:
1. Is Laragon running? (Apache and MySQL green)
2. Does database exist? (Check HeidiSQL)
3. Is frontend running? (`npm start` in frontend folder)
4. Any errors in browser console? (F12)
5. Any errors in command prompt?

### Q: How do I reset everything?
**A:**
1. Stop frontend (Ctrl+C)
2. Stop Laragon
3. Delete database in HeidiSQL
4. Re-import `ecommerce.sql`
5. Restart Laragon
6. Restart frontend

### Q: Where can I find error logs?
**A:**
- Frontend: Browser console (F12)
- Backend: Check Laragon logs or PHP error log
- Database: HeidiSQL shows query errors

---

## Learning Questions

### Q: What should I learn first?
**A:** Start with:
1. How React components work
2. How the API calls work
3. How database queries work
4. How authentication works

### Q: Which files should I read first?
**A:** Recommended order:
1. `README.md` - Overview
2. `frontend/src/App.js` - App structure
3. `frontend/src/pages/Home.js` - Simple page
4. `backend/api/products.php` - API example
5. `database/ecommerce.sql` - Database structure

### Q: How do I explain this in my thesis?
**A:** See `PROJECT_OVERVIEW.md` for detailed explanations of:
- Architecture
- Technologies used
- Security features
- Design patterns

### Q: What concepts does this demonstrate?
**A:**
- Full-stack development
- RESTful APIs
- Database design
- Authentication
- State management
- Responsive design
- Security best practices

---

## Performance Questions

### Q: Why is the site slow?
**A:** Check:
- Is Laragon running on SSD or HDD? (SSD is faster)
- Too many browser tabs open?
- Antivirus scanning files?
- Computer specs adequate?

### Q: How can I make it faster?
**A:**
- Use pagination (already implemented)
- Optimize images
- Add caching
- Minimize database queries
- Use production build (`npm run build`)

---

## Advanced Questions

### Q: Can I add TypeScript?
**A:** Yes! React supports TypeScript. You'd need to rename files to .tsx and add type definitions.

### Q: Can I use a different database?
**A:** Yes, but you'd need to rewrite the PHP PDO code for that database (PostgreSQL, MongoDB, etc.).

### Q: Can I use a PHP framework?
**A:** Yes! Laravel, Symfony, or CodeIgniter could replace the plain PHP backend.

### Q: Can I add Redux?
**A:** Yes! Though Context API is sufficient for this project size.

### Q: How do I add tests?
**A:** 
- Frontend: Use Jest and React Testing Library
- Backend: Use PHPUnit
- E2E: Use Cypress or Playwright

---

## Still Have Questions?

1. Check the code comments - they explain everything
2. Read `SETUP_INSTRUCTIONS.md` for detailed setup
3. Review `PROJECT_OVERVIEW.md` for architecture details
4. Check `TESTING_GUIDE.md` for testing procedures

**Remember**: Every developer faces errors and challenges. Debugging is part of learning! 🚀
