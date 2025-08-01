<?php
    include("header.html");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <style>
        *{
            padding:0px;
            margin:0px;
        }
        body {
            background-image: linear-gradient(white,#0039a6);
        }
        .about-section {
            padding-top:50px;
        }

        .about-image {
            background: url("images/localbus.jpg") center/cover no-repeat fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff; /* Text color for the left side */
        }
        p{
            font-size: 1.5em;
            color: #0039a6;
        }
        .about-content {
            background-color:#eaf1fe; /* Background color for the right side */
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- About Section -->
        <div class="row about-section">
            <div class="col-lg-6 about-image">
                <h2>Welcome to Bus Pass System</h2>
            </div>
            <div class="col-lg-6 about-content">
                <p>Start a seamless journey with our innovative bus pass system. is at the heart of our mission
                    Committed to revolutionizing your daily commute. We understand the importance of time and
                    Convenience, and we are here to make your travel experience smooth and efficient.</p>
                <p>Our dedicated team has designed a user-friendly platform that helps students, professionals,
                    and everyday commuters. Say goodbye to long queues and cumbersome processes-our system is
                    Designed to simplify your life.</p>
                <p>Join us in creating a community of hassle-free commuters. Together, let's redefine the way you
                    travel. Trust us to be your reliable companion on the road to convenience.</p>
            </div>
        </div>
    </div>
</body>
</html>
