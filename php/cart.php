<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart</title>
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

      $cartOperationResult = null;
      if (isset($_POST["update"]))
      {
        $cartOperationResult = updateShoppingCart($_SESSION["customer_id"], $_POST["product_id"], $_POST["quantity"]);
      }
      else if (isset($_POST["remove"]))
      {
        $cartOperationResult = removeFromShoppingCart($_SESSION["customer_id"], $_POST["product_id"]);
      }

      $shoppingCartProducts = getShoppingCart($_SESSION["customer_id"]);
      // product_id, product_name, price, quantity
      if (isset($_POST["checkout"]))
      {
        $res = checkout($_SESSION["customer_id"], $shoppingCartProducts);
        if ($res[0] === true)
        {
        ?>
          <div class="alert alert-success">Order #<?php echo $res[1]?> was successfully placed!</div>
        <?php
        }
        else if ($res[0] === false && $res[1] >= 0)
        {
          $currentProductQuantity = getProductStockById($shoppingCartProducts[$res[1]]["product_id"]);
        ?>
          <div class="alert alert-danger">There are currently only <?php echo $currentProductQuantity;?> units in stock for <?php echo $shoppingCartProducts[$res[1]]["product_name"]?>. Please update your cart.</div>
        <?php
        }
        else
        {
          echo $res;
        }
      }
      else if (count($shoppingCartProducts) === 0)
      {
        echo 'Your cart is empty.';
      }
      else
      {
      ?>
        <h5>Cart</h5>
        <table class="table table-sm">
          <thead>
            <tr>
              <th scope="col">Product Id</th>
              <th scope="col">Product Name</th>
              <th scope="col">Price</th>
              <th scope="col">Quantity</th>
              <th scope="col" colspan="2" style="text-align:center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($shoppingCartProducts as &$prod)
            {
            ?>
              <tr>
                <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
                  <input type="hidden" name="product_id" value="<?php echo $prod["product_id"]; ?>">
                  <td><?php echo $prod["product_id"];?></td>
                  <td><?php echo $prod["product_name"];?></td>
                  <td>$<?php echo $prod["price"];?></td>
                  <td><input type="number" name="quantity" value="<?php echo $prod["quantity"];?>" min="0"></td>
                  <td style="text-align:center"><button class="btn btn-light" type="submit" name="update">Update</button></td>
                  <td style="text-align:center"><button class="btn btn-danger" type="submit" name="remove">Remove</button></td>
                </form>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>

        <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
          <button type="submit" name="checkout" class="btn btn-primary">Checkout</button>
        </form>

      <?php
      }

      if ($cartOperationResult !== null)
      {
        if ($cartOperationResult === true)
        {
        ?>
          <div id="cart-mod-alert" class="my-5 alert alert-success">Cart modification successful</div>
        <?php
        }
        else
        {
        ?>
          <div id="cart-mod-alert" class="my-5 alert alert-danger">Cart modification not successful</div>
        <?php
        }
        ?>

        <script>
          setTimeout(
            function () {
              let alert = document.getElementById("cart-mod-alert");
              alert.style.display = "none";
            }
            , 5000
          );
        </script>
      <?php
      }
      ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>


</html>
