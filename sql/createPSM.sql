USE bjkrouth;

DROP PROCEDURE IF EXISTS create_employee;
DELIMITER $$
CREATE PROCEDURE create_employee (
  employee_id int,
  username varchar(256),
  email varchar(256)
)
BEGIN
  INSERT INTO employee (employee_id, username, employee_password, email, password_reset) VALUES
    (employee_id, username, sha2('password', 256), email, 1);
END$$
DELIMITER ;

-- call create_employee(1, 'test employee', 'employee@business.com');
-- select * from employee;

DROP PROCEDURE IF EXISTS insert_category;
DELIMITER $$
CREATE PROCEDURE insert_category (
  category_name varchar(256),
  category_description text
)
BEGIN
  INSERT INTO category (category_name, category_description) VALUES
    (category_name, category_description);
END$$
DELIMITER ;

-- call insert_category('test category', 'a test category');
-- select * from category;

DROP PROCEDURE IF EXISTS insert_product;
DELIMITER $$
CREATE PROCEDURE insert_product (
  product_id int,
  product_name varchar(256),
  product_description text,
  category_name varchar(256),
  price decimal(15,2),
  advised_quantity int,
  quantity int,
  img_path varchar(256),
  last_updated_by_id int
)
BEGIN
  INSERT INTO product (product_id, product_name, product_description, category_name, price, advised_quantity, quantity, img_path, last_updated_by_id) VALUES
    (product_id, product_name, product_description, category_name, price, advised_quantity, quantity, img_path, last_updated_by_id);
END$$
DELIMITER ;

-- call insert_product(1, 'product', 'a test product', 'test category', 123, 1, 2, 'path', 1);
-- select * from product;

DROP PROCEDURE IF EXISTS update_product_price;
DELIMITER $$
CREATE PROCEDURE update_product_price (
  product_id int,
  new_price int,
  updated_by_id int
)
BEGIN
  UPDATE product SET price = new_price, last_updated_by_id = updated_by_id WHERE product.product_id = product_id;
END$$
DELIMITER ;

-- call update_product_price(1, 456, 1);
-- select * from product;

DROP PROCEDURE IF EXISTS restock_product;
DELIMITER $$
CREATE PROCEDURE restock_product (
  product_id int,
  restock_amount int,
  updated_by_id int
)
BEGIN
  UPDATE product SET quantity = quantity + restock_amount, last_updated_by_id = updated_by_id WHERE product.product_id = product_id;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS get_items_by_category;
DELIMITER $$
CREATE PROCEDURE get_items_by_category (
  category varchar(256)
)
BEGIN
  if category = 'All' then
	  SELECT 
		  product_id,
		  product_name,
		  product_description,
		  price,
		  img_path,
		  quantity
	  FROM
      product
    WHERE 
      discontinued = 0;
  else
    SELECT 
      product_id,
      product_name,
      product_description,
      price,
      img_path,
      quantity
    FROM
      product
    WHERE 
      category_name = category AND discontinued = 0;
  end if;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS get_shopping_cart;
DELIMITER $$
CREATE PROCEDURE get_shopping_cart (
	customer_id int
)
BEGIN
	SELECT
      shopping_cart_product.product_id,
      product.product_name,
      product.price,
      shopping_cart_product.quantity
    FROM
      shopping_cart_product
	INNER JOIN
      product ON product.product_id = shopping_cart_product.product_id
    WHERE
      shopping_cart_product.customer_id = customer_id
	ORDER BY
      shopping_cart_product.product_id;
END$$
DELIMITER ;

-- call restock_product(1, 999);
-- select * from product;

