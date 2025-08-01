
<?php
    
    include("dbconnection.php");
    if (isset($_POST["submit"])) 
  {
    $randomNumber = rand(10000, 99999);
    $fname = $_POST['fullName'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $cname = $_POST['collegeName'];
    $caddress = $_POST['collegeAddress'];
    $fdate = $_POST['fromDate'];
    $tdate = $_POST['toDate'];
    $t_place = $_POST['travelPlace'];
    $p_type = $_POST['pass_valid'];
    $b_type = $_POST['busType'];
    $indetity= $_POST["identity"];
    //bonafideupload
    $dfile = $_FILES['documentFile']['name'];
    $tmpname = $_FILES['documentFile']['tmp_name'];
    $uploads_dir = 'uploaded_img/'.$dfile;
    

    //photoupload
    $file = $_FILES['photoUpload']['name'];
    $tempname = $_FILES['photoUpload']['tmp_name'];
    $folder = 'uploaded_img/'.$file;
    
    
    $sql = "INSERT INTO s_passpurchase(Id,fname,email,contact,gender, DOB, age, home_address, c_name, c_address, fromdate, todate, place, validity, bustype, bonafide, indentity, passportphoto) VALUES ('$randomNumber','$fname','$email','$contact','$gender','$dob','$age','$address','$cname','$caddress','$fdate','$tdate','$t_place','$p_type','$b_type','$dfile','$indetity','$file')";
    move_uploaded_file($tmpname,$uploads_dir);
    move_uploaded_file($tempname,$folder); 

    if (mysqli_query($conn,$sql)) {
      echo '<script>
        alert("Form Submit Successfully");
        window.location = "./payment.html";
      </script>';
    }
    else{
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
  } 
  mysqli_close($conn);
?>