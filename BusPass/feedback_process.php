<?php
  include("dbconnection.php");
  if ($_SERVER["REQUEST_METHOD"] == "POST") 
  {
    $name = $_POST["uname"];
    $email = $_POST["email"];
    $satisfy = $_POST["satisfy"];
    $msg = $_POST["msg"];

    $sql = "INSERT INTO user_feedback(feed_sender_name,email,satisfy,suggestion) VALUES ('$name','$email','$satisfy ','$msg')";
    
    if (mysqli_query($conn,$sql)) {
        echo '<script>
        alert("Successfully");
        </script>';
      }
      else{
        echo "not  inserted";
      }
  }
?>