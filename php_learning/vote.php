
<html>
<body>

<form method="post">
    Enter Age: <input type="text" name="age"><br><br>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if(isset($_POST['submit']))
{
    $age = $_POST['age'];

    if($age >= 18)
    {
        echo "You are Eligible for Voting";
    }
    else
    {
        echo "You are Not Eligible for Voting";
    }
}
?>

</body>
</html>
