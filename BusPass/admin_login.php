<?php include("dbconnection.php");  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
    <link rel="stylesheet" href="css/login_style.css">
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body>
    <div class="wrapper">
        <div class="logo">
            <img src="https://t4.ftcdn.net/jpg/02/27/45/09/360_F_227450952_KQCMShHPOPebUXklULsKsROk5AvN6H1H.jpg" alt="">
        </div>
        <div class="text-center mt-7 name">
            ADMIN PANEL
        </div>
        <form class="p-3 mt-3"  action="" method="post">
            <div class="form-field d-flex align-items-center">
                <span class="far fa-user"></span>
                <input type="text" name="AdminName" id="adminName" placeholder="Admin Name">
            </div>
            <div class="form-field d-flex align-items-center">
                <span class="fas fa-key"></span>
                <input type="password" name="password" id="pwd" placeholder="Password">
            </div>
            <button type="submit" name="signin" class="btn mt-3">Login</button>
        </form>
    </div>

    <?php
    
        if(isset($_POST['signin'])) {
            $query = "SELECT * FROM `admin_login` WHERE admin_name='$_POST[AdminName]' AND admin_password = '$_POST[password]'";
           $result = mysqli_query($conn,$query);
           if(mysqli_num_rows($result) > 0){
              session_start();
              $_SESSION['adminLoginId'] = $_POST['AdminName'];
               header("Location: dashbord.php");
           }else{
             echo "<script>alert('Invalid AdminName or password')</script>";
           }
       }
    ?>
</body>
</html>