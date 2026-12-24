
<html>
<body>

<form method="post">
    Enter A: <input type="text" name="a"><br><br>
    Enter B: <input type="text" name="b"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $a = $_POST['a'];
    $b = $_POST['b'];

    if($a > $b)
    {
        echo "A is Maximum";
    }
    else
    {
        echo "B is Maximum";
    }
}
?>

</body>
</html>
