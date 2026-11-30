
DROP DATABASE IF EXISTS basket_bazaar;
CREATE DATABASE basket_bazaar;
USE basket_bazaar;

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(100),
  address VARCHAR(255),
  phone VARCHAR(20)
);

-- PRODUCTS
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  category VARCHAR(80),
  image VARCHAR(255),
  price_1pack DECIMAL(10,2),
  price_2pack DECIMAL(10,2)
);

-- CART (holds current session/cart items — cleared when placing order)
CREATE TABLE cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_email VARCHAR(100),
  product_id INT,
  pack_type VARCHAR(10),  -- '1' or '2' or 'unit' (for variable units)
  quantity INT,
  line_total DECIMAL(10,2),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ORDERS
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_email VARCHAR(100),
  total_amount DECIMAL(10,2),
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ORDER_ITEMS
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  pack_type VARCHAR(10),
  quantity INT,
  line_total DECIMAL(10,2),
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- -------------------------
-- Insert ALL products (images are filenames; put images in images/ folder)
-- -------------------------

-- 1) Grains & Staples
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Rice', 'Grains & Staples', 'rice.jpg', 115, 220),
('Wheat', 'Grains & Staples', 'wheat.jpg', 230, 460),
('Pulses', 'Grains & Staples', 'pulses.jpg', 80, 115),
('Poha', 'Grains & Staples', 'poha.jpg', 60, 115),
('Besan', 'Grains & Staples', 'besan.jpg', 75, 145),
('Rava', 'Grains & Staples', 'rava.jpg', 55, 105),
('Groundnut', 'Grains & Staples', 'groundnut.jpg', 90, 175),
('Sabudana', 'Grains & Staples', 'sabudana.jpg', 60, 125),
('Soyabean', 'Grains & Staples', 'soyabean.jpg', 70, 135);

-- 2) Beverages
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Tea', 'Beverages', 'tea.jpg', 80, 150),
('Coffee', 'Beverages', 'coffee.jpg', 120, 230),
('Green Tea', 'Beverages', 'greentea.jpg', 100,190),
('Bournvita', 'Beverages', 'bournvita.jpg', 140, 270),
('Coke', 'Beverages', 'coke.jpg', 40, 80),
('Pepsi', 'Beverages', 'pepsi.jpg', 40, 80);

-- 3) Vegetables & Fruits
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Potato', 'Vegetables & Fruits', 'potato.jpg', 40, 75),
('Onion', 'Vegetables & Fruits', 'onion.jpg', 40, 75),
('Tomato', 'Vegetables & Fruits', 'tomato.jpg', 35, 65),
('Broccoli', 'Vegetables & Fruits', 'broccoli.jpg', 60, 110),
('Kiwi', 'Vegetables & Fruits', 'kiwi.jpg', 90, 170),
('Banana', 'Vegetables & Fruits', 'banana.jpg', 30, 55),
('Apple', 'Vegetables & Fruits', 'apple.jpg', 120, 220),
('Mint', 'Vegetables & Fruits', 'mint.jpg', 20, 35),
('Capsicum', 'Vegetables & Fruits', 'capsicum.jpg', 50, 90),
('Baby Corn', 'Vegetables & Fruits', 'babycorn.jpg', 70, 130),
('Orange', 'Vegetables & Fruits', 'orange.jpg', 80, 150),
('Grapes', 'Vegetables & Fruits', 'grapes.jpg', 70, 130),
('Lettuce', 'Vegetables & Fruits', 'lettuce.jpg', 60, 110),
('Spinach', 'Vegetables & Fruits', 'spinach.jpg', 30, 55),
('Lemon', 'Vegetables & Fruits', 'lemon.jpg', 30, 60);

-- 4) Dairy & Essentials
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Milk', 'Dairy & Essentials', 'milk.jpg', 30, 55),
('Ghee', 'Dairy & Essentials', 'ghee.jpg', 180, 350),
('Sunflower Oil', 'Dairy & Essentials', 'sunflower_oil.jpg', 160, 310),
('Groundnut Oil', 'Dairy & Essentials', 'groundnut_oil.jpg', 180, 340),
('Yogurt', 'Dairy & Essentials', 'yogurt.jpg', 50, 90),
('Butter', 'Dairy & Essentials', 'butter.jpg', 90, 170),
('Eggs', 'Dairy & Essentials', 'eggs.jpg', 60, 110);

-- 5) Sugar, Salt & Spices
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Sugar', 'Sugar, Salt & Spices', 'sugar.jpg', 45, 85),
('Jaggery', 'Sugar, Salt & Spices', 'jaggery.jpg', 60, 110),
('Salt', 'Sugar, Salt & Spices', 'salt.jpg', 25, 45),
('Turmeric Powder', 'Sugar, Salt & Spices', 'turmeric_powder.jpg', 30, 55),
('Chilli Powder', 'Sugar, Salt & Spices', 'chilli_powder.jpg', 40, 75),
('Coriander Powder', 'Sugar, Salt & Spices', 'coriander_powder.jpg', 45,85),
('Rock Salt', 'Sugar, Salt & Spices', 'rock_salt.jpg', 25, 45);

-- 6) Extras
INSERT INTO products (name, category, image, price_1pack, price_2pack) VALUES
('Chips', 'Extras', 'chips.jpg', 30, 55),
('Kurkure', 'Extras', 'kurkure.jpg', 25, 45),
('Pickles', 'Extras', 'pickles.jpg', 80, 150),
('Soup Packets', 'Extras', 'soup_packet.jpg', 40, 78),
('Biscuits', 'Extras', 'biscuit.jpg', 35, 65),
('Bread', 'Extras', 'bread.jpg', 40, 75),
('Noodles', 'Extras', 'noddles.jpg', 55, 100),
('Maggi', 'Extras', 'maggi.jpg', 50, 95),
('Oats', 'Extras', 'oats.jpg', 90, 170),
('Pasta', 'Extras', 'pasta.jpg', 60, 115);



