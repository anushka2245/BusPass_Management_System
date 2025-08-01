<?php
error_reporting(0);
include("dbconnection.php");
    $id=$_GET['id'];
    $query = "DELETE FROM `s_passpurchase` WHERE Id = '$id'";
     $data = mysqli_query($conn,$query);
     if($data)
     {
        echo '<script>
      alert("Deleted data from Database!");
      window.location = "./stud_passdata.php";
      </script>';

     }else{
        echo "alert('data not Deleted from Database!')";
     }
?>