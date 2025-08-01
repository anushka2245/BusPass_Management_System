<?php
  include("dbconnection.php");
  include("header.html");
  

// Function to get pass details from the database
function getPassDetails($passNumber, $conn) {
    $passDetails = array();
    
    $sql = "SELECT * FROM s_passpurchase WHERE Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $passNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $passDetails = $result->fetch_assoc();
    }
    
    $stmt->close();
    
    return $passDetails;
}

// Check if the pass number is provided
if (isset($_GET["pass_number"])) {
    $passNumber = $_GET["pass_number"];
    
    // Retrieve pass details
    $passDetails = getPassDetails($passNumber, $conn);
    
    if (!empty($passDetails)) {
        // Pass details found, display the renew form with pre-filled values
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <link rel="stylesheet" href="css/renewpass_style.css">
          <title>Renew Bus Pass</title>
        <script>
        $(document).ready(function(){
            $("#busType").change(function(){
                var busType = $(this).val();
                var fromDate = $("#fromDate");
                var toDate = $("#toDate");

                // Reset validation messages
                fromDate.next(".error-message").remove();
                toDate.next(".error-message").remove();

                if (busType === "3months") {
                    fromDate.val(getStartDate(0));
                    toDate.val(getEndDate(3));
                } else if (busType === "6months") {
                    fromDate.val(getStartDate(0));
                    toDate.val(getEndDate(6));
                }
            });

            // Function to generate start date based on duration
            function getStartDate(months) {
                var currentDate = new Date();
                var startDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), currentDate.getDate());
                startDate.setMonth(startDate.getMonth() + months);
                return startDate.toISOString().split('T')[0];
            }

            // Function to generate end date based on duration
            function getEndDate(months) {
                var currentDate = new Date();
                var endDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), currentDate.getDate());
                endDate.setMonth(endDate.getMonth() + months);
                endDate.setDate(endDate.getDate() - 1); // Set to last day of the previous month
                return endDate.toISOString().split('T')[0];
            }
        });
    </script>
        </head>
        <body>
        <form action="process_renewal.php" method="GET">
        <h1>Bus Pass Renewal Form</h1>
        <div class="form-row">
            <div class="col-md-6 mt-5">
                <label for="old_pass_no">Old Pass Number:</label>
                <input type="text" name="pass_number" value="<?php echo $passDetails['Id']; ?>" readOnly>
            </div>
        </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Student name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Name" value="<?php echo $passDetails['fname']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $passDetails['email']; ?>">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="cont">contact Number</label>
                    <input type="number" class="form-control" id="cont" name="cont" placeholder="ContactNumber" value="<?php echo $passDetails['contact']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="validity">Pass Validity</label>
                    <select id="busType" class="form-control"   name="busType">
                        <option value="3months">3 Months</option>
                        <option value="6months">6 Months</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="fromDate">From Date:</label><br>
                    <input type="date" class="form-control"  id="fromDate" name="fromDate" value="<?php echo $passDetails['fromdate']; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="toDate">To Date:</label><br>
                    <input type="date" class="form-control" id="toDate" name="toDate" value="<?php echo $passDetails['todate']; ?>">
                </div>
            </div>
            <input type="submit" name="btnnew" value="submit">
        </form>
        </body>
        </html>
        <?php
    } else {
        // Pass details not found
        echo "Pass number not found!";
    }
} else {
    // Pass number not provided, display form to enter pass number
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Renew Pass</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="css\renew_style.css">
    </head>
    <body>
        <div class="background">
            <div class="image"> 
            <img src="images/localbus.jpg" alt="Background Image" class="background-image">
        </div>
        <h4>Renew Bus Pass</h4>
        <div class="content">
            <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="pass_number">Pass Number:</label>
                <input type="text" id="pass_number" name="pass_number" placeholder="Enter Your Pass Number" required>
                <input type="submit" value="Search" class="btn">
            </form>
        </div>
    </body>
    </html>
    <?php
}

// Close connection
$conn->close();
?>
