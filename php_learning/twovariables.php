<html>
<body>

<form method="post">
    Enter A: <input type="text" name="a"><br><br>
    Enter B: <input type="text" name="b"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $a = $_POST['a'];
    $b = $_POST['b'];

    $ans = $a + $b;

    echo "Addition = ".$ans;
}
?>

</body>
</html>