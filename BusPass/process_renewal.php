<?php
include("dbconnection.php");

// Check if the form is submitted
if($_GET['btnnew'])
{
    $passNumber = $_GET["pass_number"];
    $name = $_GET["name"];
    $email = $_GET["email"];
    $passvalid = $_GET["busType"];
    $cont = $_GET["cont"];
    $fdate = $_GET["fromDate"];
    $expiryDate = $_GET["toDate"];
    $sql = "UPDATE s_passpurchase SET fname = '$name', email = '$email',contact = '$cont',validity = ' $passvalid', fromdate = '$fdate', todate = ' $expiryDate' WHERE Id = '$passNumber' ";
    $data = mysqli_query($conn,$sql);
    if($data){
        echo "<script>
        alert('Renew Data Successfully');
        window.location='insert_amount.php';
        </script>";
    }
    else
    {
        echo "<script>alert('record not updated')</script>";
    }
}
$passnumber = $_GET['pass_number'];
$query = "SELECT * FROM  s_passpurchase WHERE Id = $passnumber";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database query failed.");
}

$pass_details = mysqli_fetch_assoc($result);

// Check if pass details exist for the user
if ($pass_details) 
{
    // Display pass details
    echo "<h2>Pass Details</h2>";
    echo "Pass ID: " . $pass_details['Id'] . "<br>";
    echo "Validity: " . $pass_details['fromdate'] . "<br>";
    echo "Expiration Date: " . $pass_details['todate'] . "<br>";
    // Add more pass details as needed
} else 
{
     // No pass details found for the user
    echo "<h2>No pass details found for the user.</h2>";
}
?>

