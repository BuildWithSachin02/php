
<html>
<body>

<form method="post">
    Principal Amount: <input type="text" name="p"><br><br>
    Number of Years: <input type="text" name="n"><br><br>
    Rate of Interest: <input type="text" name="r"><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $p = $_POST['p'];
    $n = $_POST['n'];
    $r = $_POST['r'];

    $i = ($p * $n * $r) / 100;

    echo "Interest Amount = ".$i;
}
?>

</body>
</html>
