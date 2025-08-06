<?php
session_start();
include_once("customerheader.php");
include("../dboperation.php");
$obj = new dboperation();
$s = 1;

$loginId = $_SESSION['loginId'];

$sql = " SELECT * FROM tbl_cart INNER JOIN tbl_customer ON tbl_cart.customerid = tbl_customer.customerid
inner join tbl_product on tbl_cart.productid=tbl_product.productid WHERE tbl_customer.loginid = '$loginId' AND tbl_cart.status = 'cart' ";
$res = $obj->executequery($sql);

$grandTotal = 0; 
?>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-10">

      <h3 class="mb-4 text-primary">
        <i class="bi bi-cart-fill me-2"></i>Your Cart
      </h3>

      <?php while($display = mysqli_fetch_array($res)) {
        $amount = $display['price'] * $display['quantity'];
        $grandTotal += $amount;
      ?>
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="row align-items-center">

            <!-- Image + Product Name -->
            <div class="col-md-4 d-flex align-items-center">
              <img src="../uploads/<?php echo $display['photo']; ?>" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;" alt="">
              <div class="ms-3">
                <h6 class="mb-0"><?php echo $display['productname']; ?></h6>
                <small class="text-muted">₹<?php echo number_format($display['price'], 2); ?> each</small>
              </div>
            </div>

            <!-- Quantity Update Form -->
            <div class="col-md-4 text-center">
            <form action="update_quantity.php" method="post" class="d-flex align-items-center justify-content-center gap-2">
  <input type="hidden" name="detailsid" value="<?php echo $display['detailsid']; ?>" />
  <input type="hidden" name="price" value="<?php echo $display['price']; ?>">


  <button type="button" class="btn btn-light p-1" onclick="changeQuantity(this, -1)">
    <i class="bi bi-dash"></i>
  </button>

  <input type="text" name="quantity" 
         value="<?php echo $display['quantity']; ?>" 
         class="form-control text-center quantity-input" 
         style="width: 60px; border: none; outline: none; box-shadow: none;" />

  <button type="button"   class="btn btn-light p-1" onclick="changeQuantity(this, 1)">
    <i class="bi bi-plus"></i>
  </button>

  <button type="submit" name="submit" style="background-color: #DEAD6F; color: white; width: 80px; border-radius: 5px; border: none;" class="btn btn-sm">
    <i class="bi bi-pencil-square me-1"></i> Update
  </button>

  



</form>

<script>
  function changeQuantity(button, change) {
    const input = button.parentElement.querySelector('.quantity-input');
    let current = parseInt(input.value) || 0;
    current += change;
    if (current < 1) current = 1; // optional: prevent going below 1
    input.value = current;
  }
</script>

            </div>

            <!-- Price + Delete -->
            <div class="col-md-4 text-end">
              <div class="d-flex justify-content-end align-items-center gap-3">
                <div>
                  <strong>₹<?php echo number_format($amount, 2); ?></strong>
                </div>



                <form action="delete_cart.php" method="post">
                  <input type="hidden" name="detailsid" value="<?php echo $display['detailsid']; ?>">
                  <button type="submit" name="submit"    class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>



              </div>
            </div>

          </div>
        </div>
      </div>
      <?php } ?>

   
      

      <!-- Checkout Button -->

      
      <div class="text-center mt-4">
      <h5 class="fw-bold">Grand Total: ₹<?php echo number_format($grandTotal, 2); ?></h5>


  <a href="checkout.php" 
     style="display: inline-block; background-color: #DEAD6F; color: white; padding: 12px 24px; width: 250px; border-radius: 8px; border: none; font-size: 16px; font-weight: bold; text-decoration: none;">
    <i class="bi bi-box-arrow-right me-2"></i>Continue to Checkout
  </a>
</div>


    </div>
  </div>
</div>

<script>
  function changeQuantity(button, change) {
    const input = button.parentElement.querySelector('.quantity-input');
    let current = parseInt(input.value) || 1;
    current += change;
    if (current < 1) current = 1;
    input.value = current;
  }
</script>

<?php include_once("customerfooter.php"); ?>
