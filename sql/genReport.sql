USE bjkrouth;

# a) List the historic prices for a given product.
SET @historic_price_id = 1;
SELECT
  product_id,
  old_price,
  new_price,
  change_timestamp
FROM
  product_change_history
WHERE
  product_id = @historic_price_id
ORDER BY
  change_timestamp DESC;

# b) List the highest and lowest price within a given period (start time and end time) for all products
SET @report_start_time = '2024-11-03 21:00:00';
SET @report_end_time = now();
SELECT
  product_id,
  max(new_price) as max_price,
  min(new_price) as min_price
FROM
  product_change_history
WHERE
  change_timestamp >= @report_start_time and change_timestamp <= @report_end_time
GROUP BY
  product_id
ORDER BY
  product_id ASC;

# c) List how many qualities sold for each product within a specified time frame. You may ignore the ones that have not been sold.
SET @report_start_time = '2024-11-03 21:00:00';
SET @report_end_time = now();
SELECT
  order_item.product_id,
  sum(order_item.quantity) as quantity_sold
FROM 
  order_item
INNER JOIN
  customer_order on customer_order.order_id = order_item.order_id
WHERE
  order_timestamp >= @report_start_time and order_timestamp <= @report_end_time
GROUP BY 
  product_id
ORDER BY
  product_id ASC;

# d) List products below the restocking threshold and the quantity needed to reach the threshold
SELECT
  product_id,
  product_name,
  quantity,
  advised_quantity,
  advised_quantity - quantity as quantity_needed
FROM
  product
WHERE 
  quantity < advised_quantity
ORDER BY
  product_id ASC;