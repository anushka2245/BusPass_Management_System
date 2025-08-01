<?php
    include('dbconnection.php');

    if(isset($_GET['code'])){
        $code =  $_GET['code'];
        $verifyQuery = mysqli_query($conn,"SELECT * FROM registration_user WHERE code = '$code' and update_time >= NOW()- Interval 1 DAY");
        
        if(mysqli_num_rows($verifyQuery) == 0)
      {
        header('location: login-page.html');
        exit();
      }
      if(isset($_POST['changePasswordBtn']))
      {
        $email = $_POST['email'];
        $new_password = $_POST['newPassword'];

        $changeQuery = mysqli_query($conn,"UPDATE registration_user SET passwrd = '$new_password' WHERE email = '$email' and code = '$code' and update_time >= NOW()-INTERVAL 1 DAY ");
        if($changeQuery)
        {
            header("Location: success.html");
        }
      }
      mysqli_close($conn);
    }
    else{
        header("Location: login-page.html");
        exit();
      }

?>