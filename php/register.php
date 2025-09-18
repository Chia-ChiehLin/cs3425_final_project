<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <div class="container-sm">
      <h3>Register</h3>
      <form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" class="form-control">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
          <label for="password_retype">Retype Password</label>
          <input type="password" name="password_retype" class="form-control">
        </div>

        <div class="mb-3">
          <label for="first_name">First Name</label>
          <input type="text" name="first_name" class="form-control">
        </div>

        <div class="mb-3">
          <label for="last_name">Last Name</label>
          <input type="text" name="last_name" class="form-control">
        </div>

        <div class="mb-3">
          <label for="email">Email</label>
          <input type="text" name="email" class="form-control">
        </div>
      
        <div class="mb-3">
          <label for="shipping_address">Shipping Address</label>
          <input type="text" name="shipping_address" class="form-control">
        </div>

        <button type="submit" name="register" class="btn btn-primary">Register</button>
        <a class="btn btn-danger" href="shop.php">Cancel</a>
      </form>

      <?php
        if (isset($_POST["register"]))
        {
          $res = register($_POST["username"], $_POST["password"], $_POST["password_retype"], $_POST["first_name"], $_POST["last_name"], $_POST["email"], $_POST["shipping_address"]);
          if ($res > 0)
          {
            // set session user variables
            $_SESSION["customer_id"] = $res;
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["first_name"] = $_POST["first_name"];
            // go to main page
            header("LOCATION:shop.php");
          }
          else if ($res === -2)
          {
            echo '<div class="alert alert-danger mt-3" role="alert">All fields are required</div>';
          }
          else if ($res === -1)
          {
            echo '<div class="alert alert-danger mt-3" role="alert">Username is already taken</div>';
          }
          else if ($res === 0)
          {
            echo '<div class="alert alert-danger mt-3" role="alert">Passwords do not match!</div>';
          }
          else
          {
            echo '<div class="alert alert-danger mt-3" role="alert">'.$res.'</div>';
          }
        }
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>

</html>