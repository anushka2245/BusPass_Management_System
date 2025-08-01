
<?php
    
    include("dbconnection.php");
    
    if (isset($_POST["submit"])) 
  {
    $randomNumber = rand(100000, 999999);
    $fname = $_POST['fullName'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $number = $_POST['con_number'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $card = $_POST['card'];
    $category = $_POST['category'];
    $occup = $_POST['occupation'];
    $edu = $_POST['education'];
    $org = $_POST['org_name'];
    $org_add = $_POST['orgAddress'];
    $fdate= $_POST['fromDate'];
    $tdate= $_POST['toDate'];
    $travel= $_POST['travelPlace'];
    $c_service= $_POST['classOfService'];
    
    //photoupload
    $photo = $_FILES['photo_up']['name'];
    $tmpname = $_FILES['photo_up']['tmp_name'];
    $uploads_dir = 'uploaded_img/'.$photo;
    move_uploaded_file($tmpname, $uploads_dir); 

    $sql = "INSERT INTO commuter_pass(id,fname, email, c_address, con_number, dob, age, gender, adharcard, category, occupation, education, org_name, org_address, from_date, to_date, travel_place, class_service, p_upload) VALUES ('$randomNumber','$fname','$email','$address','$number','$dob','$age','$gender','$card','$category','$occup','$edu','$org','$org_add','$fdate','$tdate','$travel','$c_service','$photo')";
    
    if (mysqli_query($conn,$sql)) 
    {
      echo '<script>
      alert("Form Submit Successfully");
      window.location = "./srv_payment.php";
      </script>';
    }
    else{
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
  } 
  mysqli_close($conn);
?>