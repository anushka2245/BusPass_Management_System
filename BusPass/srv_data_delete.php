<?php
include("dbconnection.php");
    $id=$_GET['id'];
    $query = "DELETE FROM commuter_pass WHERE id = '$id'";
     $data = mysqli_query($conn,$query);
     if($data)
     {
        echo '<script>
      alert("Deleted data from Database!");
      window.location = "service_pass_data.php";
      </script>';

     }else{
        echo "alert(' data Not deleted from Database!')";
     }
?>