CREATE DATABASE IF NOT EXISTS doodads CHARACTER SET utf8mb4;
USE doodads;
DROP TABLE IF EXISTS order_items, orders, reservations, customers, products, categories;

CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL UNIQUE
);
CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(200),
  price DECIMAL(6,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(100),
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
);
CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20)
);

CREATE TABLE reservations (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  res_date DATE NOT NULL,
  res_time TIME NOT NULL,
  party_size INT NOT NULL,
  status ENUM('Confirmed','Cancelled') NOT NULL DEFAULT 'Confirmed',
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);
CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATETIME NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);
CREATE TABLE order_items (
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  PRIMARY KEY (order_id, product_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id),
  FOREIGN KEY (product_id) REFERENCES products(product_id)
);

INSERT INTO categories(name) VALUES ('Clocks'),('Gloves'),('Money'),('Food'),('Toys'),('Puzzles'),('Decoration'),('Menorahs');
INSERT INTO products(category_id,name,description,price,stock,image) VALUES
(1,'Vintage Cuckoo Clock','Hand made by my granny in 1949, absolute weapon at clockmaking',200.00,3,'cuckoo-clock.jpg'),
(1,'Mahogany Grandfather Clock','A true masterpiece of horology and craftsmanship',1500.00,5,'grandfather-clock.jpg'),
(2,'Right hand glove','The finest right hand glove in all of Limerick. Manufactured right here at Davids Doodads. Left hand glove not included',10.50,50,'glove.jpg'),
(2,'Left hand glove','The finest left hand glove in all of Limerick. Manufactured right here at Davids Doodads. Right hand glove not included',100.00,0,'glove.jpg'),
(3,'10 Euro','The best 10 euro notes in Ireland, or your money back guaranteed!',20.00,60,'euro.jpg'),
(4,'Vintage Papa Johns slice','Aged for 10 years, with an exquisite earthy taste and squishy texture',500.00,7,'pizza.jpg'),
(4,'Half eaten rotisserie chicken','Taste tested by Maurice for quality assurance',10.50,1,'chicken.webp'),
(5, 'Caltrops','Can be used for whatever your heart desires',2.50,500,'caltrop.jpg'),
(5, 'Cinder Block','Useful for building structures if needed',22.00,12,'cinderblock.jpg'),
(5, 'Harpoon Gun','You never know when a fish might show up',249.99,3,'harpoon.jpg'),
(6, 'Jigsaw','Fun for all the family!',23.50,5,'jigsaw.jpg'),
(7, 'Poster','Poster of a cat',5.00,3,'cat.jpg'),
(7, 'Decorative Bicycle','Can be hung on a wall or propped up outside',85.00,2,'bike.jpg'),
(2, 'Thimble','A very small glove for just your thumb!',0.50,33,'thimble.jpg'),
(7, 'Porcelain Kangaroo','A lovely little decorative piece for the living room',29.99,8,'kangaroo.jpg')
;
INSERT INTO customers(name,email,phone) VALUES
('Aoife Byrne','aoife@example.com','0851234567'),
('Sean Murphy','sean@example.com','0867654321');
INSERT INTO reservations(customer_id,res_date,res_time,party_size) VALUES
(1,'2026-12-05','19:00',4),(2,'2026-12-05','20:00',2);
INSERT INTO orders(customer_id,order_date) VALUES (1,'2026-11-20 19:30:00'),(2,'2026-11-21 20:15:00');
INSERT INTO order_items VALUES (1,3,2),(1,4,2),(1,6,2),(2,5,1),(2,7,2);
