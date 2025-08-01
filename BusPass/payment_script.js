$(document).ready(function(){
    $("#cvv").on("input", function() {
        var cvv = $(this).val();
        var cvvPattern = /^[0-9]{3,4}$/;

        if (!cvvPattern.test(cvv)) {
            $("#cvvError").text("Invalid CVV number. Please enter a valid CVV number.");
        } else {
            $("#cvvError").text("");
        }
    });

    //validate card number 
    $("#cardNumber").on("input", function() {
        var cardNumber = $(this).val().replace(/\s/g, ''); // Remove spaces from card number
        var cardPattern = /^(?:4[0-9]{12}(?:[0-9]{3})?|5[1-5][0-9]{14}|6(?:011|5[0-9][0-9])[0-9]{12}|3[47][0-9]{13})$/;

        if (!cardPattern.test(cardNumber)) {
            $("#cardNumberError").text("Invalid card number. Please enter a valid card number.");
        } else {
            $("#cardNumberError").text("");
        }
    });

    //validate expiry date
     // Initialize the datepicker
     $("#expiryDate").datepicker({
        dateFormat: 'mm/yy',
        changeMonth: true,
        changeYear: true
      });
});
