USE bjkrouth;

-- GRANT SELECT, UPDATE, INSERT, DELETE ON product_change_history TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON shopping_cart_product TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON order_item TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON employee TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON product TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON category TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON customer_order TO 'jlin5'@'%';
-- GRANT SELECT, UPDATE, INSERT, DELETE ON customer TO 'jlin5'@'%';

DROP TABLE if exists product_change_history;
DROP TABLE if exists shopping_cart_product;
DROP TABLE if exists order_item;
DROP TABLE if exists product;
DROP TABLE if exists employee;
DROP TABLE if exists category;
DROP TABLE if exists customer_order;
DROP TABLE if exists customer;

CREATE TABLE customer(
  customer_id int PRIMARY KEY AUTO_INCREMENT,
  username varchar(100) NOT NULL UNIQUE,
  customer_password varchar(100) NOT NULL,
  first_name varchar(100) NOT NULL,
  last_name varchar(100) NOT NULL,
  email varchar(256) NOT NULL,
  shipping_address varchar(256) -- potentially null until a customer makes an order
);

CREATE TABLE customer_order(
  order_id int PRIMARY KEY AUTO_INCREMENT,
  customer_id int NOT NULL,
  order_timestamp timestamp NOT NULL,
  order_status enum('NEW', 'SHIPPING', 'DELIVERED', 'CANCELLED') NOT NULL,
  order_total decimal(15,2), -- potentially null until updated by trigger
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

CREATE TABLE category(
  category_name varchar(256) PRIMARY KEY,
  category_description text NOT NULL
);

CREATE TABLE employee(
  employee_id int PRIMARY KEY,
  username varchar(256) NOT NULL,
  employee_password varchar(256) NOT NULL,
  email varchar(256) NOT NULL,
  password_reset bit NOT NULL
);

CREATE TABLE product(
  product_id int PRIMARY KEY, 
  product_name varchar(256) NOT NULL,
  product_description text NOT NULL,
  category_name varchar(256) NOT NULL,
  price decimal(15,2) NOT NULL,
  advised_quantity int,
  quantity int NOT NULL,
  img_path varchar(256),
  last_updated_by_id int NULL, -- potentially null if update is done by a customer
  discontinued bit NOT NULL DEFAULT 0,
  FOREIGN KEY (category_name) REFERENCES category(category_name)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  FOREIGN KEY (last_updated_by_id) REFERENCES employee(employee_id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
);

CREATE TABLE order_item(
  order_id int NOT NULL,
  product_id int NOT NULL,
  quantity int NOT NULL, 
  price decimal(15,2) NOT NULL,
  PRIMARY KEY (order_id, product_id),
  FOREIGN KEY (order_id) REFERENCES customer_order(order_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES product(product_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE -- products should not be deleted
);

CREATE TABLE shopping_cart_product(
  customer_id int,
  product_id int,
  quantity int NOT NULL,
  PRIMARY KEY (customer_id, product_id),
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES product(product_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE -- products should not be deleted
);

CREATE TABLE product_change_history(
  change_id int PRIMARY KEY AUTO_INCREMENT,
  employee_id int NULL, -- null if update is from a purchase
  product_id int,
  change_timestamp timestamp,
  old_name varchar(256),
  new_name varchar(256) NOT NULL,
  old_description text,
  new_description text NOT NULL,
  old_category varchar(256),
  new_category varchar(256) NOT NULL,
  old_price decimal(15,2), -- potentiall null on first insertion
  new_price decimal(15,2) NOT NULL,
  old_advised_quantity int,
  new_advised_quantity int NOT NULL,
  old_quantity int,
  new_quantity int NOT NULL,
  old_img_path varchar(256),
  new_img_path varchar(256) NOT NULL,
  old_discontinued bit,
  new_discontinued bit NOT NULL,
  FOREIGN KEY (employee_id) REFERENCES employee(employee_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES product(product_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);
