CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- Importing this file again resets the shop data.
DROP TABLE IF EXISTS order_items, orders, products, categories, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  token CHAR(64) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (token)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  image VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  status ENUM('Pending','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(15) NOT NULL,
  address VARCHAR(500) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT DEFAULT NULL,
  qty INT UNSIGNED NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Admin login: admin@shop.com / Admin@123
INSERT INTO users (name, email, password, role) VALUES ('Shop Admin', 'admin@shop.com', '$2y$10$gF0tVihjOgTIa8zlbm/Mn.YxvLsTOyBtXkVnTZV3coT/Ly4t7TN9a', 'admin');

INSERT INTO categories (id, name) VALUES (1,'Electronics'), (2,'Fashion'), (3,'Home & Living'), (4,'Books & Bags');

INSERT INTO products (category_id, name, description, price, stock, image) VALUES
(1,'Wireless Headphones','Over-ear Bluetooth headphones with deep bass and 30 hours of battery life.',2499,25,'seed-headphones.png'),
(1,'Smart Watch','Fitness tracking, heart-rate monitor and phone notifications on your wrist.',3299,18,'seed-watch.png'),
(1,'Bluetooth Speaker','Compact speaker with clear sound, splash resistance and 12 hours of playtime.',1599,30,'seed-speaker.png'),
(2,'Cotton T-Shirt','Soft 100% cotton round-neck T-shirt for everyday wear.',499,60,'seed-tshirt.png'),
(2,'Blue Denim Jeans','Regular-fit stretch denim jeans with a classic five-pocket design.',1299,35,'seed-jeans.png'),
(2,'Running Shoes','Lightweight running shoes with a cushioned sole and breathable mesh.',1999,22,'seed-shoes.png'),
(4,'Web Development Guide','A beginner friendly book covering HTML, CSS, JavaScript, PHP and MySQL.',650,40,'seed-book.png'),
(3,'Ceramic Coffee Mug','350 ml ceramic mug, microwave and dishwasher safe.',299,80,'seed-mug.png'),
(3,'LED Desk Lamp','Adjustable desk lamp with warm light, ideal for study and work.',899,15,'seed-lamp.png'),
(4,'Laptop Backpack','Water-resistant backpack that fits laptops up to 15.6 inches.',1199,28,'seed-backpack.png');
