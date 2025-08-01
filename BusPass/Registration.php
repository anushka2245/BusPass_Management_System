<?php
    
    

    include("dbconnection.php");

    if ($_SERVER["REQUEST_METHOD"]=="POST") 
    {
      $fname = $_POST['fname'];
      $uname = $_POST['usrname'];
      $email = $_POST['email'];
      $p_number = $_POST['p_number'];
      $passwrd = $_POST['pwd'];
     

      $sql = "INSERT INTO registration_user(fname, username,email,p_number, passwrd) VALUES ('$fname','$uname','$email','$p_number','$passwrd')";     
      
      if (mysqli_query($conn,$sql)) {
        echo '<script>
        alert("Registration successfull!");
        window.location = "./login-page.html";
        </script>';
      }
      else{
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
    }
    
    mysqli_close($conn);
?>