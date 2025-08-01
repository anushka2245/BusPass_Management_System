
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pass display</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <style>
        .container{
            width: 100%;
            background-color:#e9ecef;
            border: solid #c6b7a9;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
            padding: 12px;
        }  
        h6{
            font-size: medium;
            font-family: sans-serif; 
            margin: 0;
            padding:0px;
        }
        .data-container{
            padding: 20px;
            font-size: medium;
            margin-top:-18rem;
            margin-left:20rem;
            font-family: sans-serif;
        } 
    </style> 
</head>
<body>
    <?php
        include("dbconnection.php");
        $query = "SELECT * FROM commuter_pass ORDER  BY id DESC LIMIT 1";
        $data = mysqli_query($conn,$query);
        $total = mysqli_num_rows($data);
        if($total!=0)
        { 
            while($result = mysqli_fetch_assoc($data))
            {
              ?>
                <div class="container">
                 <h3 style="text-align: center; font-size: large;">Gujrat State Road Transport Corporation</h3><hr>
                 <h4 style="text-align: center; font-size: large;">Service BussPass Identity Card</h4>
                 <h6 id="issudate">issue Pass Date: <?php echo $result['from_date']?></h6>
                 <h6 id="card">Card No.: <?php echo $result['id']?></6>
                 <h6 style="margin-left:26rem;">Expire Pass Date: <?php echo $result['to_date']?></h6>
                 <h6 style="margin-left:26rem;">Bus Type: <?php echo $result['class_service']?></h6><hr>
                 <div class="image-container">
                    <p><img src="uploaded_img/<?php echo $result['p_upload']?>" alt="image" width="200"/></p>
                 </div>
                    <div class="data-container">
                            
                    <p>Name: <?php echo     $result['fname']?></p>                           
                    <p>Address: <?php echo $result['c_address']?></p>
                    <p>organization Name: <?php echo $result['org_name']?></p>
                    <p>organization Address: <?php echo $result['org_address']?></p>
                    <p>TravelPlace: <?php echo $result['travel_place']?></p>
                    <p>Gender: <?php echo $result['gender']?></p>        
                    <p>Age: <?php echo $result['age']?></p>
                 </div>
                </div>
                <?php
            }
        }else{
            echo "no records found";
        } 
        
    ?>
   
</body>
</html>