
<?php
	session_start();
	if(!isset($_SESSION['adminLoginId'])){
		header("location:admin_login.php");
	}
?>
<!DOCTYPE html> 
<html lang="en"> 
<head> 
	<meta charset="UTF-8"> 
	<meta http-equiv="X-UA-Compatible" content="IE=edge"> 
	<meta name="viewport"content="width=device-width, initial-scale=1.0"> 
	<title>dashboard</title> 
	<link rel="stylesheet" href="css/admin_style.css"> 
	<link rel="stylesheet" href="css/responsive.css"> 
	
</head> 

<body> 
	
	<!-- for header part -->
	<header> 
		<div class="logosec">  
			<img src= "images\nav.png" alt="" id="menuBtn"  class="icn menuicn"id="menuicn"alt="menu-icon"> 
			<div class="logo">Welcome to <?php echo $_SESSION['adminLoginId']?> Panel</div>
		</div> 

		<div class="searchbar"> 
			<input type="text"
				placeholder="Search"> 
			<div class="searchbtn"> 
			<img src= "https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
					class="icn srchicn"
					alt="search-icon"> 
			</div> 
		</div> 

		<div class="message"> 
			<div class="circle"></div> 
			<img src= "https://media.geeksforgeeks.org/wp-content/uploads/20221210183322/8.png"
				class="icn"
				alt="">  
		</div> 

	</header> 

	<div class="main-container"> 
		<div class="navcontainer"> 
			<nav class="nav"> 
				<div class="nav-upper-options"> 
					<div class="nav-option option1"> 
						<img src= "images/dashicon.png"
							class="nav-img"
							alt="dashboard"> 
						<h3> Dashboard</h3> 
					</div> 

					<div class="option2 nav-option"> 
						<img src= "images\management.png"
							class="nav-img"
							alt="img"> 
						<a href="stud_passdata.php" style="text-decoration: none;color:black; font-weight:bold">StudentPass Management</a> 
					</div> 

					<div class="nav-option option3"> 
						<img src= "images\management.png"class="nav-img"alt="icon"> 
						<a href="service_pass_data.php" style="text-decoration: none;color:black; font-weight:bold">Service Pass Management</a> 
					</div> 

					<div class="nav-option option4" style="padding:12px;"> 
					<img src= "images\contact.png" class="nav-img" alt="icon"> 
					<a href="paymentdata.php" style="text-decoration: none;color:black; font-weight:bold">Contact Details</a>
					</div> 

					<div class="nav-option option5"> 
					<img src= "images\pay.png"class="nav-img"alt="icon"> 
					<a href="paymentdata.php" style="text-decoration: none;color:black; font-weight:bold">PaymentReciept</a>
					</div> 
					<form action="admin_logout.php" method="post">
					<div class="nav-option logout"> 
						<img src="images/logouticon.png"
							class="nav-img"
							alt="logout"> 
						<button  name="logout" style="background-color: #0c007d;color: white;font-size: 18px;border: none;text-transform: uppercase; padding:8px 12px;border-radius: 10px;">Logout</button> 
					</div> 
					</form>
					

				</div> 
			</nav> 
		</div> 
		<div class="main"> 

			<div class="searchbar2"> 
				<input type="text"
					name=""
					id=""
					placeholder="Search"> 
				<div class="searchbtn"> 
				<img src= 
"https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
						class="icn srchicn"
						alt="search-button"> 
				</div> 
			</div> 

			<div class="box-container"> 
				<div class="box box1"> 
					<div class="text">
					<h2 class="topic">Total Registered User</h2> 
				</div> 
					<?php
						include("dbconnection.php");
						$query = "SELECT * FROM `registration_user` ORDER BY id";
						$data = mysqli_query($conn,$query);
						$total = mysqli_num_rows($data);
						echo '<h2 style="color:white;padding:20px">'.$total.'</h2>';
					?> 
				</div> 

				<div class="box box2"> 
					<div class="text"> 
					<h2 class="topic">Total Approval Student Pass</h2> 
					</div>
					<?php
						include("dbconnection.php");
						$query = "SELECT * FROM `s_passpurchase` ORDER BY id";
						$data = mysqli_query($conn,$query);
						$total = mysqli_num_rows($data);
						echo '<h2 style="color:white;padding:20px">'.$total.'</h2>';
					?> 
				</div> 

				<div class="box box3"> 
					<div class="text"> 
						<h2 class="topic">Total Approval Service Pass</h2> 
					</div> 
					<?php
						include("dbconnection.php");
						$query = "SELECT * FROM `commuter_pass` ORDER BY id";
						$data = mysqli_query($conn,$query);
						$total = mysqli_num_rows($data);
						echo '<h2 style="color:white;padding:20px">'.$total.'</h2>';
					?> 
				</div> 
			<div class="feedback-container"> 
				<div class="feedback-header"> 
					<h1 class="feedback">Feedback</h1> 
					<button class="view">View All</button> 
				</div> 
					<table>
						<thead> 
							<tr>
								<th scope="col">Id</th> 
								<th scope="col">Name</th> 
								<th scope="col">Email</th> 
								<th scope="col">Satisfy</th> 
								<th scope="col">Suggestions</th> 
								<th scope="col">Feedback Date</th> 
							</tr>
						</thead>
						<tbody>
							<?php
								include("dbconnection.php");
								$query="SELECT * FROM user_feedback";
								$data = mysqli_query($conn,$query);
								$total = mysqli_num_rows($data);
								if($total!=0)
								{ 
									while($result = mysqli_fetch_assoc($data))
									{
										?>
											<tr> 
												<td><?php echo $result['id']?></td> 
												<td><?php echo $result['feed_sender_name']?></td> 
												<td><?php echo $result['email']?></td> 
												<td><?php echo $result['satisfy']?></td> 
												<td><?php echo $result['suggestion']?></td> 
												<td><?php echo $result['date_at']?></td>
											</tr> 
										
										<?php
									}
								}
							?>
						</tbody>
					</table> 
				</div> 
			</div> 
		</div> 
	</div> 
	<script src="dashbord.js"></script> 
</body> 
</html>



