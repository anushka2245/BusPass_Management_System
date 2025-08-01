<?php
	include("dbconnection.php");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>payment</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 <link rel="stylesheet"  href="css/pay_style.css"/>
 <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
 
</head>
<body>
<div class="blur"></div>
<div class="formContent blur"> <img src="images/income.png" class="avatarImg">
		<h2>Secure Payment</h2>
		<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
			<div class="form-group">
				<label for="cardNumber">Card Number</label>
				<input type="number" class="form-control" id="cardNumber" name="cardnumber" placeholder="Enter card number" required>
				<div id="cardNumberError" class="errorMsg" style="color: red;"></div><br>
			</div>

			<div class="form-row">
				<div class="col-md-6 form-group">
					<label for="expiryDate">Expiry Date</label>
					<input type="text" class="form-control" id="expiryDate" name="expiryDate"placeholder="mm/yy" required>
				</div>
				<div class="col-md-6 form-group">
					<label for="cvv">CVV</label>
					<input type="number" class="form-control" id="cvv" name="cvv" placeholder="CVV" required>
					<div id="cvvError" class="errorMsg" style="color: red;"></div>
				</div>
			</div>

			<div class="form-group">
				<label for="cardHolder">Cardholder Name</label>
				<input type="text" class="form-control" id="cardHolder" name="cardname" placeholder="Enter cardholder name" required>
			</div>

			<input type="submit" name="submit" class="btn btn-primary btn-block" value="Make Payment" value="Pay">
		</form>		
</div>
<script src="payment_script.js"></script>
</body>
</html>
<?php
    include("dbconnection.php");

    if (isset($_POST["submit"])) 
    {
        $cardnum = $_POST['cardnumber'];
        $expiry = $_POST['expiryDate'];
        $cvv = $_POST['cvv'];
        $cardname= $_POST['cardname'];

       $sql = "INSERT INTO m_payment(card_num, ex_date, cvv, cardhold_name) VALUES ('$cardnum','$expiry','$cvv','$cardname')";
       if(mysqli_query($conn,$sql)) {
        header('location:renewpass_dis.php');
      }
      else{
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
    }
?>