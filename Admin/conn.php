<?php
    // session_start();
    error_reporting(E_ERROR);
    // ob_start();
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="new_classic_watch";

    $conn=mysqli_connect($servername,$username,$password);
    if(!$conn)
    {
        die("Not Connected" . mysqli_connect_error());
    }

    $db=mysqli_select_db($conn,$dbname);
    if(!$conn)
    {
        die("Not Connected" . mysqli_connect_error());
    }
?>
