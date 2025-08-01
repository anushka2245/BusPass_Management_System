<?php
 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "buspass";

 $conn = mysqli_connect($servername, $username, $password, $dbname);  // Create connection

 if (!$conn)		// Check connection
 {
 die("Connection failed: " . mysqli_connect_error());
 }
?>