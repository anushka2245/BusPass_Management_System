<html>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>student pass data</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
    />
<head>
<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins&display=swap");
      body { 
    font-family: Arial, sans-serif;     
    margin: 0;    
    padding: 0; 
    background-color: #f4f4f4; 
    } 
 
h1 {     
    text-align: center;     
    background-color:#C0C0C0; 
    color: black;     
    padding: 10px;
    width: auto;
}  
.table {   
    width: 100%;   
    border-collapse:collapse; 
    padding-top: 30em;
}
.table thead {
  background: #C0C0C0;
  color: #fff;
}
.table thead tr th {
  font-size: 1.2rem;
  text-align: center;
  padding: 0.8rem;
  letter-spacing: 0.1rem;
  vertical-align: top;
  border: 1px solid #aab7b8;
  background-color:rgb(96,96,96);
  color: white;
  font-weight: 600;
  font-family: sans-serif;
}
 
.table tbody tr td {
  font-size: 1rem;
  letter-spacing: 0.1rem;
  font-weight: normal;
  text-align: center;
  border: 1px solid #aab7b8;
  padding: 0.8rem;
}
.table tr:nth-child(even) {
  background: #ccc;
  transition: all 0.8s ease-in;
  cursor: pointer;
} 
.table tr:hover td {
  background: #839192;
  color: #000;
  transition: all 0.3s ease-in;
  cursor: pointer;
}
.table a {
  display: inline-block;
  border: none;
  margin: 0 auto;
  padding: 0.4rem;
  border-radius: 6px;
  outline: none;
  cursor: pointer;
}
.a_trash {
  background: #e74c3c;
  color: #fff;
  text-align: center;
}
.a_edit {
  color: #fff;
  background: #1e8449;
}
@media (max-width: 768px) {
  .table thead {
    display: none;
  }
  .table tr,
  .table td {
    display: block;
    width: 100%;
  }
  .tbl tr {
    margin-bottom: 1rem;
  }
  .table tbody tr td {
    text-align: right;
    position: relative;
    transition: all 0.2s ease-in;
  }
  .table td::before {
    content: attr(data-label);
    position: absolute;
    left: 0;
    width: 50%;
    padding-left: 1.2rem;
    text-align: left;
  }
  .table tbody tr td:hover {
    background: #ccc;
    color: #000;
  }
  
}
</style>
</head>
<body>

<h1>Student BusPass Purchase Information</h1> 
<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="dashbord.php">Dashbord/StudentPass</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </nav>    
<table id="records" class="table table-bordered table-striped" width="100%"> 
        <thead> 
            <tr>
                <th >Id</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Age</th>
                <th>Address</th>
                <th>College Name</th>
                <th>College Address</th>
                <th>Fromdate</th>
                <th>Todate</th>
                <th>Place</th>
                <th>Pass validity</th>
                <th>bus Type</th>
                <th>Identity(eg.AdhaarCard Number)</th>
                <th>College Bonafide</th>
                <th>Images</th>
                <th colspan="2">Action</th>
            </tr>
        </thead> 
        <tbody>
        <?php
            
            include("dbconnection.php");
       
            $query = "SELECT * FROM s_passpurchase";
            $data = mysqli_query($conn,$query);
            $total = mysqli_num_rows($data);
            if($total!=0)
            { 
                while($result = mysqli_fetch_assoc($data))
                {
                  ?>
                    <tr> 
                        <td><?php echo $result['Id']?></td>         
                        <td><?php echo $result['fname']?></td>       
                        <td><?php echo $result['email'] ?></td>         
                        <td><?php echo $result['contact']?></td>           
                        <td><?php echo $result['gender']?></td>        
                        <td><?php echo $result['DOB']?></td>
                        <td><?php echo $result['age']?></td>
                        <td><?php echo $result['home_address']?></td>
                        <td><?php echo $result['c_name']?></td>
                        <td><?php echo $result['c_address']?></td>
                        <td><?php echo $result['fromdate']?></td>
                        <td><?php echo $result['todate']?></td>
                        <td><?php echo $result['place']?></td>
                        <td><?php echo $result['validity']?></td>
                        <td><?php echo $result['bustype']?></td>
                        <td><?php echo $result['indentity']?></td>
                        <td><img src="uploaded_img/<?php echo $result['bonafide']?>" alt="image" width="50"/></td>
                        <td><img src="uploaded_img/<?php echo $result['passportphoto']?>" alt="image" width="50"/></td>
                        <td><a class="a_edit" href ="stu_data_edit.php?id=<?= $result['Id'];?>&fname=<?= $result['fname'];?>&email=<?= $result['email'];?>&cont=<?= $result['contact'];?>&dob=<?= $result['DOB'];?>&age=<?= $result['age'];?>&fdate=<?=$result['fromdate'];?>&tdate=<?= $result['todate'];?>&place=<?= $result['place'];?>&passvalid=<?= $result['validity'];?>"><i class="fa fa-pencil"></i></a></td>
                        <td><a class="a_trash" href = "stu_data_delete.php?id=<?= $result['Id'];?>"><i class="fa fa-trash"></i></a></td>
                    </tr>
                    <?php 
                }
            }else{
                echo "no records found";
            } 
        ?>
        </tbody>
    </table>
</body>

</html>