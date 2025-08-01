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

    //validate Phone Number
    $("#contactcheck").hide();
    let phoneError = true;
    $('#contact').keyup(function () {
        let phoneValue = $('#contact').val();
        if (!$.isNumeric(phoneValue)){
            $("#contactcheck").show();
            $("#contactcheck").html("**Invalid Contact Number");
            phoneError = false;
        }else{
        	let len = phoneValue.length;
        	if(!(len==10)){
            	$("#contactcheck").show();
            	$("#contactcheck").html("**Phone number should have exactly 10 digits.");
            	phoneError = false;
        	}else{
                $("#contactcheck").hide();
                phoneError=true;
            }
        }
    });

    //validate image upload
    $("#imagecheck").hide();
    $('#imagecheck').on('click', function() {
        validateImage();
    });

    function validateImage() {
      var fileInput = document.getElementById('imageInput');
      var file = fileInput.files[0];

      if (file) {
        // Validate image type
        var allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (allowedTypes.indexOf(file.type) === -1) {
          alert('**Invalid image type. Please select a JPEG, PNG, or GIF file.');
          return;
        }

        // Validate image size (in bytes)
        var maxSizeInBytes = 5 * 1024 * 1024; // 5 MB
        if (file.size > maxSizeInBytes) {
          alert('Image size exceeds the maximum allowed size (5 MB).');
          return;
        }

        // If both type and size are valid, you can proceed with further actions
        alert('Image is valid!');
        // You can perform additional actions or submit the form here
      } else {
        alert('Please select an image file.');
      }
    }

    //Aadhar card validate
    $("#aadhracheck").hide();
	let aadharError = true;
	$("#i_number").keyup(function () {
		validateAadharNum();
	});
    function validateAadharNum() {
        let numvalue = $('#i_number').val().trim();
        let regex = /^([0-9]{4}[0-9]{4}[0-9]{4}$)|([0-9]{4}\s[0-9]{4}\s[0-9]{4}$)|([0-9]{4}-[0-9]{4}-[0-9]{4}$)/;
    
        if (!regex.test(numvalue)) {
            $("#aadhracheck").show();
            $("#aadhracheck").html("**Invalid Aadhar Card Number");
            EmailError = false;
        }else{
            $("#aadhracheck").hide();
        }
    }

    //validate bus pass type data

    $("#busType").change(function(){
        var busType = $(this).val();
        var fromDate = $("#fromDate");
        var toDate = $("#toDate");

        // Reset validation messages
        fromDate.next(".error-message").remove();
        toDate.next(".error-message").remove();

        if (busType === "3months") {
            fromDate.val(getStartDate(0));
            toDate.val(getEndDate(3));
        } else if (busType === "6months") {
            fromDate.val(getStartDate(0));
            toDate.val(getEndDate(6));
        }
    });

    // Function to generate start date based on duration
    function getStartDate(months) {
        var currentDate = new Date();
        var startDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), currentDate.getDate());
        startDate.setMonth(startDate.getMonth() + months);
        return startDate.toISOString().split('T')[0];
    }

    // Function to generate end date based on duration
    function getEndDate(months) {
        var currentDate = new Date();
        var endDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), currentDate.getDate());
        endDate.setMonth(endDate.getMonth() + months);
        endDate.setDate(endDate.getDate() - 1); // Set to last day of the previous month
        return endDate.toISOString().split('T')[0];
    }
});
