

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Pass Application</title>
    <link rel="stylesheet" href="css/pay_styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>

<div class="container">
    <h2>Bus Pass Payment Form</h2>

    <form id="busPassForm" action="srv_amoutinsert.php" method="post">
        <label for="travel_distance">Travel Distance (in kilometers):</label>
        <input type="number" step="0.01" id="travel_distance" name="travel_distance" required>

        <br>

        <label for="bus_pass">Bus Pass Type:</label>
        <select id="bus_pass" name="bus_pass" required>
            <option value="3 months">3 Months pass</option>
            <option value="6 months">6 Months Pass</option>
        </select>

        <br>

        <button type="button" name="calamount" id="calculateAmount"  value="Calculate Amount">

        <br>

        <label for="amount">Amount:</label>
        <input type="text" id="amount" name="amount" readonly>

        <br>

        <input type="submit" name="submit" id="proceedToPayment" value="Proceed to Payment">
    </form>
</div>

<script src="script.js"></script>

</body>
</html>
