<!DOCTYPE html>

<?php
require "db.php";

session_start();
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <div class="container-sm">
      <h3>Change Password</h3>
      <?php
      if (isset($_SESSION["customer_id"]))
      {
      ?>
      <form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
        <div class="mb-3">
          <label for="old_password" class="form-label">Old Password</label>
          <input type="password" name="old_password" class="form-control">
        </div>

        <div class="mb-3">
          <label for="new_password1" class="form-label">New Password</label>
          <input type="password" name="new_password1" class="form-control">
        </div>

        <div class="mb-3">
          <label for="new_password2" class="form-label">New Password</label>
          <input type="password" name="new_password2" class="form-control">
        </div>

        <button type="submit" name="update_password" class="btn btn-primary">Change Password</button>
        <a class="btn btn-secondary" href="shop.php">Return Home</a>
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
      if (isset($_POST["update_password"]))
      {
        $user = getUser($_SESSION["username"], $_POST["old_password"]);
        if ($_POST["new_password1"] === $_POST["new_password2"])
        {
          if ($user != null)
          {
            if (updateCustomerPassword($_SESSION["customer_id"], $_POST["old_password"], $_POST["new_password1"]))
            {
              echo '<div class="alert alert-success mt-3" role="alert">Password successfully changed.</div>';
            }
            else
            {
              echo '<div class="alert alert-danger mt-3" role="alert">Something went wrong.</div>';
            }
          }
          else
          {
            echo '<div class="alert alert-danger mt-3" role="alert">Incorrect password.</div>';
          }
        }
        else
        {
          echo '<div class="alert alert-danger mt-3" role="alert">New passwords do not match.</div>';
        }
      }
      ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>

</html>