DROP PROCEDURE IF EXISTS update_customer_password;
DELIMITER $$
CREATE PROCEDURE update_customer_password (
	customer_id int,
    customer_password varchar(256),
    new_password varchar(256)
)
BEGIN
	UPDATE customer SET customer.customer_password = sha2(new_password, 256) WHERE customer.customer_id = customer_id AND customer.customer_password = sha2(customer_password, 256);
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS update_employee_password;
DELIMITER $$
CREATE FUNCTION update_employee_password (
  employee_username varchar(256),
  old_password varchar(256),
  new_password varchar(256)
)
RETURNS int
BEGIN
  DECLARE update_employee_id INT;
  SELECT 
    employee_id INTO update_employee_id
  FROM 
    employee
  WHERE
    employee.username = employee_username AND employee.employee_password = sha2(old_password, 256);
    
  if update_employee_id is null then
    return -1;
  end if;
  
  UPDATE employee SET employee.employee_password = sha2(new_password, 256), employee.password_reset = 0 WHERE employee_id = update_employee_id;
  return update_employee_id;
  
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS register_customer;
DELIMITER $$
CREATE FUNCTION register_customer (
  username varchar(100),
  customer_password varchar(100),
  first_name varchar(100),
  last_name varchar(100),
  email varchar(256),
  shipping_address varchar(256)
) 
RETURNS int
BEGIN
  DECLARE duplicate_username int;
  SELECT count(*) INTO duplicate_username FROM customer WHERE customer.username = username;
  
  if duplicate_username = 0 then
    INSERT INTO customer (username, customer_password, first_name, last_name, email, shipping_address)
    VALUES (username, sha2(customer_password, 256), first_name, last_name, email, shipping_address);
    
    return last_insert_id();
  else 
    return -1;
  end if;
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS insert_order;
DELIMITER $$
CREATE FUNCTION insert_order (
  customer_id int
)
RETURNS int
BEGIN
  INSERT INTO customer_order (customer_id, order_timestamp, order_status) VALUES
    (customer_id, now(), 'NEW');
  RETURN last_insert_id();
END$$
DELIMITER ;

-- insert into customer (username, customer_password, first_name, last_name, email, shipping_address) values ('test customer', sha2('blah', 256), 'test', 'customer', 'test@customer.org', 'foo street');
-- select * from customer;
-- select insert_order(1);
-- select * from customer_order;

DROP FUNCTION IF EXISTS insert_order_item;
DELIMITER $$
CREATE FUNCTION insert_order_item (
  purchased_order_id int,
  purchased_product_id int,
  purchased_quantity int
)
RETURNS int
BEGIN
  # Figure out product's quantity and price
  DECLARE current_product_quantity int; # this isn't used right now but will be for checking in phase 2
  DECLARE current_product_price int;
  
  SELECT quantity, price INTO current_product_quantity, current_product_price FROM product WHERE product.product_id = purchased_product_id; 
  
  if (current_product_quantity < purchased_quantity) then
	return 0;
  end if;
  
  # Create new order item
  INSERT INTO order_item (order_id, product_id, quantity, price) VALUES
	(purchased_order_id, purchased_product_id, purchased_quantity, current_product_price);
	
  #  Update product stock
  UPDATE product SET product.quantity = product.quantity - purchased_quantity, product.last_updated_by_id = null WHERE product.product_id = purchased_product_id;
  
  RETURN 1; # this will probably be if order_item can be added or not in phase 2
END$$
DELIMITER ;

-- select insert_order_item(1, 1, 50);
-- select * from order_item;

DROP TRIGGER IF EXISTS update_product_history_after_insert;
DELIMITER $$
CREATE TRIGGER update_product_history_after_insert
  AFTER INSERT ON product
  FOR EACH ROW
BEGIN
  INSERT INTO product_change_history (
    employee_id,
    product_id,
    change_timestamp,
    old_name,
    new_name,
    old_description,
    new_description,
    old_category,
    new_category,
    old_price,
    new_price,
    old_advised_quantity,
    new_advised_quantity,
    old_quantity,
    new_quantity,
    old_img_path,
    new_img_path,
    old_discontinued,
    new_discontinued)
  VALUES (
    NEW.last_updated_by_id,
    NEW.product_id,
    now(),
    null,
    new.product_name,
    null,
    new.product_description,
    null,
    new.category_name,
    null,
    new.price,
    null,
    new.advised_quantity,
    null,
    new.quantity,
    null,
    new.img_path,
    null,
    new.discontinued
  );
