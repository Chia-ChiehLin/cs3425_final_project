<!DOCTYPE html>

<?php
require "db.php";

session_start();

if (isset($_POST["logout"]))
{
  session_destroy();
}
?>

<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>

  <body>
    <?php
    if (isset($_POST["add_item_to_cart"]))
    {
    ?>
      <div class="modal fade" id="cart-modal" tabindex="-1" aria-labelledby="cart-modal-label" aria-hidden="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="cart-modalLabel">Cart Notification</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php
              $res = addItemToCart($_SESSION["customer_id"], $_POST["product_id"], $_POST["quantity"]);
              if ($res === true)
              {
                echo "Successfully added item to cart";
              }
              else
              {
                echo $res;
              }
              ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
              <a type="button" class="btn btn-primary" href="cart.php">View Cart</a>
            </div>
          </div>
        </div>
      </div>
      <script>
        // modal has to be enabled client-side for it to actually work (Bootstrap magic)
        document.addEventListener("DOMContentLoaded", function() {
          let modal = new bootstrap.Modal(document.getElementById('cart-modal'));
          modal.show();
        })
      </script>
    <?php
    }
    ?>

    <div class="container">
      <?php
      include "header.php";
      ?>

      
      <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
        <label for="category">Choose a category:</label>
        <select name="category">
          <?php
          // Get categories on page load for dropdown on initial pageload
          $cats = getCategories();
          if (!isset($_POST["category"]))
          {
            $selected_category = $cats[0]['category_name'];
          }
          else
          {
            $selected_category = $_POST["category"];
          }

          foreach ($cats as &$cat)
          {?>
            <option 
              value="<?php echo $cat['category_name'];?>"
              <?php 
                  if ($cat['category_name'] === $selected_category) echo ' selected';
              ?>
            >
              <?php echo $cat['category_name']?>
            </option>
          <?php
          }  
          ?>
        </select>
        <button type="submit" class="btn btn-primary ml-2">Browse</button>
      </form>
      
      <div class="container-sm">
        <?php
        // Get items on page load and when dropdown category form is submitted
        if (isset($_POST["category"]))
        {
          $selected_category = $_POST["category"];
        }

        $items = getItemsByCategory($selected_category);
        foreach ($items as &$item)
        { ?>
          <div class="card w-50 my-3">
            <div class="card-body">
              <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $item['product_id'];?>">
                <h5 class="card-title"><?php echo $item['product_name']; ?></h5>
                <img src="<?php echo $item['img_path']?>" class="img-fluid">
                <p><?php echo $item['product_description'];?></p>
                <p><?php echo $item['quantity'];?> in stock</p>
                <p>$<?php echo $item['price'];?></p>
                <?php
                if ($logged_in)
                {
                ?>
                <div class="card-footer bg-transparent">
                  <div class="form-group row">
                    <div class="col-md-auto">
                      <label for="quantity" class="col-form-label">Quantity:</label>
                    </div>
                    <div class="col-sm">
                      <input type="number" name="quantity" class="form-control" style="width:75px" min="1" max="<?php echo $item['quantity'] ?>" value="1">
                    </div>
                    <div class="col-sm" style="text-align: right">
                      <button type="submit" name="add_item_to_cart" class="btn btn-dark" <?php if ($item['quantity'] <= 0) echo "disabled"?>>Add to Cart</button>
                    </div>
                  </div>
                </div>
                <?php
                }
                ?>
              </form>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  </body>
</html>