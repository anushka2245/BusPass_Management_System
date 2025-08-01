<?php
    error_reporting(0);
    include("dbconnection.php");
    session_start();
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $email = $_POST['email'];
        $passw = $_POST['pass'];
        $query="SELECT * FROM registration_user WHERE email= '$email' and  passwrd='$passw'";  
        $result=mysqli_query($conn,$query);
      if($result && mysqli_num_rows($result)>0)
      {
        $data = mysqli_fetch_array($result);
        session_start();
        $_SESSION['userLoginId']=$_POST['email'];
        header('location:home.php');
        
      }
      else{
        echo '<script>
        alert("Invalid email and password!");
        window.location = "./login-page.html";
        </script>';
      }
    }
    mysqli_close($conn);
?>
