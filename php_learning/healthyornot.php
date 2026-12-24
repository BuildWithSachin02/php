
<html>
<body>

<form method="post">
    Enter Weight: <input type="text" name="weight"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $weight = $_POST['weight'];

    if($weight >= 50)
    {
        echo "Healthy";
    }
    else
    {
        echo "Not Healthy";
    }
}
?>

</body>
</html>
