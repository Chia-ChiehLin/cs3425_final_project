<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <div class="container-sm">
      <h3>Login</h3>
      <form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" class="form-control">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" name="login" class="btn btn-primary">Login</button>
        <a class="btn btn-secondary" href="register.php">Register</a>
      </form>

      <?php
      if (isset($_POST["login"]))
      {
        $user = getUser($_POST["username"], $_POST["password"]);
        if ($user != null)
        {
          $_SESSION["customer_id"] = $user["customer_id"];
          $_SESSION["username"] = $user["username"];
          $_SESSION["first_name"] = $user["first_name"];
          header("LOCATION:shop.php");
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