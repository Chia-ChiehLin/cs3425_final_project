<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <div class="container">
      <?php
      include "header.php";
      ?>

      <?php
      if (!$logged_in)
      {
        header("LOCATION:shop.php");
      }
      ?>

      <h4>Your Orders</h4>

      <?php
      $orders = getOrdersByCustomerId($_SESSION["customer_id"]);
      foreach ($orders as &$order)
      {
      ?>
        <div class="card w-50 my-3">
          <div class="card-body">
            <p><strong>Order #<?php echo $order["order_id"];?></strong> on <?php echo $order["order_timestamp"];?></p>
            <p>Total: $<?php echo $order["order_total"]; ?></p>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th scope="col">Product ID</th>
                  <th scope="col">Product</th>
                  <th scope="col">Price</th>
                  <th scope="col">Quantity</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $orderItems = getOrderItemsByOrderId($order["order_id"]);
              foreach ($orderItems as &$item)
              {
              ?>
                <tr>
                  <td><?php echo $item["product_id"];?></td>
                  <td><?php echo $item["product_name"];?></td>
                  <td>$<?php echo $item["price"];?></td>
                  <td><?php echo $item["quantity"];?></td>
                </tr>
              <?php
              }
              ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php
      }
      ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>

</html>