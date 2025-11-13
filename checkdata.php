<?php

    if(isset($_POST['user']) && isset($_POST['pwd'])){
        $user=$_POST['user'];
        setcookie("UserName",$user,time()+(60*60));
        header('location:dashboard.php');


    }

?>