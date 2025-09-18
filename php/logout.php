<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <div class="container-sm">
      <h3>Logout</h3>
      <?php
      if (isset($_SESSION["customer_id"]))
      {
      ?>
      <form method="post" action="shop.php">
        <p>You are currently logged in as <strong><?php echo $_SESSION["username"];?></strong>. Are you sure you would like to logout?</p>
        <button type="submit" name="logout" class="btn btn-danger">Logout</button>
        <button class="btn btn-success" href="shop.php">Return Home</button>
      </form>
      <?php
      }
      else
      {
      ?>
        <div class="alert alert-danger mt-3" role="alert">Uh oh. You don't appear to be logged in.</div>
      <?php
      }
      ?>

      <?php
      if (isset($_POST["logout"]))
      {
        $user = getUser($_POST["username"], $_POST["password"]);
        if ($user != null)
        {
          
        }
        else
        {
          echo '<div class="alert alert-danger mt-3" role="alert">Incorrect username and/or password.</div>';
        }
      }
      ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>

</html>