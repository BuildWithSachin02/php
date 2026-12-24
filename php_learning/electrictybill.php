
<html>
<body>

<form method="post">
    Enter Units: <input type="text" name="unit"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $unit = $_POST['unit'];

    $rupees = 5;
    $amount = $unit * $rupees;

    $facilityAmount = ($amount * 20) / 100;

    $totalAmount = $amount + $facilityAmount;

    echo "Amount = ".$amount."<br>";
    echo "Facility Amount = ".$facilityAmount."<br>";
    echo "Total Bill = ".$totalAmount;
}
?>

</body>
</html>
