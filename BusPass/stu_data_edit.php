<?php
    include("dbconnection.php");
    error_reporting(0);
    $id=$_GET['id'];
    $fname=$_GET['fname'];
    $email= $_GET['email'];
    $cont= $_GET['cont'];
    $dob= $_GET['dob'];
    $age= $_GET['age'];
    $fdate= $_GET['fdate'];
    $tdate= $_GET['tdate'];
    $place= $_GET['place'];
    $passvalid = $_GET['passvalid'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Bus Pass Purchase Form</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body{
            background: linear-gradient(135deg, #71b7e6,#0039a6);
        }
        .main{
            margin-top: 50px;
          margin-left: 200px;
          margin-right: 200px;
          margin-bottom: 30px;
          
        }
        form{
            margin: 16px;
            padding:12px;
            border: 1px solid lightgrey;
            box-shadow: 0px 4px 10px 1px rgba(0,0,0,0.1);
        }
        input[type='text'],input[type='number'],input[type='date'],input[type='email']{
            border-radius: 30px;
        }
       label{
        font-size: 18px;
       }
    </style>
</head>
<body>       
    <div class=" main row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4> Student Details</h4>
                </div>
                <div class="card-boby">
                    <form action="" method="GET">
                        <div class="row">
                        <div class="col-md-6 mb-3">
                                <label for="id">ID</label>
                                <input type="number" class="form-control" name="id" id="id" value="<?php echo $id?>" required readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fullName">Student Full Name</label>
                                <input type="text" class="form-control" name="fname" id="fname" placeholder="Enter your full name" value="<?php echo $fname?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" value="<?php echo $email?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="conatct">contact Number</label>
                                <input type="number" class="form-control" name="cont" id="cont" placeholder="Enter your Contact Number" value="<?php echo $cont?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dob">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" id="dob" placeholder="Enter your Date of Birth" value="<?php echo $dob?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="age">Age</label>
                                <input type="number" class="form-control" name="age" id="age" placeholder="Enter your age" value="<?php echo $age?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fdate">From Date</label>
                                <input type="date" class="form-control" name="fdate" id="fdate" placeholder="Enter your from date" value="<?php echo $fdate?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tdate">To Date</label>
                                <input type="date" class="form-control" name="tdate" id="tdate" placeholder="Enter your to date" value="<?php echo $tdate?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tplace">Travel place</label>
                                <input type="text" class="form-control" name="place" id="place" placeholder="Enter your travel place" value="<?php echo $place?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="validity">Pass validity</label>
                                <select class="form-control" name="pass_valid" value="<?php echo $passvalid?>" required>
                                    <option value="" disabled selected>Select Bus Pass validity Months</option>
                                    <option value="3 Months">3 Months</option>
                                    <option value="6 Months">6 Months</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="submit" name="submit" class="btn btn-primary" value="update User">
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
    if($_GET['submit'])
    {
        $id =  $_GET['id'];
        $fname = $_GET['fname'];
        $email = $_GET['email'];
        $cont = $_GET['cont'];
        $dob = $_GET['dob'];
        $age = $_GET['age'];
        $fromdate = $_GET['fdate'];
        $todate =  $_GET['tdate'];
        $travel_p = $_GET['place'];
        $passvalid = $_GET['pass_valid'];

        $query = "UPDATE s_passpurchase SET fname='$fname',email='$email',contact='$cont',DOB='$dob',age='$age',fromdate='$fromdate',todate='$todate',place='$travel_p',validity='$passvalid' WHERE Id = '$id'";
        $data = mysqli_query($conn,$query);
        if($data){
            echo "<script>
            alert('record updated');
            window.location = 'stud_passdata.php';
            </script>";
        }
        else{
            echo "<script>alert('record not updated')</script>";
        }
    }

    
?>