END$$
DELIMITER ;

-- call insert_product(100, 'product2', 'a test product', 'test category', 123, 1, 2, 'path', 1);
-- select * from product_change_history;

DROP TRIGGER IF EXISTS update_product_history_after_update;
DELIMITER $$
CREATE TRIGGER update_product_history_after_update
  AFTER UPDATE ON product
  FOR EACH ROW
BEGIN
  INSERT INTO product_change_history (
    employee_id,
    product_id,
    change_timestamp,
    old_name,
    new_name,
    old_description,
    new_description,
    old_category,
    new_category,
    old_price,
    new_price,
    old_advised_quantity,
    new_advised_quantity,
    old_quantity,
    new_quantity,
    old_img_path,
    new_img_path,
    old_discontinued,
    new_discontinued)
  VALUES (
    NEW.last_updated_by_id,
    NEW.product_id,
    now(),
    old.product_name,
    new.product_name,
    old.product_description,
    new.product_description,
    old.category_name,
    new.category_name,
    old.price,
    new.price,
    old.advised_quantity,
    new.advised_quantity,
    old.quantity,
    new.quantity,
    old.img_path,
    new.img_path,
    old.discontinued,
    new.discontinued
  );
END$$
DELIMITER ;

-- call update_product_price(1, 123, 1);
-- call update_product_price(100, 456, 1);
-- select * from product_change_history;

DROP TRIGGER IF EXISTS check_product_before_update;
DELIMITER $$
CREATE TRIGGER check_product_before_update
  BEFORE UPDATE ON product
  FOR EACH ROW
BEGIN
  if NEW.product_id != OLD.product_id
  then
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'The product id is not allowed to be changed';
  end if;
END$$
DELIMITER ;

-- update product set product_id = 1000 where product_id = 1;

DROP TRIGGER IF EXISTS no_delete_on_product;
DELIMITER $$
CREATE TRIGGER no_delete_on_product
  BEFORE DELETE ON product
  FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Products cannot be deleted';
END$$
DELIMITER ;

-- delete from product where product_id = 1;

DROP TRIGGER IF EXISTS update_order_total_after_insert;
DELIMITER $$
CREATE TRIGGER update_order_total_after_insert
  AFTER INSERT ON order_item
  FOR EACH ROW
BEGIN
  DECLARE total_price decimal(15,2);
  SELECT sum(price * quantity) INTO total_price FROM order_item WHERE order_id = NEW.order_id;
  UPDATE customer_order SET order_total = total_price WHERE order_id = NEW.order_id;
END$$
DELIMITER ;  

-- select insert_order_item(1, 100, 50);
-- select * from order_item;
-- select * from customer_order;

DROP TRIGGER IF EXISTS update_order_total_after_update;
DELIMITER $$
CREATE TRIGGER update_order_total_after_update
  AFTER UPDATE ON order_item
  FOR EACH ROW
BEGIN
  DECLARE total_price decimal(15,2);
  SELECT sum(price * quantity) INTO total_price FROM order_item WHERE order_id = NEW.order_id;
  UPDATE customer_order SET order_total = total_price WHERE order_id = NEW.order_id;
END$$
DELIMITER ;  

-- update order_item set quantity = 100 where order_id = 1 and product_id = 1;
-- select * from order_item;
-- select * from customer_order;

DROP TRIGGER IF EXISTS update_order_total_after_delete;
DELIMITER $$
CREATE TRIGGER update_order_total_after_delete
  AFTER DELETE ON order_item
  FOR EACH ROW
BEGIN
  DECLARE total_price decimal(15,2);
  SELECT sum(price * quantity) INTO total_price FROM order_item WHERE order_id = OLD.order_id;
  UPDATE customer_order SET order_total = total_price WHERE order_id = OLD.order_id;
END$$
DELIMITER ;  

-- delete from order_item where order_id = 1 and product_id = 1;
-- select * from order_item;
-- select * from customer_order;
