<?php
$logged_in = isset($_SESSION["customer_id"]) && !isset($_POST["logout"]);
?>

<div class="row">
  <div class="col-sm">
    <h3>Jack & Blake's eShop</h3>
  </div>
  <div class="col-sm" style="text-align: right">
    <?php
    if ($logged_in)
    {
    ?>
      Hello, <strong><?php echo $_SESSION["username"];?></strong>.
    <?php 
    }
    else
    {
      echo "Hello, <strong>Guest.</strong>";
    }
    ?>

  </div>
</div>
<div class="row justify-content-end">
  <div class="col-md-auto mb-5">
    <?php
    if (!$logged_in)
    {
    ?>
      <a class="btn btn-secondary" href="login.php">Login</a>
    <?php 
    }
    else
    {
    ?>
        <a class="btn btn-secondary" href="shop.php">Home</a>
        <a class="btn btn-secondary" href="orders.php">View Orders</a>
        <a class="btn btn-secondary" href="cart.php">Shopping Cart</a>
        <a class="btn btn-secondary" href="change_password.php">Change Password</a>
        <a class="btn btn-secondary" href="logout.php">Logout</a>
    <?php
    }
    ?>
  </div>
</div>