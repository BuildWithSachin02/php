
<html>
<body>

<form method="post">
    Enter Number: <input type="text" name="num"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $num = $_POST['num'];

    if($num > 0)
    {
        echo "Positive Number";
    }
    else if($num < 0)
    {
        echo "Negative Number";
    }
    else
    {
        echo "Zero";
    }
}
?>

</body>
</html>
