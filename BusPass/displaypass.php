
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
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding-top:40px;
        }
        .container{
            padding: 10px; 
            margin-right:28rem;
            background-color:#e9ecef;
            width: 700px;
        }
        .image-container {
            margin-right: 20px;
        }
        h6{
            margin-right: 2rem; 
             text-align: right;
             margin-bottom: -2px;
        }
        #issudate{
            margin-left: 2rem; 
            text-align: left;

        }
        #card{
            margin-left: 2rem; 
            text-align: left;
        }
        .data-container{
            margin-top:-17rem;
            margin-left:18rem;
        }
        p{
            margin: 10px;
        }
        .payment{
            margin-left: auto; 
            margin-right: 6rem; 
            text-align: right;
        }
        a{
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border-radius: 5px;
            color: #ffffff;
            background-color: #3498db;
            border: 2px solid #3498db;
            transition: background-color 0.7s;
            font-family: sans-serif;
        }
        a:hover {
            background-color: #2980b9;
            text-decoration: none;
            color: #ffffff;
            font-size:23px;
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
                 <h3 style="text-align: center;">Gujrat State Road Transport Corporation</h3><hr>
                 <h4 style="text-align: center;">Student BusPass Identity Card</h4>
                 <h6 id="issudate">issue Pass Date: <?php echo $result['fromdate']?></h6>
                 <h6 id="card">Card No.: <?php echo $result['Id']?></6>
                 <h6>Expire Pass Date: <?php echo $result['todate']?></h6>
                 <h6>Bus Type: <?php echo $result['bustype']?></h6><hr>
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
                    <div class="payment">
                     <a target="_blank" href = "generate_stud_pass.php?id=<?= $result['Id']?>">Download Now</a>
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