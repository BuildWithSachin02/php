
<html>
<body>

<form method="post">
    Product Purchase Price: <input type="text" name="purchase"><br><br>
    Product Selling Price: <input type="text" name="selling"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $purchase = $_POST['purchase'];
    $selling = $_POST['selling'];

    if($selling > $purchase)
    {
        echo "Profit = ".($selling - $purchase);
    }
    else if($purchase > $selling)
    {
        echo "Loss = ".($purchase - $selling);
    }
    else
    {
        echo "No Profit No Loss";
    }
}
?>

</body>
</html>
