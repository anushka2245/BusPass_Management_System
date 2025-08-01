<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pass</title>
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
        $query = "SELECT * FROM s_passpurchase ORDER  BY Id DESC LIMIT 1";
        $data = mysqli_query($conn,$query);
        $total = mysqli_num_rows($data);
        if($total!=0)
        { 
            while($result = mysqli_fetch_assoc($data))
            {
              ?>
                <div class="container">
                 <h3 style="text-align: center;font-size: large;">Gujrat State Road Transport Corporation</h3><hr>
                 <h4 style="text-align: center;font-size: large;">Student BusPass Identity Card</h4>
                 <h6>issue Pass Date: <?php echo $result['fromdate']?></h6>
                 <h6>Card No.: <?php echo $result['Id']?></6>
                 <h6 style="margin-left:26rem;">Expire Pass Date: <?php echo $result['todate']?></h6>
                 <h6 style="margin-left:26rem;">Bus Type: <?php echo $result['bustype']?></h6><hr>
                 <div class="image-container">
                    <p><img src="uploaded_img/<?php echo $result['passportphoto']?>" alt="image" width="250"/></p>
                 </div>
                    <div class="data-container">
                            
                    <p>Student Name: <?php echo $result['fname']?></p>                           
                    <p>Address: <?php echo $result['home_address']?></p>
                    <p>school Name: <?php echo $result['c_name']?></p>
                    <p>School Address: <?php echo $result['c_address']?></p>
                    <p>Place: <?php echo $result['place']?></p>
                    <p>Gender: <?php echo $result['gender']?></p>        
                    <p>Age: <?php echo $result['age']?></p>
                    <p>validity Months: <?php echo $result['validity']?></p>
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