<!DOCTYPE html>

<?php
require "db.php";

session_start();

$passwordNeedsReset = false;
$employee = null;
if (isset($_POST["login"]))
{
  $employee = getEmployee($_POST["username"], $_POST["password"]);
  if ($employee != null)
  {
    $passwordNeedsReset = $employee["password_reset"];
  }
}
?>

<html>
  <head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <div class="container-sm">
      <h3>Employee Login</h3>
      <form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" class="form-control">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control">
        </div>

        <?php
        if ($passwordNeedsReset || isset($_POST["reset"]))
        {
        ?>
          <div class = "alert alert-info">
            Your password requires a reset. Please re-enter your credentials and supply a new password.
          </div>

          <div class="mb-3">
            <label for="new_password1" class="form-label">New Password</label>
            <input type="password" name="new_password1" class="form-control">
          </div>

          <div class="mb-3">
            <label for="new_password2" class="form-label">New Password</label>
            <input type="password" name="new_password2" class="form-control">
          </div>
        <?php
        }
        ?>

        <button type="submit" name="<?php if ($passwordNeedsReset) echo 'reset'; else echo 'login';?>" class="btn btn-primary">Login</button>
      </form>

      <?php
      if (isset($_POST["login"]) && !$passwordNeedsReset)
      {
        // regular login (no reset required)
        if ($employee != null)
        {
          $_SESSION["employee_id"] = $employee["employee_id"];
          header("LOCATION:employee.php");
        }
        else
        {
          echo '<div class="alert alert-danger mt-3" role="alert">Incorrect username and/or password.</div>';
        }
      }

      if (isset($_POST["reset"]))
      {
        $res = updateEmployeePassword($_POST["username"], $_POST["password"], $_POST["new_password1"], $_POST["new_password2"]);
        if ($res >= 0)
        {
          $_SESSION["employee_id"] = $res;
          header("LOCATION:employee.php");
        }
        else if ($res == -2)
        {
          echo '<div class="alert alert-danger mt-3" role="alert">All fields required.</div>';
        }
        else if ($res == -3)
        {
          echo '<div class="alert alert-danger mt-3" role="alert">New passwords do not match.</div>';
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