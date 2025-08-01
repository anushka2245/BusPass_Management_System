<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payment Reciept</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        .container{
            width: 50% !important;
        }
    </style>
</head>
<body>
    <?php
        include("dbconnection.php");
        $query = "SELECT Id,fname,todate,travel,buspass,bustype,amount,cardhold_name FROM s_passpurchase INNER JOIN payment INNER JOIN m_payment where ID";
        $data = mysqli_query($conn,$query);
        $total = mysqli_num_rows($data);
        if($total!=0){
            while($result = mysqli_fetch_assoc($data)){
            ?>
             <div class="container mt-2"> 
                <h3 class="text-center text-success"><?php echo 'Receipt No:'.$result['Id']; ?></h3><hr/>
                   <table class="table table-bordered">
                       <tr>
                           <th colspan="2">Personal Details : </th>
                       </tr>
                       <tr>
                           <td>First Name :</td>
                           <td><?php echo $result["fname"];?></td>
                       </tr>
                       <tr>
                           <th colspan="2">Payment Details :</th>
                       </tr>
                       <tr>
                           <td>traval:</td>
                           <td><?php echo number_format($result["travel"]).'km'; ?></td>
                       </tr>
                       <tr>
                           <td>BusPass type:</td>
                           <td><?php echo $result["bustype"];?></td>
                       </tr>
                       <tr>
                           <td>BusPass Validity:</td>
                           <td><?php echo number_format($result["buspass"]).'Months';?></td>
                       </tr>
                       <tr>
                           <td>CardHolderName: </td>
                           <td><?php echo ($result["cardhold_name"]); ?></td>
                       </tr>
                       <tr>
                           <td>Amount Paid :</td> 
                           <td>Rs.<?php echo number_format($result["amount"]).'/-'; ?></td>
                       </tr>
                       <tr>
                           <td>Date of Payment :</td>
                           <td><?php echo date('d-m-Y',strtotime($result["todate"])); ?></td>
                       </tr>    
                   </table> 
                   <a href="dashbord.php" class="btn btn-primary float-right">Back to Dashbord</a>
             </div>
             <br/><br/>
            <?php
            }
        }
    
    ?>
</body>
</html>