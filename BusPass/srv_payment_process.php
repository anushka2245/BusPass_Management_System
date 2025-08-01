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
        header('location:servicepassdis.php?Successfully added the payment details!');
       } else{
         echo "Error: " . $sql . "<br>" . mysqli_error($conn);
       }
      }
      
    
?>