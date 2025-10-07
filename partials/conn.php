<?php
    // session_start();
    error_reporting(E_ERROR);
    // ob_start();
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="new_classic_watch";

    $con=mysqli_connect($servername,$username,$password);
    if(!$con)
    {
        die("Not Connected" . mysqli_connect_error());
    }

    $db=mysqli_select_db($con,$dbname);
    if(!$con)
    {
        die("Not Connected" . mysqli_connect_error());
    }
?>
