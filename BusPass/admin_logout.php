<?php
    include("dbconnection.php");
    if(isset($_POST['logout']))
    {
        session_destroy();
        header("location: admin_login.php");    
    }
  ?>