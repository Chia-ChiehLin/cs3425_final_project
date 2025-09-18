# 0. Setup
# Category 1: 2 products with 10 available stock each
SELECT * FROM product WHERE category_name = 'Electronics';
# Category 2: 3 products with 5 available stock each
SELECT * FROM product WHERE category_name = 'Fashion';
# Category 3: 1 product with 0 available stock
SELECT * FROM product WHERE category_name = 'Outdoor & Sports';
# 2 customer accounts
SELECT * FROM customer;
# Customer 1 has already filled 2 orders (with multiple products/quantities)
SELECT * FROM customer_order INNER JOIN order_item ON order_item.order_id = customer_order.order_id WHERE customer_id = 2; # robin/pow
# Customer 2 has some products in shopping cart but has not yet checked out the order
SELECT * FROM shopping_cart_product WHERE customer_id = 1; #batman/justice

# 1. Customer main page before login
# b. Display all categories
SELECT * FROM category;

# 2. Registration
SELECT * FROM customer;

# 3. Login, logout, password change
SELECT * FROM customer;

# 5. Show all orders
SELECT 
  *
FROM
  customer_order
INNER JOIN 
  order_item ON order_item.order_id = customer_order.order_id 
WHERE
  customer_id = 1;

# 6. Shopping cart
# a. Display items
SELECT 
  * 
FROM
  shopping_cart_product
INNER JOIN 
  product ON product.product_id = shopping_cart_product.product_id
WHERE
  customer_id = 2;
# b. Allow user to remove an item
# c. Allow user to update qty for an item
# d. Allow user to checkout the shopping cart

#7. Employee
SELECT * FROM employee;

select * from product;

