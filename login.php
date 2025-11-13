<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if(isset($_COOKIE["UserName"])){
            header('location:dashboard.php');
        }
        else{
         

    ?>
    <form action="checkdata.php" method="post">
        User Name : <input type="text" name="user">
        <br>
        Password : <input type="password" name="pwd">
        <br>
        <input type="submit" value="Login">

    </form>
    <?php
        }

?>
</body>
</html>