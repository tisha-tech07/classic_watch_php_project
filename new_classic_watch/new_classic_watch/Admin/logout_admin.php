<?php
    session_start();
    unset($_SESSION["Admin_Login_id"]);
    // unset($_SESSION["email"]);
    header("Location:loginform.php");
?>
