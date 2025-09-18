<?php
function connectDB()
{
  $config = parse_ini_file("/local/my_web_files/bjkrouth/db.ini");
  $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
  $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  return $dbh;
}

function getUser($username, $password)
{
  try
  {
    $dbh = connectDB();
    $statement = $dbh->prepare("
      SELECT 
        *
      FROM
        customer
      WHERE 
        username = :username and customer_password = sha2(:password, 256)");
    $statement->bindParam(":username", $username);
    $statement->bindParam(":password", $password);
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return $row;
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function getEmployee($username, $password)
{
  try
  {
    $dbh = connectDB();
    $statement = $dbh->prepare("
      SELECT
        *
      FROM
        employee
      WHERE
        username = :username and employee_password = sha2(:password, 256)
    ");
    $statement->bindParam(":username", $username);
    $statement->bindParam(":password", $password);
    $statement->execute();
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    return $row;
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function updateEmployeePassword($username, $oldPassword, $newPassword1, $newPassword2)
{
  try
  {
    if ($username == null || $oldPassword == null || $newPassword1 == null || $newPassword2 == null)
    {
      return -2;
    }

    if ($newPassword1 != $newPassword2)
    {
      return -3;
    }

    $dbh = connectDB();
    
    $statement = $dbh->prepare("SELECT update_employee_password(?, ?, ?)");
    $statement->execute([$username, $oldPassword, $newPassword1]);
    $val = $statement->fetchColumn();

    // return employee_id on success, -1 on bad username/password
    return $val; 
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function register($username, $password, $password2, $firstName, $lastName, $email, $shippingAddress)
{
  try
  {
    if ($username == null || $password == null || $password2 == null || $firstName == null || $lastName == null || $email == null || $shippingAddress == null)
    {
      return -2;
    }

    if ($password != $password2)
    {
      // passwords don't match
      return 0;
    }

    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT register_customer(?, ?, ?, ?, ?, ?);
    ");
    $statement->execute([$username, $password, $firstName, $lastName, $email, $shippingAddress]);
    $res = $statement->fetchColumn();
    return $res;
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function getCategories()
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("SELECT 'All' AS category_name UNION SELECT category_name FROM category;");
    $statement->execute();
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return [$e->getMessage()];
  }
}

function getItemsByCategory($category)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("CALL get_items_by_category(?)");
    $statement->execute([$category]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function updateCustomerPassword($customerId, $old_password, $new_password)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("CALL update_customer_password(?, ?, ?)");
    $statement->execute([$customerId, $old_password, $new_password]);
    return true;
  }
  catch (PDOException $e)
  {
    return false;
  }
}

function addItemToCart($customerId, $productId, $quantity)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("SELECT count(*) FROM shopping_cart_product WHERE customer_id = ? AND product_id = ?;");
    $statement->execute([$customerId, $productId]);
    $alreadyInCart = $statement->fetchColumn();
    if ($alreadyInCart)
    {
      $statement = $dbh->prepare("UPDATE shopping_cart_product SET quantity = ? WHERE customer_id = ? AND product_id = ?;");
      $statement->execute([$quantity, $customerId, $productId]);
      return true;
    }
    else
    {
      $statement = $dbh->prepare("INSERT INTO shopping_cart_product VALUES(?, ?, ?);");
      $statement->execute([$customerId, $productId, $quantity]);
      return true;
    }
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function getShoppingCart($customerId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("CALL get_shopping_cart(?)");
    $statement->execute([$customerId]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return null;
  }
}

function updateShoppingCart($customerId, $productId, $quantity)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      UPDATE
        shopping_cart_product
      SET
        quantity = ?
      WHERE
        customer_id = ? AND product_id = ?;
    ");
    $statement->execute([$quantity, $customerId, $productId]);
    return true;
  }
  catch (PDOException $e)
  {
    return false;
  }
}

function removeFromShoppingCart($customerId, $productId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      DELETE FROM
        shopping_cart_product
      WHERE
        customer_id = ? AND product_id = ?;
    ");
    $statement->execute([$customerId, $productId]);
    return true;
  }
  catch (PDOException $e)
  {
    return false;
  } 
}

function checkout($customerId, $shoppingCart)
{
  try
  {
    $dbh = connectDB();

    $dbh->beginTransaction();
    $statement = $dbh->prepare("SELECT insert_order(:customerId);");
    $statement->bindParam(":customerId", $customerId);
    $statement->execute();

    $orderId = $statement->fetchColumn();

    $index = 0;
    foreach ($shoppingCart as &$item)
    {
      $statement = $dbh->prepare("SELECT insert_order_item(:orderId, :productId, :quantity);");
      $statement->bindParam(":orderId", $orderId);
      $statement->bindParam(":productId", $item["product_id"]);
      $statement->bindParam(":quantity", $item["quantity"]);
      $statement->execute();
      
      $isSufficientStockForPurchase = $statement->fetchColumn(); // returns 0 if there is not enough stock
      if (!$isSufficientStockForPurchase)
      {
        $dbh->rollBack();
        return [false, $index];
      }

      $index++;
    }
    
    $statement = $dbh->prepare("DELETE FROM shopping_cart_product WHERE customer_id = ?;");
    $statement->execute([$customerId]);    

    $dbh->commit();

    return [true, $orderId];    
  }
  catch (PDOException $e)
  {
    return $e->getMessage();
  }
}

function getProductStockById($productId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT
        quantity
      FROM
        product
      WHERE
        product_id = ?
    ");
    $statement->execute([$productId]);
    return $statement->fetchColumn();
  }
  catch (PDOException $e)
  {
    return false;
  } 
}

function getOrdersByCustomerId($customerId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT
        order_id, 
        order_timestamp, 
        order_total
      FROM
        customer_order
      WHERE
        customer_id = ?
      ORDER BY
        order_timestamp DESC;
      ");
    $statement->execute([$customerId]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return null;
  }
}

function getOrderItemsByOrderId($orderId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT
        product.product_id,
        product.product_name,
        order_item.price,
        order_item.quantity
      FROM
        order_item
      INNER JOIN
        product on product.product_id = order_item.product_id
      WHERE
        order_id = ?;
    ");
    $statement->execute([$orderId]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return null;
  }
}

function restockProduct($productId, $restockAmount, $employeeId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("CALL restock_product(?, ?, ?);");
    $statement->execute([$productId, $restockAmount, $employeeId]);

    return [true, "Successfully restocked product."];
  }
  catch (PDOException $e)
  {
    return [false, $e->getMessage()];
  }
}

function updateProductPrice($productId, $newPrice, $employeeId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("CALL update_product_price(?, ?, ?);");
    $statement->execute([$productId, $newPrice, $employeeId]);

    return [true, "Successfully updated product price."];
  }
  catch (PDOException $e)
  {
    return [false, $e->getMessage()];
  }
}

function getStockHistory($productId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT
        change_timestamp,
        old_quantity,
        new_quantity,
        new_quantity - old_quantity as 'change'
      FROM
        product_change_history
      WHERE
        product_id = ? AND (old_quantity != new_quantity OR old_quantity is null);
    ");

    $statement->execute([$productId]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return null;
  }
}

function getPriceHistory($productId)
{
  try
  {
    $dbh = connectDB();

    $statement = $dbh->prepare("
      SELECT
        change_timestamp,
        old_price,
        new_price,
        round((new_price - old_price)/old_price * 100, 2) as 'percent_change'
      FROM
        product_change_history
      WHERE
        product_id = ? AND (old_price != new_price OR (old_price is null AND employee_id is not null));
    ");

    $statement->execute([$productId]);
    return $statement->fetchAll();
  }
  catch (PDOException $e)
  {
    return null;
  }
}

?>