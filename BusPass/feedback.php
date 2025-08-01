<!DOCTYPE html> 
<html lang="en"> 
  
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" 
          content="width=device-width,initial-scale=1.0"> 
    <title>feedback</title> 
    <link rel="stylesheet" href= "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link rel="stylesheet" href="css\feedback.css"> 

</head> 
  
<body> 
    
    		<div class="section">
			<img src="https://www.kochiesbusinessbuilders.com.au/wp-content/uploads/2022/07/customer-feedback-review-testimonial.jpg" alt="Background Image" class="background-image">
			<div class="form-box"> 
        	<form action="feedback_process.php" method="POST"> 
            <label for="uname"> <i class="fa fa-solid fa-user"></i> Name</label> 
            <input type="text" id="uname" name="uname" required> 
            <label for="email"> <i class="fa fa-solid fa-envelope"></i> Email Address 
            </label> 
            <input type="email" id="email"  name="email" required> 
            <label> 
                <i class="fa-solid fa-face-smile"></i> 
                Do you satisfy with our service? 
            </label> 
            <div class="radio-group"> 
                <input type="radio" id="yes" name="satisfy" value="yes"> 
                <label for="yes">Yes</label> 
                <input type="radio" id="no" name="satisfy" value="no"> 
                <label for="no">No</label> 
            </div> 
  
            <label for="msg"> 
                <i class="fa-solid fa-comments" style="margin-right: 3px;"></i> 
                Write your Suggestions: 
            </label> 
            <textarea id="msg" name="msg" 
                      rows="4" cols="10" required> 
            </textarea> 
		<button type="submit" id="btn" name="btnfeedback">
			<p id="btnText">Send</p>
			<div class="checked">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50">
				<path fill="transparent" d="M14.1 27.2l7.1 7.2 16.7-16.8"></path>
			</svg>
			</div>
		</button>
		</form>
			</div>
		</div>

    
	<script>
		var btn = document.getElementById("btn");
			var btnText = document.getElementById("btnText");

			btn.onclick = function() {
			btnText.innerHTML = "Thanks";
			btn.classList.add("active");
			}
	</script>
</body> 
  
</html>