// Document is ready
$(document).ready(function () 
{

    //validate name
	$("#fname").on("input", function() {
        var name = $(this).val();

        // Regular expression to match any digit
        var digitPattern = /\d/;

        if (digitPattern.test(name)) {
            $("#nameError").text("Name cannot contain numbers.");
        } else {
            $("#nameError").text("");
        }
    });
	
	// Validate Username
	$("#usercheck").hide();
	let usernameError = true;
	$("#usrnames").keyup(function () {
		validateUsername();
	});

	function validateUsername(){
		let usernameValue = $("#usrnames").val();
		if (usernameValue.length == "") {
			$("#usercheck").show();
			usernameError = false;
			return false;
		} else if (usernameValue.length < 3 || usernameValue.length > 10) {
			$("#usercheck").show();
			$("#usercheck").html("**length of username must be between 3 and 10");
			usernameError = false;
			return false;
		} else {
			$("#usercheck").hide();
		}
	}
    //validate Phone Number
    $("#phonecheck").hide();
    let phoneError = true;
    $('#phonenum').keyup(function () {
        let phoneValue = $('#phonenum').val();
        if (!$.isNumeric(phoneValue)) {
            $("#phonecheck").show();
            $("#phonecheck").html("**Invalid Phone number");
            phoneError = false;
        }else{
        	let len = phoneValue.length;
        	if(!(len==10)){
            	$("#phonecheck").show();
            	$("#phonecheck").html("**Phone number should have exactly 10 digits.");
            	phoneError = false;
        	}else{
                $("#phonecheck").hide();
                phoneError=true;
            }
        }

    });
	// Validate Email
    $("#emailvalid").hide();
	let EmailError = true;
	$("#email").keyup(function () {
		validateEmail();
	});
    function validateEmail() {
        let emailvalue = $('#email').val().trim();
        let regex = /^([a-zA-Z0-9_\-\.]+)@[a-z0-9_\-\.]+\.[a-z]{2,3}$/;
        
        if (!regex.test(emailvalue)) {
            $("#emailvalid").show();
            $("#emailvalid").html("**Invalid Email Address");
            EmailError = false;
        }else{
            $("#emailvalid").hide();
        }
    }
	
	// Validate Password
	$("#passcheck").hide();
	let passwordError = true;
	$("#passwrd").keyup(function () {
		validatePassword();
	});
	function validatePassword() {
		let passwordValue = $("#passwrd").val();
		if (passwordValue.length == "") {
			$("#passcheck").show();
			passwordError = false;
			return false;
		}
		if (passwordValue.length < 3 || passwordValue.length > 10) {
			$("#passcheck").show();
			$("#passcheck").html(
				"**length of your password must be between 3 and 10"
			);
			$("#passcheck").css("color", "red");
			passwordError = false;
			return false;
		} else {
			$("#passcheck").hide();
		}
	}

	// Validate Confirm Password
	$("#conpasscheck").hide();
	let confirmPasswordError = true;
	$("#c_pwd").keyup(function () {
		validateConfirmPassword();
	});
	function validateConfirmPassword() {
		let confirmPasswordValue = $("#c_pwd").val();
		let passwordValue = $("#passwrd").val();
		if (passwordValue != confirmPasswordValue) {
			$("#conpasscheck").show();
			$("#conpasscheck").html("**Password didn't Match");
			$("#conpasscheck").css("color", "red");
			confirmPasswordError = false;
			return false;
		} else {
			$("#conpasscheck").hide();
		}
	}
	//validate password
	$("#passwrd").on("input", function() {
        var password = $(this).val();

        // Check if password meets the criteria
        if (!isValidPassword(password)) {
            $("#passwordError").text("Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.");
        } else {
            $("#passwordError").text("");
        }
    });

    function isValidPassword(password) {
        // Regular expressions to check for various criteria
        var lengthPattern = /.{8,}/;
        var uppercasePattern = /[A-Z]/;
        var lowercasePattern = /[a-z]/;
        var digitPattern = /[0-9]/;
        var specialCharacterPattern = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;

        return lengthPattern.test(password) &&
               uppercasePattern.test(password) &&
               lowercasePattern.test(password) &&
               digitPattern.test(password) &&
               specialCharacterPattern.test(password);
    }
});
