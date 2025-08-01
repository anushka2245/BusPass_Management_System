<?php
  include("header.html");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>service Bus Pass Application</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        *{
            padding: 0;
            margin: 0;
        }
        body{
            padding-top: 50px;
            padding-bottom: 50px;
            background-image: url("images/localbus.jpg");
            background-repeat: no-repeat;
            background-size: cover;

        }
        .container{
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 10px 10px 10px 10px rgba(0, 0, 0, 8);
        }
        h2{
            background: linear-gradient(135deg,#0039a6,#71b7e6);
            text-align: center;
            font-size: 2em;
            color: #fff;
            padding-bottom:12px;
            font-family: sans-serif;
            border-radius: 12px;
        }
        input[type="file"]
        {
            border: 1px solid rgb(155, 153, 153);
            padding: 9px;
            border-radius: 8px;
        }        
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Service Bus Pass</h2>
    <form action="service_pass.php" method="post" id="busPassForm" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="fullName">Passeger Full Name:</label>
                <input type="text" class="form-control" name="fullName" id="fname" placeholder="Enter your full name" required>
            </div>
            <div class="form-group col-md-6">
                <label for="email">Email Address:</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email address" required>
                <small id="emailvalid"
                class="form-text text-muted invalid-feedback" style="color: red;">
                Your email must be a valid email
                </small>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="address"> Passenger Address:</label>
                <input type="text" class="form-control" name="address" id="address" placeholder="Enter your Address" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contact">Contact Number:</label>
                <input type="number" class="form-control" name="con_number" id="number" placeholder="Enter your Contact Number" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="dob">Date of Birth:</label>
                <input type="date" class="form-control" id="dob" name="dob" required>
            </div>
            <div class="form-group col-md-6">
                <label for="age">Age:</label>
                <input type="number" class="form-control" id="age" name="age" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="gender">Gender:</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="dob">Adhaar Card Number:</label>
                <input type="number" class="form-control" id="card" name="card" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
               <label for="category">Category:</label>
               <select class="form-control" id="category" name="category" required>
                   <option value="" disabled selected>Select Category</option>
                   <option value="general">General</option>
                   <option value="sc">SC</option>
                   <option value="st">ST</option>
                   <option value="obc">OBC</option>
               </select>
            </div>
            <div class="form-group col-md-6">
                <label for="occupation">Occupation:</label>
                <select class="form-control" id="occupation" name="occupation" required>
                    <option value="" disabled selected>Select Occupation</option>
                    <option value="salaried">Salaried</option>
                    <option value="sc">Business</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="education">Education:</label>
            <select class="form-control" id="education" name="education" required>
                <option value="" disabled selected>Select Education</option>
                <option value="SSLC">SSLC</option>
                <option value="Inter">Inter</option>
                <option value="Degree">Degree</option>
                <option value="PostGrad">PostGrad</option>
                <option value="PHD">PHD</option>    
            </select>
        </div>
        <div class="form-group">
            <label for="organization">Organization Name:</label>
            <input type="text" class="form-control" id="organization" name="org_name" required>
        </div>
        <div class="form-group">
            <label for="organizationAddress">Organization Address:</label>
            <textarea class="form-control" id="organizationAddress" name="orgAddress" rows="3" required></textarea>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="fromDate">From Date:</label>
                <input type="date" class="form-control" id="fromDate" name="fromDate" required>
            </div>
            <div class="form-group col-md-6">
                <label for="toDate">To Date:</label>
                <input type="date" class="form-control" id="toDate" name="toDate" required>
            </div>
        </div>
        <div class="form-group">
            <label for="travelDetails">Travel Place (From - To)</label>
            <input type="text" class="form-control" name="travelPlace" id="travelPlace" placeholder="E.g., Home - College" required>
        </div>
        <div class="form-group">
            <label for="classOfService">Class of Service:</label>
            <select class="form-control" id="classOfService" name="classOfService" required>
                <option value="" disabled selected>Select classOfService</option>
                <option value="economy">Local</option>
                <option value="business">Express</option>
                <option value="firstClass">gujaratnagari</option>
            </select>
        </div>
        <div class="form-group">
            <label for="photoUpload">Photo Upload:</label>
            <input type="file" class="form-control-file" id="photoUpload" name="photo_up"  required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Submit Application</button>
    </form>
</div>

<!-- Bootstrap JS and jQuery -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>

