<?php
    session_start();
    if(!isset($_SESSION["Admin_Login_id"]))
    {
      echo "<script>window.location='loginform.php';</script>";
    }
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
<?php
    if(isset($_POST['upload_faq'])){
        $question=$_POST["question"];
        $answer=$_POST["answer"];

        $sql="INSERT INTO `FAQ`(`question`,`answer`) VALUES('$question','$answer')";

        $result=mysqli_query($conn,$sql);

        if($result){
            $_SESSION['status']="FAQ Added Successfully";
            $_SESSION['status_code']="success";
            ?>
                <script>
                    // alert("FAQ Added Successfully...");
                    window.location.href="faq.php";
                </script>
            <?php
        }
    }
?>