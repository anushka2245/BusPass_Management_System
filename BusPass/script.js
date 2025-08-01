$(document).ready(function() {
    $("#calculateAmount").on("click", function() {
        var travelDistance = parseFloat($("#travel_distance").val());
        var busPassType = $("#bus_pass").val();
        var costPerKilometer = 5;
        var passMultiplier = getPassMultiplier(busPassType);
        var amount = travelDistance * costPerKilometer * passMultiplier;
        $("#amount").val(amount.toFixed(2));
    });

    $("#proceedToPayment").on("click", function() {
        if (!validateForm()) {
            alert("Please fill out all required fields.");
            return false;
        }
    });

    function getPassMultiplier(passType) {
        switch (passType) {
            case '3 months':
                return 5/2;
            case '6 months':
                return 10/2;
            default:
                return 1;    
        }
    }

    function validateForm() {
        var travelDistance = $("#travel_distance").val();
        var busPassType = $("#bus_pass").val();
        return travelDistance !== "" && busPassType !== "";
    }
});