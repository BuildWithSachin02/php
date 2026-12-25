
<html>
<body>

<form method="post">
    Enter Height: <input type="text" name="height"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $height = $_POST['height'];

    if($height >= 170)
    {
        echo "You are Tall";
    }
    else
    {
        echo "You are Short";
    }
}
?>

</body>
</html>
