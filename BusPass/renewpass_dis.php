<?php
include("dbconnection.php");

$query = "SELECT * FROM s_passpurchase WHERE Id ";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database query failed.");
}

$pass_details = mysqli_fetch_assoc($result);

// Display current pass details
echo "<h2>Current Bus Pass Details</h2>";
echo "Pass ID: " . $pass_details['Id'] . "<br>";
echo "Validity: " . $pass_details['fromdate'] . "<br>";
echo "Expiry Date: " . $pass_details['todate'] . "<br>";
mysqli_close($conn);
?>

