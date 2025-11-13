<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

$user=$_COOKIE["UserName"];
echo "Welcome $user";
echo "<br>";
echo "This is your Dashboard";
?>
<br>
<?php
    if(isset($_COOKIE["LastLogin"])){
        $lastlogin=$_COOKIE["LastLogin"];
        
        echo "Your last login was at : $lastlogin";
    }
?>
<br>


<form action="logout.php">
    <input type="submit" value="Logout">
</form>
</body>
</html>

