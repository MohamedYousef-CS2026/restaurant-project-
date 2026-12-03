-- database.sql - create the database and the dishes table on the host.
-- NOTE: CREATE TABLE was NOT taught in the section material (tables were
-- always given as already existing). This file is setup only - it is run
-- once in phpMyAdmin on the host, it is not part of the website code.
-- NOTE: id is AUTO_INCREMENT so add.php can INSERT (name, category,
-- price, description) without asking the user for an id - MySQL numbers
-- each new row by itself. Without this, Add would fail with
-- "Field 'id' doesn't have a default value". The 5 example rows below
-- still give their ids by hand (1, 2, 3, 4, 5), which still works with
-- AUTO_INCREMENT.
-- Price is DECIMAL(8,2): a number with 2 digits after the point, so
-- 120 is stored as 120.00. The prices below are in Egyptian pounds.
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;
CREATE TABLE dishes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  category VARCHAR(100),
  price DECIMAL(8,2),
  description VARCHAR(255)
);
INSERT INTO dishes (id, name, category, price, description) VALUES (1, 'Tomato Soup', 'Starters', 35.00, 'Fresh tomato soup with bread');
INSERT INTO dishes (id, name, category, price, description) VALUES (2, 'Grilled Chicken', 'Main Course', 120.00, 'Grilled chicken with rice and vegetables');
INSERT INTO dishes (id, name, category, price, description) VALUES (3, 'Chocolate Cake', 'Desserts', 45.00, 'Rich chocolate cake with cream');
INSERT INTO dishes (id, name, category, price, description) VALUES (4, 'Fresh Orange Juice', 'Drinks', 25.00, 'Freshly squeezed orange juice');
INSERT INTO dishes (id, name, category, price, description) VALUES (5, 'Margherita Pizza', 'Main Course', 95.00, 'Tomato, mozzarella and fresh basil');
