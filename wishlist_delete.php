<?php
    include("partials/conn.php");

    $id=$_GET['id'];

    $sql="delete from wishlist where w_id='$id'";
    $result=mysqli_query($con,$sql);
    if($result){
        ?>
            <script>
                window.location.href="wishlist.php";
            </script>
        <?php
    }
?>