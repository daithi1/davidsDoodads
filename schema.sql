-- Restaurant database (3NF). Import in phpMyAdmin or: mysql -u root < schema.sql
CREATE DATABASE IF NOT EXISTS restaurant CHARACTER SET utf8mb4;
USE restaurant;
DROP TABLE IF EXISTS order_items, orders, reservations, restaurant_tables, customers, menu_items, categories;

CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL UNIQUE
);
CREATE TABLE menu_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(200),
  price DECIMAL(6,2) NOT NULL,
  vegetarian BOOLEAN NOT NULL DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
);
CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20)
);
CREATE TABLE restaurant_tables (
  table_id INT AUTO_INCREMENT PRIMARY KEY,
  table_number INT NOT NULL UNIQUE,
  seats INT NOT NULL
);
CREATE TABLE reservations (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  table_id INT NOT NULL,
  res_date DATE NOT NULL,
  res_time TIME NOT NULL,
  party_size INT NOT NULL,
  status ENUM('Confirmed','Cancelled') NOT NULL DEFAULT 'Confirmed',
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(table_id)
);
CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  table_id INT NOT NULL,
  order_date DATETIME NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(table_id)
);
CREATE TABLE order_items (
  order_id INT NOT NULL,
  item_id INT NOT NULL,
  quantity INT NOT NULL,
  PRIMARY KEY (order_id, item_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id),
  FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

INSERT INTO categories(name) VALUES ('Starters'),('Mains'),('Desserts'),('Drinks');
INSERT INTO menu_items(category_id,name,description,price,vegetarian) VALUES
(1,'Tomato Bruschetta','Toasted ciabatta, basil, tomato',6.50,1),
(1,'Chicken Wings','Smoked paprika glaze',8.00,0),
(2,'Margherita Pizza','Mozzarella, tomato, basil',12.50,1),
(2,'Beef Burger','Cheddar, house sauce, fries',15.00,0),
(2,'Mushroom Risotto','Arborio rice, parmesan',14.00,1),
(3,'Tiramisu','Classic, mascarpone',7.00,1),
(3,'Chocolate Brownie','Vanilla ice cream',6.50,1),
(4,'Sparkling Water','500ml',3.00,1),
(4,'House Red Wine','Glass',6.50,1);
INSERT INTO customers(name,email,phone) VALUES
('Aoife Byrne','aoife@example.com','0851234567'),
('Sean Murphy','sean@example.com','0867654321');
INSERT INTO restaurant_tables(table_number,seats) VALUES (1,2),(2,2),(3,4),(4,4),(5,6);
INSERT INTO reservations(customer_id,table_id,res_date,res_time,party_size) VALUES
(1,3,'2026-12-05','19:00',4),(2,1,'2026-12-05','20:00',2);
INSERT INTO orders(customer_id,table_id,order_date) VALUES (1,3,'2026-11-20 19:30:00'),(2,1,'2026-11-21 20:15:00');
INSERT INTO order_items VALUES (1,3,2),(1,4,2),(1,6,2),(2,5,1),(2,9,2);
