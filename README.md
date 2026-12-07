# -E-commerce-Website-Admin-Panel-User-Side-
ShopKart: a full-stack e-commerce website with a customer shop and an admin panel. Built with React, Tailwind CSS, PHP and MySQL.
## About
ShopKart is a small but complete online shop. Customers can browse products, add them to a cart and place orders. The shop owner logs into an admin panel to manage products, orders and customers.

## Features

### Customer side
- Home page with banner, featured products and category links
- Product list with category filter, search and price sorting
- Product detail page with quantity selector
- Register and login with hashed passwords and token authentication
- Cart saved in localStorage, so it survives a refresh
- Checkout that saves the order and reduces stock
- My Orders page with order status

### Admin panel
- Admin-only login with role check
- Dashboard with total products, orders, users and revenue
- Add, edit and delete products with image upload (JPG, PNG, WEBP, max 2 MB)
- View all orders, filter by status and update the status
- Customer list

### Security
- PDO prepared statements for every query
- `password_hash()` and `password_verify()`
- Token and role checked on every admin API endpoint
- Image type, size and file name validated on upload
- Order prices are read from the database, not from the browser

## Tech stack
React (Vite), Tailwind CSS, React Router, PHP (PDO), MySQL, XAMPP
