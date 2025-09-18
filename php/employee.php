<!DOCTYPE html>

<?php
require "db.php";

session_start();

if (!isset($_SESSION["employee_id"]))
{
  header("LOCATION:employee_login.php");
}

if (isset($_POST["logout"]))
{
  session_destroy();
  header("LOCATION:employee_login.php");
}
?>

<html>
  <head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <h2>Employee Dashboard</h2>

      <form method="POST" action="employee.php">
        <h5>Restock product</h5>
        <label for="restock_product_id">Product Id</label>
        <input type="number" name="restock_product_id">
        <label for="restock_quantity">Restock</label>
        <input type="number" name="restock_quantity">
        <button type="submit" name="restock" class="btn btn-primary">Restock</button>
      </form>

      <?php
      if (isset($_POST["restock"]))
      {
        $msg = restockProduct($_POST["restock_product_id"], $_POST["restock_quantity"], $_SESSION["employee_id"]);
        if ($msg[0] === true)
        {
          echo '<div class="alert alert-success mt-3" role="alert">'.$msg[1].'</div>';
        }
        else
        {
          echo '<div class="alert alert-danger mt-3" role="alert">'.$msg[1].'</div>';
        }
      }
      ?>

      <form method="POST" action="employee.php">
        <h5>Update product price</h5>
        <label for="update_price_product_id">Product Id</label>
        <input type="number" name="update_price_product_id">
        <label for="new_price">New price</label>
        <input type="number" name="new_price">
        <button type="submit" name="update_price" class="btn btn-primary">Update</button>
      </form>

      <?php
      if (isset($_POST["update_price"]))
      {
        $msg = updateProductPrice($_POST["update_price_product_id"], $_POST["new_price"], $_SESSION["employee_id"]);
        if ($msg[0] === true)
        {
          echo '<div class="alert alert-success mt-3" role="alert">'.$msg[1].'</div>';
        }
        else
        {
          echo '<div class="alert alert-danger mt-3" role="alert">'.$msg[1].'</div>';
        }
      }
      ?>

      <form method="POST" action="employee.php">
        <h5>Stock History</h5>
        <label for="stock_history_product_id">Product Id</label>
        <input type="number" name="stock_history_product_id">
        <button type="submit" name="stock_history" class="btn btn-primary">View</button>
      </form>

      <?php
      if (isset($_POST["stock_history"]))
      {
        $history = getStockHistory($_POST["stock_history_product_id"]);
      ?>
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">Timestamp</th>
              <th scope="col">Old Quantity</th>
              <th scope="col">New Quantity</th>
              <th scope="col">Change</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($history as &$event)
            {
            ?>
              <tr>
                <td><?php echo $event["change_timestamp"];?></td>
                <td><?php echo $event["old_quantity"];?></td>
                <td><?php echo $event["new_quantity"];?></td>
                <td><?php echo $event["change"];?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      <?php
      }
      ?>

      <form method="POST" action="employee.php">
        <h5>Price History</h5>
        <label for="price_history_product_id">Product Id</label>
        <input type="number" name="price_history_product_id">
        <button type="submit" name="price_history" class="btn btn-primary">View</button>
      </form>

      <?php
      if (isset($_POST["price_history"]))
      {
        $history = getPriceHistory($_POST["price_history_product_id"]);
      ?>
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">Timestamp</th>
              <th scope="col">Old Price</th>
              <th scope="col">New Price</th>
              <th scope="col">Percent Change</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($history as &$event)
            {
            ?>
              <tr>
                <td><?php echo $event["change_timestamp"];?></td>
                <td><?php echo $event["old_price"];?></td>
                <td><?php echo $event["new_price"];?></td>
                <td><?php echo $event["percent_change"];?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      <?php
      }
      ?>

      <div class="container-sm mt-5">
        <form method="POST" action="employee.php">
          <button type="submit" class="btn btn-danger" name="logout">Logout</button>
        </form>
      </div>
    </div>
  </body>
</html>