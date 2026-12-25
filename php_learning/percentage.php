
<html>
<body>

<form method="post">
    Maths: <input type="text" name="m"><br><br>
    Science: <input type="text" name="s"><br><br>
    English: <input type="text" name="e"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $m = $_POST['m'];
    $s = $_POST['s'];
    $e = $_POST['e'];

    $sum = $m + $s + $e;
    $per = ($sum / 300) * 100;

    echo "Total Marks = ".$sum."<br>";
    echo "Percentage = ".$per."%";
}
?>

</body>
</html>
