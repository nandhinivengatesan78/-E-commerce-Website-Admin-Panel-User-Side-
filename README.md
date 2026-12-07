# ShopKart: E-commerce (User Side + Admin Panel)

React (Vite) + Tailwind CSS frontend, PHP (PDO) + MySQL API on XAMPP.

## Requirements
- XAMPP (Apache + MySQL, PHP 8.0 or newer)
- Node.js 20.19+ or 22.12+

## API setup
1. Copy the `shop-api` folder to `C:\xampp\htdocs\shop-api`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click **Import**, choose `shop-api/database.sql`, click **Go**.
   It creates `shop_db` with 10 products. (Importing again resets all data.)
4. Test: http://localhost/shop-api/products/list.php should show JSON.

## Client setup
```
cd shop-client
npm install
npm run dev
```
Open http://localhost:5173

## Admin login
- URL: http://localhost:5173/admin/login
- Email: `admin@shop.com`
- Password: `Admin@123`

Customers create their own account on the Register page.

## Troubleshooting
| Problem | Fix |
|---|---|
| Cannot reach the API | Start Apache. Check the folder is `htdocs\shop-api` (not `shop-api\shop-api`). |
| Database connection failed | Start MySQL, import `database.sql`, check user/password/port in `config/db.php`. |
| Apache on another port, e.g. 8080 | Copy `.env.example` to `.env`, set `VITE_API_URL=http://localhost:8080/shop-api`, restart `npm run dev`. |
| Port 5173 is busy | Close the other Vite window. The API allows only port 5173. |
| Image upload fails | Make sure `shop-api/uploads` is writable. |

## Screenshots
![Home page](docs/home.png)
![Admin dashboard](docs/admin-dashboard.png)

## Push to GitHub
```
git init
git add .gitignore README.md shop-api/database.sql shop-api/config
git commit -m "Add database schema and API configuration"
git add shop-api
git commit -m "Add PHP API endpoints for auth, products, orders and admin"
git add shop-client/package.json shop-client/package-lock.json shop-client/index.html shop-client/vite.config.js
git commit -m "Set up Vite, React and Tailwind client"
git add shop-client/src/context shop-client/src/components shop-client/src/hooks shop-client/src/api.js shop-client/src/utils.js
git commit -m "Add shared components, auth and cart context"
git add shop-client/src/pages/admin
git commit -m "Add admin panel pages"
git add .
git commit -m "Add user side pages, routing and screenshots"
git branch -M main
git remote add origin YOUR_REPO_URL
git push -u origin main
```
