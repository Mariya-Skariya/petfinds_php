<?php
session_start();
include_once("customerheader.php");
include("../dboperation.php");
$obj = new dboperation();

$loginId = $_SESSION['loginId'];


$sql = "SELECT * FROM tbl_cart 
        INNER JOIN tbl_customer ON tbl_cart.customerid = tbl_customer.customerid
        INNER JOIN tbl_product ON tbl_cart.productid = tbl_product.productid 
        WHERE tbl_customer.loginid = '$loginId' AND tbl_cart.status = 'cart'";
$res = $obj->executequery($sql);

$grandTotal = 0;
while ($row = mysqli_fetch_array($res)) {
    $grandTotal += $row['price'] * $row['quantity'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <h3 class="mb-4 text-primary"><i class="bi bi-credit-card me-2"></i>Payment Details</h3>

      <!-- Payment Form -->
      <form action="payment_action.php" method="post" class="card shadow p-4">
      <input type="hidden" name="total" value="<?php echo $grandTotal; ?>">


  <!-- Full Name -->
  <div class="mb-3">
    <label for="fullname" class="form-label">Full Name</label>
    <input type="text" name="fullname" id="fullname" class="form-control" required>
  </div>

  <!-- Card Number -->
  <div class="mb-3">
    <label for="cardnumber" class="form-label">Card Number</label>
    <input type="text" name="cardnumber" id="cardnumber" class="form-control" maxlength="16" pattern="\d{16}" required placeholder="crad number">
  </div>

  <!-- CVV & Expiry Date -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="cvv" class="form-label">CVV</label>
      <input type="text" name="cvv" id="cvv" class="form-control" maxlength="4" pattern="\d{3,4}" required placeholder="123">
    </div>

    <div class="col-md-6 mb-3">
      <label for="expdate" class="form-label">Expiry Date</label>
      <input type="month" name="expdate" id="expdate" class="form-control" required>
    </div>
  </div>

  <!-- Grand Total -->
  <div class="mb-4">
    <h5 class="fw-bold text-end">Total: ₹<?php echo number_format($grandTotal, 2); ?></h5>
  </div>

  <!-- Submit Button -->
  <div class="text-center">
    <button type="submit" name="submit" class="btn btn-success px-5 py-2">
      <i class="bi bi-bag-check-fill me-2"></i>Place Order
    </button>
  </div>

</form>
    </div>
  </div>
</div>

<?php include_once("customerfooter.php"); ?>
