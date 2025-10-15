<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "contactus";
?>

<?php
    if ($_SESSION["e-mail"] == false) {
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

        .navbardropdownulid {
            position: absolute;
            top: 0;
            left: 100%;
            background-color: white;
            opacity: 0;
        }

        .dropdownulustdiv {
            position: relative;
        }

        .dropdownulustdiv:hover .navbardropdownulid {
            opacity: 1;
        }

        .dropdownulustdiv:activefocus .navbardropdownulid {
            opacity: 1;
        }


        .dropdown-item {
            color: rgba(255, 255, 255, 0.6);
            background-color: rgb(32, 68, 90);
        }

        .dropdown-item:hover {
            background-color: rgb(18, 40, 53);
            color: white;
        }




        @media only screen and (max-width: 640px) {
            #Anasayfadiv {
                width: 100%;
            }

            #anasayfaresimid {
                width: 100%;
            }

            #endbarid {
                width: 100%;
            }

            #endbarbasliklarid {
                width: 95%;
            }

            .navbarhrler {
                width: 40px;
            }

            .eksi20px {
                margin-left: -20px;
            }

            .dropdown-item {
                width: 60%;
            }

            .navbaracmabutondiv {
                display: flex;
            }

            #dropdownMenuClickableInside {
                padding: 0;
            }
        }

        @media only screen and (min-width: 640px) {
            #Anasayfadiv {
                width: 85%;
            }

            #anasayfaresimid {
                width: 100%;
            }

            #endbarid {
                width: 85%;
            }

            #endbarbasliklarid {
                width: 88%;
            }

            .navbarhrler {
                width: 40px;
            }

            .dropdown-item {
                width: 60%;
            }

            .navbaracmabutondiv {
                display: flex;
            }

            #dropdownMenuClickableInside {
                padding: 0;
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

            .dropdown-item {
                width: 100%;
            }

            .navbaracmabutondiv {
                display: none;
            }

            #dropdownMenuClickableInside {
                padding: .375rem .75rem;
            }
        }

        @media only screen and (min-width: 1280px) {
            #Anasayfadiv {
                width: 80%;
            }

            #anasayfaresimid {
                width: 90%;
            }

            #endbarid {
                width: 80%;
            }

            #endbarbasliklarid {
                width: 80%;
            }
        }

        @media only screen and (min-width: 1550px) {
            #Anasayfadiv {
                width: 72%;
            }

            #anasayfaresimid {
                width: 80%;
            }

            #endbarid {
                width: 72%;
            }

            #endbarbasliklarid {
                width: 70%;
            }
        }

        @media only screen and (min-width: 1920px) {
            #Anasayfadiv {
                width: 62%;
            }

            #endbarid {
                width: 62%;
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

            <div style="margin-top: 120px; background-color: white;">
                <div style="display: flex; justify-content: center; padding-top: 60px;">
                    <img src="./img/success.gif" style="width: 310px; height: 240px;">
                </div>
                <div style="display: flex; justify-content: center; padding-bottom: 60px;">
                    <h2>Talebiniz Alındı!</h2>
                </div>
                <div style="display: flex; justify-content: center; padding-bottom: 120px;">
                    <form action="" method="post">
                        <input class="btn btn-lg btn-success" type="submit" style="margin-right: 10px;" name="anasayfadon" value="Anasayfaya Dön">
                        <input class="btn btn-lg btn-info" type="submit" style="margin-left: 10px;" name="talepduzenle" value="Talebi Düzenle">
                    </form>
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

        if (isset($_POST["anasayfadon"])) {
            header("Location:./");
        }

        if (isset($_POST["talepduzenle"])) {
            header("Location:./profile.php");
        }

?>