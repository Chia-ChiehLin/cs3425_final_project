# 1. Login
SELECT * FROM employee;

# 2. Restock product
SELECT product_id, quantity FROM product WHERE product_id = 1;

# 3. Change product price
SELECT product_id, price FROM product WHERE product_id = 1;

# 4. Stock history
SELECT
  change_timestamp,
  old_quantity,
  new_quantity,
  new_quantity - old_quantity as 'change'
FROM
  product_change_history
WHERE
  product_id = 1 AND (old_quantity != new_quantity OR old_quantity is null);
  
SELECT * FROM order_item WHERE product_id = 1;

# 5. Price history
SELECT
  change_timestamp,
  old_price,
  new_price,
  round((new_price - old_price)/old_price * 100, 2) as 'percent_change'
FROM
  product_change_history
WHERE
  product_id = 1 AND (old_price != new_price OR (old_price is null AND employee_id is not null));