<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "signin";
?>

<?php
    if ($_SESSION["e-mail"] != false) {
        header("Location:./");
    }
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adıyaman Kitap Marketi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">
    <link rel="icon" href="./img/icon2.png">
    <link rel="shortcut icon" type="image/png" href="./img/favicon2.png">

    <style>
        body {
            background-color: #333333ff;
        }


        .navbardropdownulid{
            position: absolute;
            top: 0;
            left: 100%;
            background-color: white;
            opacity: 0;
        }

        .dropdownulustdiv{
            position: relative;
        }
        .dropdownulustdiv:hover .navbardropdownulid{
            opacity: 1;
        }
        .dropdownulustdiv:activefocus .navbardropdownulid{
            opacity: 1;
        }


        .dropdown-item {
            color: rgba(255,255,255,0.6);
            background-color: rgb(32, 68, 90);
        }
        .dropdown-item:hover {
            background-color: rgb(18,40,53);
            color: white;
        }



        @media only screen and (max-width: 640px) {
            #Anasayfadiv {
                width: 2000px;
            }

            #anasayfaresimid {
                width: 100%;
            }

            #endbarbasliklarid {
                width: 95%;
            }

            #endbarid {
                width: 100%;
            }

            #girisformid {
                width: 100%;
                border-radius: 0;
            }

            .navbarhrler {
                width: 40px;
            }
            #paddingicinformid{
                padding-left: 40px; 
                padding-right: 40px;
            }
            
            .eksi20px{
                margin-left: -20px;
            }

            .dropdown-item{
                width: 60%;
            }
            .navbaracmabutondiv{
                display: flex;
            }
            #dropdownMenuClickableInside{
                padding:0;
            }
            #girisformdivid{
                margin-top: 110px;
                margin-bottom: 60px;
            }
            #girisemailinputid{
                font-size: 18px; 
            }
        }

        @media only screen and (min-width: 640px) {
            #Anasayfadiv {
                width: 85%;
            }

            #anasayfaresimid {
                width: 100%;
            }

            #endbarbasliklarid {
                width: 88%;
            }

            #endbarid {
                width: 85%;
            }

            #girisformid {
                width: 86%;
                border-radius: 60px;
            }

            .navbarhrler {
                width: 40px;
            }
            #paddingicinformid{
                padding-left: 100px; 
                padding-right: 100px;
            }
            .dropdown-item{
                width: 60%;
            }
            .navbaracmabutondiv{
                display: flex;
            }
            #dropdownMenuClickableInside{
                padding:0;
            }
            #girisformdivid{
                margin-top: 110px;
            }
            #girisemailinputid{
                font-size: 22px; 
            }
        }

        @media only screen and (min-width: 992px) {
            .navbarhrdivler {
                display: flex;
                justify-content: center;
            }

            .navbarhrler {
                width: 40%;
            }
            .dropdown-item{
                width: 100%;
            }
            .navbaracmabutondiv{
                display: none;
            }
            #dropdownMenuClickableInside{
                padding:.375rem .75rem;
            }
            #girisformdivid{
                margin-top: 180px;
            }
            #girisemailinputid{
                font-size: 26px; 
            }
            
        }

        @media only screen and (min-width: 1280px) {
            #Anasayfadiv {
                width: 80%;
            }

            #anasayfaresimid {
                width: 90%;
            }

            #endbarbasliklarid {
                width: 80%;
            }

            #endbarid {
                width: 80%;
            }

            #girisformid {
                width: 74%;
            }
            #girisemailinputid{
                font-size: 30px; 
            }
        }

        @media only screen and (min-width: 1550px) {
            #Anasayfadiv {
                width: 72%;
            }

            #anasayfaresimid {
                width: 80%;
            }

            #endbarbasliklarid {
                width: 70%;
            }

            #endbarid {
                width: 72%;
            }

            #girisformid {
                width: 62%;
            }
        }

        @media only screen and (min-width: 1920px) {
            #Anasayfadiv {
                width: 62%;
            }

            #endbarid {
                width: 62%;
            }

            #girisformid {
                width: 50%;
            }
        }
    </style>
</head>

<body>
    <?php
    include("./Partials/_navbar.php");
    ?>
    <div style=" justify-content: center; display: flex; z-index: -2;">
        <div style="background-color: #eee; min-height: 100vh; height: auto;" id="Anasayfadiv">

            <div style="background-color: #ddd;" id="girisformdivid">
                <div style="justify-content: center; display: flex; padding-top: 60px;padding-bottom: 60px;">
                    <div style="height: auto; background-color:  rgb(18,40,53);" id="girisformid">
                        <div style="justify-content: center; display: flex; padding-top: 30px;">
                            <h1 style="color: white; font-family: Georgia; font-size: 50px;">Giriş Yap</h1>
                        </div>
                        <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                            <hr style="width: 80%; color: #fff;">
                        </div>
                        <div style="padding-top: 40px;" id="paddingicinformid">
                            <form action="signin.php" method="post">
                                <h3 style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 30px;">E-posta:
                                </h3>
                                <div style=" padding-top: 20px;">
                                    <input type="text"
                                        style="height: 70px; width: 100%; border-radius: 12px;"
                                        name="email" id="girisemailinputid">
                                </div>
                                <h3
                                    style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 30px; padding-top: 50px;">
                                    Şifre:</h3>
                                <div style=" padding-top: 20px;">
                                    <input type="password" style="height: 70px; width: 100%; border-radius: 12px;"
                                        placeholder="  Şifreniz gizli tutulmaktadır." name="password">
                                </div>
                                <div style="margin-top:15px;">
                                    <p style="color: white;">> Şifrenizi unuttuysanız <a href="./contactus.php">bize
                                            ulaşın</a> sayfasından bizle iletişime geçin.</p>
                                </div>
                                <div
                                    style="display: flex; justify-content: center; margin-top: 60px; padding-bottom:40px;">
                                    <input class="btn btn-lg btn-primary" type="submit" value="Giriş Yap" name="signin">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>



    </div>
    </div>

    <?php
    include("./Partials/_endbar.php");
    ?>







    <script>
        var prevScrollpos = window.pageYOffset;
        window.onscroll = function () {
            var currentScrollPos = window.pageYOffset;
            if (prevScrollpos < currentScrollPos) {
                document.getElementById("navbar").style.opacity = '0';
                document.getElementById("navbar").style.visibility = 'hidden';
            } else {
                document.getElementById("navbar").style.opacity = '1';
                document.getElementById("navbar").style.visibility = 'visible';
            }
            prevScrollpos = currentScrollPos;
        }
    </script>















    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>





<?php

include('connection.php');


if (isset($_POST['signin'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($connect, "SELECT * FROM $db_tablo WHERE email='$email' && password='$password'");

    $total = mysqli_num_rows($data);




    $admindata = mysqli_query($connect, "SELECT * FROM $db_tablo WHERE '$email'='admin' && '$password'='11421756Brs!'");
    $admintotal = mysqli_num_rows($admindata);

    if ($admintotal > 0) {
        $_SESSION["e-mail"] = "admin";

        header("Location:adminpanel.php");
        
    } else {
        if ($total > 0) {
            $_SESSION["e-mail"] = $email;
            
            $cikti = $data->fetch_assoc();

            $_SESSION["isim"] = $cikti["name"];
            $_SESSION["soyisim"] = $cikti["surname"];
            $_SESSION["phone"] = $cikti["phone"];


            header("Location:index.php");
        } else {
            echo "<script>alert('Giriş başarısız! Tekrar deneyin veya üye değilseniz üye olun.')</script>";
        }
    }

}

?>