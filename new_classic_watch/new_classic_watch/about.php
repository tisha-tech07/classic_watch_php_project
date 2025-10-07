<?php
session_start();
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">

    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css">

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>

    <style>
        #accordion{
            width: 100%;
        }

        #accordion h1{
            font-family: forte;
        }

        .accordion {
            background-color: #eee;
            color: #444;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 15px;
            /* transition: 0.4s; */
        }

        .active, .accordion:hover {
            background-color: #ccc;
        }

        .accordion:after {
            content: '\002B';
            color: #777;
            font-weight: bold;
            float: right;
            margin-left: 5px;
        }

        .active:after {
            content: "\2212";
        }

        .panel {
            padding: 0 18px;
            background-color: white;
            max-height: 0;
            overflow: hidden;
            /* transition: max-height 0.2s ease-out; */
        }

    </style>

</head>

<body>
<?php 
        include('fake_loader.php');
    ?>
    <!-- Navbar -->
    <?php
      include('partials/navbar.php');
    ?>

    <div class="about_back mb-5">
        <!-- <video src="video/back-video.mp4"> -->
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="about_title">
                        <h2 class="">About Us</h2>
                    </div>
                </div>
            </div>
        </div>
    <!-- </video> -->
    </div>

    <div class="container">
        <div class="row align-items-center" data-aos="fade-right">
            <div class="col-md-6 col-sm-12">
                <div class="image">
                    <img src="image/about.webp" alt="">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="contain">
                    <h1 class="mb-4">Rolex</h1>
                    <p class="mb-4">A Rolex watch is like a luxury timekeeper. It's known for its fancy design, high-quality materials like gold or stainless steel, and precise movement. Basically, it's a really fancy and reliable way to tell time.</p>
                </div>
                 <!-- <div class="show_btn">
                    <a href="Premium.php"><input type="button" value="SHOW WATCHES"></a>
                </div>-->
                <div class="show_btn">
                    <a href="Premium.php"><button class="btn btn-primary py-3">SHOW WATCHES</button></a>
                </div>
            </div>
        </div>
        <div class="row align-items-center my-5" data-aos="fade-left">
            <div class="col-md-6 col-sm-12">
                <div class="contain" >
                    <h1 class="mb-4">Watch of Choice</h1>
                    <p class="mb-4">The Rolex watch is a pinnacle of luxury and precision. Renowned for its iconic design and unparalleled craftsmanship, each Rolex timepiece is a testament to the brand's commitment to excellence. Made from the finest materials, such as stainless steel, gold, or platinum, Rolex watches are built to last a lifetime and beyond.
</p>
                </div>
                <div class="show_btn">
                    <a href="Premium.php"><button class="btn btn-primary py-3">SHOW WATCHES</button></a>
                </div>
                
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="image">
                    <img src="image/about-1.webp" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5" id="accordion">

        <h1 class="faq_title">FAQ's</h1>
        <?php
            $sql = "SELECT * FROM FAQ";
            $result = mysqli_query($con,$sql);
            while($row = mysqli_fetch_array($result)){
        ?>
        <button class="accordion" data-aos="fade-down">
            <?php echo $row['question'];?>
        </button>
        <div class="panel" >
            <p><?php echo $row['answer'];?></p>
        </div>
        <?php
            }
        ?>
    </div>

    <!-- Footer -->
    <?php
      include('partials/footer.php');
    ?>
    <!-- Js File -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Our ASO link -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init({
        offset: 230,
        duration: 1000,
        once: true,
        easing: 'ease-out'
      });
    </script>

    
<script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.maxHeight) {
                    panel.style.maxHeight = null;
                } else {
                    panel.style.maxHeight = panel.scrollHeight + "px";
                } 
            });
        }
    </script>
    
</body>

</html>