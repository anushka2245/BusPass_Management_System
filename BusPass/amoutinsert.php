<?php
    include("dbconnection.php");

    if (isset($_POST["submit"])) 
    {
        $tarvel = $_POST['travel_distance'];
        $buspass = $_POST['bus_pass'];
        $amount = $_POST['amount'];

       $sql = "INSERT INTO payment(travel, buspass,amount) VALUES ('$tarvel','$buspass','$amount')";

       if(mysqli_query($conn,$sql)) {
        header('location:payment_page.php');
      }
      else{
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
    }
?>