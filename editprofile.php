<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "profile";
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

            #profiledivid {
                width: 100%;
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

            #profiledivid {
                width: 80%;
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
        }

        @media only screen and (min-width: 992px) {
            .navbarhrdivler {
                display: flex;
                justify-content: center;
            }

            .navbarhrler {
                width: 40%;
            }

            #profiledivid {
                width: 65%;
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

            #profiledivid {
                width: 50%;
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

            <div style="margin-top:130px; width:100%; z-index: 0;">
                <div style="justify-content:center; display:flex; width:100%;">
                    <div style="background-color: #ddd; height: auto; border-radius: 30px;" id="profiledivid">
                        <div style="margin-top:40px; padding-bottom:12px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Cinsiyet</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <form action="editprofile.php" method="post">
                                        <input class="form-check-input" type="radio" name="gender"
                                            id="flexRadioDefault1" value="man">
                                        <label class="form-check-label" for="flexRadioDefault1">
                                            Erkek
                                        </label>
                                        <input class="form-check-input" type="radio" name="gender"
                                            id="flexRadioDefault2" value="woman">
                                        <label class="form-check-label" for="flexRadioDefault2">
                                            Kadın
                                        </label>
                                    <input type="submit" name="cinsiyetdegis" value="Kaydet" style="margin-left: 20px;">
                                </form>
                            </div>
                        </div>


                        <div style="margin-top:40px; padding-bottom:12px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Ad</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <form action="editprofile.php" method="post">
                                    <input type="text" placeholder="isim" name="name" style="background-color: #eee;">
                                    <input type="submit" name="addegis" value="Kaydet">
                                </form>
                            </div>
                        </div>
                        <div style="margin-top:40px; padding-bottom:12px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Soy Ad</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <form action="editprofile.php" method="post">
                                    <input type="text" placeholder="soy isim" name="surname" style="background-color: #eee;">
                                    <input type="submit" name="soyaddegis" value="Kaydet">
                                </form>
                            </div>
                        </div>

                        <div style="margin-top:40px; padding-bottom:12px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Telefon Numarası</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <form action="editprofile.php" method="post">
                                    <input type="text" placeholder="tel no." name="phone" style="background-color: #eee;">
                                    <input type="submit" name="telefondegis" value="Kaydet">
                                </form>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <small>Sıfır dahil, boşluk bırakmayın.</small>
                            </div>
                        </div>

                        <div style="margin-top:40px;margin-bottom:40px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Şifre</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <form action="editprofile.php" method="post">
                                    <input type="password" placeholder="şifre" name="password" style="background-color: #eee;">
                                    <input type="submit" name="sifredegis" value="Kaydet">
                                </form>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <small>Min. 8, Max 16.</small>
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

include("connection.php");

$eposta = $_SESSION['e-mail'];

if (isset($_POST["cinsiyetdegis"])) {

    $gender = $_POST["gender"];

    if ($gender == "man") {
        mysqli_query($connect, "UPDATE $db_tablo SET gender = 'man' WHERE email = '$eposta'");
    } else if ($gender == "woman") {
        mysqli_query($connect, "UPDATE $db_tablo SET gender = 'woman' WHERE email = '$eposta'");
    }
}

if (isset($_POST["addegis"])) {

    $ad = $_POST["name"];

    if ($ad == "") {
        
    } else{
        mysqli_query($connect, "UPDATE $db_tablo SET name = '$ad' WHERE email = '$eposta'");
    }
}

if (isset($_POST["soyaddegis"])) {

    $soyad = $_POST["surname"];

    if ($soyad == "") {
        
    } else{
        mysqli_query($connect, "UPDATE $db_tablo SET surname = '$soyad' WHERE email = '$eposta'");
    }
}

if (isset($_POST["telefondegis"])) {

    $telefon = $_POST["phone"];
    $phonecheckresult = mysqli_query($connect, "SELECT * FROM $db_tablo WHERE phone='$telefon' LIMIT 1");

    if (strlen(strval($telefon)) != 11) {
        
    }else if (mysqli_fetch_row($phonecheckresult)){
        echo "<script><alert>Bu numara zaten kayıtlı!</alert</script>";
    } else{
        mysqli_query($connect, "UPDATE $db_tablo SET phone = '$telefon' WHERE email = '$eposta'");
    }
}

if (isset($_POST["sifredegis"])) {

    $sifre = $_POST["password"];

    if (strlen(strval($sifre)) < 8 and strlen(strval($sifre)) > 16) {
        
    } else{
        mysqli_query($connect, "UPDATE $db_tablo SET password = '$sifre' WHERE email = '$eposta'");
    }
}

?>