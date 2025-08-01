<?php
	session_start();
	if(!isset($_SESSION['userLoginId'])){
		header("location:login-page.html");
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Website</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <!-- Custom CSS -->
  <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/header_style.css">
 <style>
    body {
      overflow-x: hidden; 
      margin: 0;
      padding: 0;
    }
    .hero-section {
      margin-top: 12px;
      position: relative;
      height: 100vh; 
      overflow: hidden;
      display: flex;
      align-items: center;
      text-align: center;
      color: #fff;
    }
    .background-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: blur(5px); 
      z-index: -1;
    }
    .hero-content {
      z-index: 2;
    }
    .animate-text {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.8s ease, transform 0.8s ease;
      font-family:serif;
        color:white;
    }
    h1{
        font-size: 5em;
    }
    p{
        font-size: 27px;
    }
    .animate-text.active {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>
<nav>
    <div class="navbar">
      <div class="logo">
        <i class="fas fa-bus fa-2x"></i>
        <span class="ml-2 h4">Bus Pass System</span>
      </div>
      <div class="nav-links">
        <ul class="links">
          <li><a href="home.php">HOME</a></li>
          <li>
            <a href="#">PASS PURCHASE</a>
            <i class='bx bxs-chevron-down htmlcss-arrow arrow'></i>
            <ul class="htmlCss-sub-menu sub-menu">
              <li><a href="stud_passpurchase.php">Student Pass</a></li>
              <li><a href="servicepass.php">Service pass</a></li>
            </ul>
          </li>
          <li><a href="renewpass.php">RENEWAL PASS</a></li>
          <li><a href="about.php">ABOUT US</a></li>
          <li><a href="contact.php">CONTACT US</a></li>
           <form action="logout.php" method="post">
            <button  name="logout" style="background-color:black;border:1px solid black;color: white;font-size:19px;border:none;text-transform:uppercase;margin-left: 12px;">Logout</button> 
          </form>
        </ul>
        
      </div>
      <div class="search-box">
        <i class='bx bx-search'></i>
        <div class="input-box">
          <input type="text" placeholder="Search...">
        </div>
      </div>
    </div>
  </nav>
 
            <!-- Hero Section -->
  <section class="hero-section">
    <img src="images/localbus.jpg" alt="Background Image" class="background-image">
    <div class="container hero-content">
      <h1 class="animate-text">Welcome to the Bus Pass System</h1>
      <p class="animate-text">Our system makes it easy for you to apply for and manage your bus passes. Enjoy hassle-free travel with our convenient and user-friendly system.</p>
    </div>
  </section>

  <!-- Bootstrap JS and jQuery -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

  <!-- Custom JavaScript -->
  <script>
    $(document).ready(function () {
      // Animate text on page load
      $(".animate-text").each(function (index) {
        setTimeout(function () {
          $(".animate-text").eq(index).addClass("active");
        }, 500 * index);
      });
    });
  </script>
  <script>
	// search-box open close js code
    let navbar = document.querySelector(".navbar");
    let searchBox = document.querySelector(".search-box .bx-search");
    // let searchBoxCancel = document.querySelector(".search-box .bx-x");

    searchBox.addEventListener("click", ()=>{
    navbar.classList.toggle("showInput");
    if(navbar.classList.contains("showInput")){
        searchBox.classList.replace("bx-search" ,"bx-x");
    }else {
    searchBox.classList.replace("bx-x" ,"bx-search");
    }
    });

    // sidebar open close js code
    let navLinks = document.querySelector(".nav-links");
    let menuOpenBtn = document.querySelector(".navbar .bx-menu");
    let menuCloseBtn = document.querySelector(".nav-links .bx-x");
    menuOpenBtn.onclick = function() {
    navLinks.style.left = "0";
    }
    menuCloseBtn.onclick = function() {
    navLinks.style.left = "-100%";
    }


    // sidebar submenu open close js code
    let htmlcssArrow = document.querySelector(".htmlcss-arrow");
    htmlcssArrow.onclick = function() {
    navLinks.classList.toggle("show1");
    }
    let moreArrow = document.querySelector(".more-arrow");
    moreArrow.onclick = function() {
    navLinks.classList.toggle("show2");
    }
    let jsArrow = document.querySelector(".js-arrow");
    jsArrow.onclick = function() {
    navLinks.classList.toggle("show3");
    }
    </script>
  
</body>
</html>
