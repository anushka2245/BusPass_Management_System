<?php
    include("dbconnection.php");

    if(isset($_POST['logout']))
    {
        session_destroy();
        header("location:login-page.html");    
    }else{
        echo "not logout"; 
    }
?>