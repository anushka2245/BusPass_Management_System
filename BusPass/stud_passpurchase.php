<?php
  include("header.html");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Bus Pass Purchase Form</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <style>
    *{
        padding:0;
        margin:0;
    }
    body{
        background-image: url("images/localbus.jpg");
        background-repeat: no-repeat;
        background-size: cover;
    }
    .container{
       padding-top: 80px;
       padding-bottom: 20px;
        
    }
    .card{
        border-radius:30px;
        box-shadow: 8px 9px 9px 9px rgba(0, 0, 0, 8);
    }
    form{
        padding: 26px;
        padding-top: 1em;
        border-radius:30px;
        
    }
     .form-control-file {
      font-size: 16px;
      color: #333;
      padding: 10px;
      cursor: pointer;
      border: 1px solid #ccc;
      border-radius: 10px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .card-header{
        background: linear-gradient(135deg,#0039a6,#71b7e6);
    }
    h4{
        text-align: center;
        font-family: sans-serif;
    }
    label{
        font-size:1em;
    }
    input[type="text"],input[type="number"],input[type="tel"],input[type="email"],
    textarea{
        border-radius:12px;
        padding:10px;
        cursor: pointer;
    }
    input[type="date"]
    {
        padding: 7px;
        border-radius: 10px;
        width: 100%;
    }
    select{
        border-radius:12px;
        padding:10px;
        cursor: pointer;

    }
    small{
        color:red;
    }
    .btn{
        background: linear-gradient(135deg, #71b7e6,#0039a6);
        color: white;
        font-size: 1.5em;   
        width: 80%;
        margin: auto;
        border-radius:40px;
    }
    .btn:hover{
        background-color: #0e5ced;
    }
   </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header  text-white">
                    <h4 class="mb-2">Student Bus Pass</h4>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="stud_pass_purchase.php" method="post">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fullName">Student Full Name</label>
                                <input type="text" class="form-control" name="fullName" id="fname" placeholder="Enter your full name" required>
                                <div id="nameError" class="errorMsg" style="color:red;"></div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email Address</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email address" required>
                                <small id="emailvalid" style="color: red;">Your Email Must be a Valid Email</small>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="contact">Contact Number</label>
                                <input type="tel" class="form-control" name="contact" id="contact" placeholder="Enter your contact number" required>
                                <small id="contactcheck" style="color: red;"> Your Must be a Valid Contact Number</small>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="gender">Gender</label>
                                <select class="form-control" name="gender" id="gender" required>
                                    <option value="" disabled selected>Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="dob">Date of Birth</label>
                                <input type="date" class="form-control"name="dob" id="dob" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="age">Age</label>
                                <input type="number" class="form-control" name="age" id="age" placeholder="Enter your age" required>
                            </div>
                        </div>
                        <div class="form-group">
                          <label for="address">Address</label>
                          <input type="text" class="form-control" name="address" id="address" placeholder="Enter your Address" required>
                        </div>
                        <div class="form-group">
                            <label for="collegeName">College Name</label>
                            <input type="text" class="form-control" name="collegeName" id="collegeName" placeholder="Enter your college name" required>
                        </div>
                        <div class="form-group">
                            <label for="collegeAddress">College Address</label>
                            <textarea class="form-control" name="collegeAddress" id="collegeAddress" rows="2" placeholder="Enter your college address" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="validity">Pass Validity</label>
                                <select id="busType" class="form-control"   name="busType">
                                    <option value="3months">3 Months</option>
                                    <option value="6months">6 Months</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="passType">Bus Type</label>
                                <select class="form-control" name="busType"  required>
                                    <option value="" disabled selected>Select Bus Bus Type</option>
                                    <option value="Local">Local</option>
                                    <option value="Express">Express</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fromDate">From Date:</label><br>
                                <input type="date" class="form-control"  id="fromDate" name="fromDate">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="toDate">To Date:</label><br>
                                <input type="date" class="form-control" id="toDate" name="toDate">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="travelDetails">Travel Place (From - To)</label>
                            <input type="text" class="form-control" name="travelPlace" id="travelPlace" placeholder="E.g., Home - College" required>
                        </div>
                        <div class="form-group">
                            <label for="document">Adhar Card</label>
                            <input type="number" class="form-control-file" id="i_number"name="identity" placeholder="Enter the Aadhar Card Number"  required>
                            <small id="aadhracheck">Invalid Aadhar Card Number</small>
                        </div>
                        <div class="form-group">
                          <label for="documentFile">College Bonafide Upload</label>
                          <input type="file" class="form-control-file" id="d_File" name="documentFile" accept=".pdf,.jpg,.jpeg" required>
                        </div>
                        <div class="form-group">
                            <label for="photoUpload">Photo Upload</label>
                            <input type="file" class="form-control-file" id="imageInput" name="photoUpload" accept=".pdf,.jpg,.jpeg" required>
                        </div>
                        <button type="submit" name="submit" class="btn  btn-block">Purchase</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="pp_script.js"></script>

</body>
</html>
