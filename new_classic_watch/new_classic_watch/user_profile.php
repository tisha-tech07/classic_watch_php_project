<?php

session_start();

include 'partials/conn.php';

// $id=$_SESSION['user_id'];
// $sql="SELECT * FROM `user_master` WHERE User_Id=$id";
// $result=mysqli_query($con,$sql);
// $row=mysqli_fetch_array($result);
// print_r($row);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classic Watch</title>

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />

        <!-- Favicon -->
        <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css" />

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

@import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
        .update_box {
            border: 1px solid rgba(0, 0, 0, 0.2);
        }

        h5 {
            font-family: "Roboto", sans-serif;
  font-weight: 500;
  font-style: normal;

        }
        .profile{
            font-family: "Poppins", sans-serif;
  font-weight: 400;
  font-style: normal;
 
        }

        .data_display {
            margin-bottom: 10px;
        }

        .data_show {
            font-family: "Kode Mono", monospace;
            font-optical-sizing: auto;
            font-weight: <weight>;
            font-style: normal;


        }
        .box {
            margin-top: 130px;
        }
    </style>
</head>

<body>
<?php 
        include('fake_loader.php');
    ?>
    <?php
    include 'partials/navbar.php';
    ?>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Profile</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php
                    $id = $_SESSION['user_id'];
                    $sql = "SELECT * FROM `user_master` WHERE User_Id=$id";
                    $result = mysqli_query($con, $sql);
                    $row = mysqli_fetch_array($result);
                    ?>
                    <form action="user_profile.php" method="POST">
                        <div class="form-group">
                            <label for="fname">Name</label>
                            <input type="text" value="<?php echo $row['Name']; ?>" class="form-control" name="name"
                                id="fname" placeholder="First Name">
                        </div>

                        <div class="form-group">
                            <label for="mno">Mobile No.</label>
                            <input type="text" value="<?php echo $row['Mobile_Number']; ?>" class="form-control"
                                name="phonenumber" id="mno" placeholder="Mobile No.">
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="mail" value="<?php echo $row['Email_Id']; ?>" class="form-control" name="email"
                                id="email" placeholder="Email">
                        </div>

                        <div class="form-group">
                            <label for="pass">Password</label>
                            <input type="password" value="<?php echo $row['Password']; ?>" class="form-control"
                                name="pass" id="pass" placeholder="Password">
                        </div>

                        <div class="form-group">
                            <label for="dob">DOB</label>
                            <input type="date" value="<?php echo $row['Birthdate']; ?>" class="form-control"
                                name="birthdate" id="dob" placeholder="DOB">
                        </div>
                        <div class="form-group">
                            <label for="fname">Address</label>
                            <input type="text" value="<?php echo $row['Address']; ?>" class="form-control" name="address"
                                id="fname" placeholder="First Name">
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" value="<?php echo $row['City']; ?>" class="form-control" name="city"
                                id="city" placeholder="City">
                        </div>

                        <div class="form-group">
                            <label for="zip">ZIP</label>
                            <input type="number" value="<?php echo $row['Pincode']; ?>" class="form-control"
                                name="pincode" id="zip" placeholder="ZIP">
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" name="upload">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container main my-5">
        <div class="row update_box">
            <div class="col-md-4">
                <div class="box">
                    <img class="mx-auto d-flex my-3" src="https://img.icons8.com/bubbles/100/000000/user.png" alt="">
                    <button type="button" class="btn btn-primary mx-auto d-flex" data-toggle="modal"
                        data-target="#exampleModal">
                        Update Profile
                    </button>
                    <a href="logout.php" style="text-decoration: none;"><button
                            class="btn btn-danger my-4 d-block mx-auto" title="Logout">Logout</button></a>
                </div>
            </div>
            <div class="col-md-8 my-4">
                <h1 class="profile">Profile</h1>
                <hr>
                <div class="container">
                    <?php
                    $id = $_SESSION['user_id'];
                    $sql = "SELECT * FROM `user_master` WHERE User_Id=$id";
                    $result = mysqli_query($con, $sql);
                    $row = mysqli_fetch_array($result);
                    ?>
                    <div class="row">
                        <div class="col-md-6 data_display">
                            <h5>Name</h5>
                            <p class="data_show">
                                <?php echo $row['Name']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>Address</h5>
                            <p class="data_show">
                                <?php echo $row['Address']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>City</h5>
                            <p class="data_show">
                                <?php echo $row['City']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>ZIP</h5>
                            <p class="data_show">
                                <?php echo $row['Pincode']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>Date Of Birth</h5>
                            <p class="data_show">
                                <?php echo $row['Birthdate']; ?>
                            </p>
                        </div>

                        <div class="col-md-6 data_display">
                            <h5>Mobile No.</h5>
                            <p class="data_show">
                                <?php echo $row['Mobile_Number']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>Email</h5>
                            <p class="data_show">
                                <?php echo $row['Email_Id']; ?>
                            </p>
                        </div>
                        <div class="col-md-6 data_display">
                            <h5>Password</h5>
                            <p class="data_show">
                                <?php echo $row['Password']; ?>
                            </p>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS File -->
    <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

</body>

</html>

<?php
if (isset($_POST['upload'])) {
    $nm = $_POST['name'];
    $mn = $_POST['phonenumber'];
    $em = $_POST['email'];
    $psw = $_POST['pass'];

    $bdt = $_POST['birthdate'];
    $add = $_POST['address'];
    $city = $_POST['city'];
    $pin = $_POST['pincode'];

    // $q2 = "insert into user_master(Name,Mobile_Number,Email_Id,Password,Birthdate,Address ,City,Pincode )  values('$nm','$mn','$em','$psw','$bdt','$add','$city','$pin')";
    // $q2 = "UPDATE `user_master` SET `Name`='$nm',`Mobile_Number`='$nm',`Email_Id`='$email',`Password`='$psw',`Birthdate`='$dbt',`Address`='$add',`City`='$city',`Pincode`='$pin' WHERE User_Id=$id";
    $q2 = "UPDATE `user_master` set `Name`='$nm',`Address`='$add',`City`='$city',`Pincode`='$pin',`Birthdate`='$bdt',`Mobile_Number`='$mn',`Email_Id`='$em',`Password`='$psw' WHERE User_Id=$id";
    $result = mysqli_query($con, $q2);
}

?>