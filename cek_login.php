<?php
    
    ob_start();
    session_start();
    ob_end_clean();
    
    $username=$_POST["username"];
    $password=$_POST["password"];
    
    if($username=="dappa" AND $password=="dappa")
    {
        $_SESSION["username"]=$username;
        header("location:header.html");
    }else{
        header("location:form_login.php?login_error");
    }
?>