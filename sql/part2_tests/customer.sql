# 1. Registration
SELECT * FROM customer;

# 2. Login, logout, and password change
# c) Enable customers to change their passwords from the main page
SELECT * FROM customer WHERE username='venom';

# 3. Product browsing
# a) Show all categories
SELECT * FROM category;
# b) Allow user to choose a category to list all products
SELECT * FROM product;

# 4. View orders
# a) Show all orders
# b) Show order details
SELECT 
  customer_order.order_id,
  customer_order.order_timestamp,
  customer_order.order_total,
  order_item.product_id,
  product.product_name,
  order_item.price,
  order_item.quantity
FROM 
  customer_order
INNER JOIN
  order_item on order_item.order_id = customer_order.order_id
INNER JOIN
  customer on customer.customer_id = customer_order.customer_id
INNER JOIN
  product on product.product_id = order_item.product_id
WHERE
  customer.username = 'batman'
ORDER BY
  customer_order.order_timestamp DESC;

# 5. Shopping Cart
# a) Display items in shopping cart
SELECT 
  product.product_name,
  product.price,
  shopping_cart_product.quantity
FROM
  shopping_cart_product
INNER JOIN
  product ON product.product_id = shopping_cart_product.product_id
WHERE
  customer_id = (SELECT customer_id FROM customer WHERE username = 'batman');
  
SELECT quantity FROM product WHERE product_name = 'Mountain Ebike';

SELECT
  product_name,
  quantity
FROM
  product
WHERE
  product_name in ('Smart LED TV', 'Casual leather shoes', 'Mountain Ebike');
  
SELECT
  *
FROM
  customer_order
WHERE
  customer_id = (SELECT customer_id FROM customer WHERE username = 'batman');
  
SELECT 
  order_item.order_id,
  order_item.product_id,
  product.product_name,
  order_item.quantity,
  order_item.price
FROM
  order_item 
INNER JOIN
  product on product.product_id = order_item.product_id
WHERE
  order_id = 12;