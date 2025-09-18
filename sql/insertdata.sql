USE bjkrouth;

DELETE FROM order_item;
DELETE FROM customer_order;
DELETE FROM shopping_cart_product;
DELETE FROM product_change_history;
# Have to remove this trigger to delete from product
DROP TRIGGER IF EXISTS no_delete_on_product;
DELETE FROM product;
# Then add it back
DELIMITER $$
CREATE TRIGGER no_delete_on_product
  BEFORE DELETE ON product
  FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Products cannot be deleted';
END$$
DELIMITER ;
DELETE FROM category;
DELETE FROM employee;
DELETE FROM customer;

CALL create_employee(1, 'jack', 'jack@example.com');
CALL create_employee(2, 'blake', 'blake@example.com');

INSERT INTO customer (username, customer_password, first_name, last_name, email, shipping_address)
VALUES ('batman', SHA2('justice', 256), 'Bruce', 'Wayne', 'bruce@wayne_industries.com', '123 Gotham St'),
       ('robin', SHA2('pow', 256), 'Dick', 'Grayson', 'dick@wayne_industries.com', '321 Gotham St'),
       ('joker', SHA2('society', 256), 'Jack', 'Napier', 'society@yahoo.com', '456 Idk Boulevard');

CALL insert_category('Outdoor & Sports', 'Sports good and camping equipment');
CALL insert_category('Electronics', 'Devices and gadgets.');
CALL insert_category('Home Essentials', 'Home goods and kitchen essentials.');
CALL insert_category('Fashion', 'Clothes, Shoes, etc.');

CALL insert_product(001, 'Smart LED TV', '55 inch 4K Smart LED TV', 'Electronics', 450.00, 20, 15, 'imgs/LG_smart_TV.png', 1);
CALL insert_product(002, 'CS3425 Bluetooth Headphones', 'Wireless on-ear headphones with noise cancellation and up to 24 hours of battery life', 'Electronics', 120.00, 40, 11, 'imgs/headphones.jpg', 1);
CALL insert_product(003, 'Stainless steel cookware set', '10-piece stainless steel cookware', 'Home Essentials', 150.00, 15, 10, 'imgs/cookware.jpg', 2);
CALL insert_product(004, 'Robotic vacuum cleaner', 'smart robotic vacuum cleaner with multiple cleaning modes and auto-work capabilities', 'Home Essentials', 180.00, 10, 8, 'imgs/vacuum.jpg', 2);
CALL insert_product(005, 'Casual leather shoes', 'Comfortable leather shoes perfect for both casual and formal wear', 'Fashion', 60.00, 30, 7, 'imgs/shoes.jpg', 1);
CALL insert_product(006, 'Designer Jeans', 'Slim-fit designer jeans made from premium denim fabric', 'Fashion', 55.00, 30, 14, 'imgs/jeans.jpg', 1);
CALL insert_product(007, 'Classic Wristwatch', 'Elegant wristwatch with a stainless steel strap and water-resistant', 'Fashion', 300.00, 20, 7, 'imgs/watch.jpg', 1);
CALL insert_product(008, 'Hiking Backpack', 'Durable hiking backpack with a 60L capacity integrated hydration bladder and multiple compartments', 'Outdoor & Sports', 120.00, 12, 9, 'imgs/backpack.jpg', 2);
CALL insert_product(009, 'Mountain Ebike', 'Electric Mountain bicycle 27.5 inch 24 mph/h and up to 100 miles on a single charge', 'Outdoor & Sports', 4000.00, 5, 1, 'imgs/ebike.png', 2);
CALL insert_product(010, 'Tennis Racquet', 'Jack pro 2024 tennis racquet frame', 'Outdoor & Sports', 300.00, 10, 8, 'imgs/tennis.jpg', 1);

CALL update_product_price(1, 400, 1);
CALL update_product_price(10, 320, 2);

INSERT INTO shopping_cart_product (customer_id, product_id, quantity)
VALUES (1, 5, 2), (1, 9, 1), # customer 1's 2 items
       (2, 3, 1), (2, 7, 1); # customer 2's 2 items
                             # customer 3 has no items

SELECT insert_order(1) INTO @current_order;
SELECT insert_order_item(@current_order, 5, 2);
SELECT insert_order_item(@current_order, 7, 1);

SELECT insert_order(2) INTO @current_order;
SELECT insert_order_item(@current_order, 7, 1);
SELECT insert_order_item(@current_order, 10, 3);
SELECT insert_order_item(@current_order, 6, 3);

SELECT insert_order(3) INTO @current_order;
SELECT insert_order_item(@current_order, 10, 3);

SELECT insert_order(1) INTO @current_order;
SELECT insert_order_item(@current_order, 3, 4);

SELECT insert_order(2) INTO @current_order;
SELECT insert_order_item(@current_order, 2, 1);
SELECT insert_order_item(@current_order, 8, 2);
SELECT insert_order_item(@current_order, 6, 3);
SELECT insert_order_item(@current_order, 1, 4);

SELECT insert_order(3) INTO @current_order;
SELECT insert_order_item(@current_order, 9, 1);

SELECT insert_order(1) INTO @current_order;
SELECT insert_order_item(@current_order, 1, 1);

-- SELECT insert_order(2) INTO @current_order;
-- SELECT insert_order_item(@current_order, 8, 2);

SELECT insert_order(3) INTO @current_order;
SELECT insert_order_item(@current_order, 6, 3);

SELECT insert_order(1) INTO @current_order;
SELECT insert_order_item(@current_order, 4, 2);

SELECT * FROM customer;
SELECT * FROM employee;
SELECT * FROM category;
SELECT * FROM product;
SELECT * FROM product_change_history;
SELECT * FROM shopping_cart_product;
SELECT * FROM customer_order;
SELECT * FROM order_item;
