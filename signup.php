<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "signup";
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
                width: 100%;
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
            #phonetitleid{
                font-size: 25px;
            }

            #kayitformid{
                width:90%;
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
            #kayitformdivid{
                margin-top: 110px;
                margin-bottom: 60px;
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
            #phonetitleid{
                font-size: 25px;
            }
            #phoneinputid{
                font-size: 20px;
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
            #kayitformdivid{
                margin-top: 110px;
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
            #kayitformdivid{
                margin-top: 180px;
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
            #phonetitleid{
                font-size: 20px;
            }
            #phoneinputid{
                font-size: 14px;
            }
        }

        @media only screen and (min-width: 2054px) {

            #phonetitleid{
                font-size: 25px;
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

            <div style="background-color: #ddd;" id="kayitformdivid">
                <div style="justify-content: center; display: flex; padding-top: 60px;padding-bottom: 60px;">
                    <div style="height: auto; background-color: rgb(18,40,53);" id="girisformid">
                        <div style="justify-content: center; display: flex; padding-top: 30px;">
                            <h1 style="color: white; font-family: Georgia; font-size: 50px;">Üye Ol</h1>
                        </div>
                        <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                            <hr style="width: 80%; color: #fff;">
                        </div>
                        <div  id="paddingicinformid">
                            <form action="signup.php" method="post" id="kayitformid">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h3
                                            style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 25px; padding-top: 28px;">
                                            Ad:
                                        </h3>
                                        <div style="padding-top: 10px;">
                                            <input type="text"
                                                style="height: 55px; width: 100%; font-size: 22px; border-radius: 12px;"
                                                name="name" maxlength="25">
                                        </div>
                                        <h3
                                            style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 25px; padding-top: 28px;">
                                            Soyad:
                                        </h3>
                                        <div style=" padding-top: 10px;">
                                            <input type="text"
                                                style="height: 55px; width: 100%; font-size: 22px; border-radius: 12px;"
                                                name="surname" maxlength="20">
                                        </div>
                                        
                                        <h3
                                            style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 25px; padding-top: 28px;">
                                            Cinsiyet:
                                        </h3>
                                        <div style="padding-top: 10px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="flexRadioDefault1" value="man">
                                                <label class="form-check-label" for="flexRadioDefault1" style="color: white;">
                                                    Erkek
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="flexRadioDefault2" value="woman">
                                                <label class="form-check-label" for="flexRadioDefault2" style="color: white;">
                                                    Kadın
                                                </label>
                                            </div>
                                        </div>


                                    </div>
                                    <div class="col-lg-6" style="display: table;">
                                        <div style="display: table-cell; vertical-align: middle;">
                                            <h3
                                                style="color: rgb(199, 199, 199); font-family: Georgia, ;  padding-top: 28px;" id="phonetitleid">
                                                Telefon Numarası:
                                            </h3>
                                            <div style=" padding-top: 10px;">
                                                <input type="text"
                                                    style="height: 55px; width: 100%; border-radius: 12px;"
                                                    placeholder="Sıfır dahil, boşluk bırakmayın." name="phone" maxlength="11" minlength="11" id="phoneinputid">
                                            </div>
                                            <h3
                                                style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 25px; padding-top: 28px;">
                                                E-posta:
                                            </h3>
                                            <div style=" padding-top: 10px;">
                                                <input type="email"
                                                    style="height: 55px; width: 100%; font-size: 22px; border-radius: 12px;"
                                                    name="email" maxlength="40">
                                            </div>
                                            <h3
                                                style="color: rgb(199, 199, 199); font-family: Georgia, ; font-size: 25px; padding-top: 28px;">
                                                Şifre:
                                            </h3>
                                            <div style=" padding-top: 10px;">
                                                <input type="password"
                                                    style="height: 55px; width: 100%; font-size: 22px; border-radius: 12px;"
                                                    placeholder="8-16 karakter" name="password" maxlength="16">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: center; margin-top: 50px; ">
                                    <input class="btn btn-lg btn-primary" type="submit" value="Üye Ol" name="signup">
                                </div>
                                <div
                                    style=" margin-bottom: 60px; margin-top: 22px; display: flex; justify-content: center;">
                                    <small style="color: white; font-size: 16px;">> Bilgilerinizin hatalı olması
                                        durumunda satın alım esnasında sorun yaşayabilirsiniz.</small>
                                </div>
                            </form>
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

if (isset($_POST["signup"])) {

    include("connection.php");




    $name = $_POST["name"];
    $surname = $_POST["surname"];
    $gender = $_POST["gender"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $password = $_POST["password"];





    $emailcheckresult = mysqli_query($connect, "SELECT * FROM $db_tablo WHERE email='$email' LIMIT 1");
    $phonecheckresult = mysqli_query($connect, "SELECT * FROM $db_tablo WHERE phone='$phone' LIMIT 1");

    $etKonumu = strpos($email, "@");
    $etVeSonrasi = substr($email, intval($etKonumu));


    if (mysqli_fetch_row($emailcheckresult)) {
        echo "<script>alert('E-posta zaten kayıtlı.')</script>";
    } else if (mysqli_fetch_row($phonecheckresult)) {
        echo "<script>alert('Telefon numarası zaten kayıtlı.')</script>";
    } else if ($etVeSonrasi != "@gmail.com" and $etVeSonrasi != "@hotmail.com" and $etVeSonrasi != "@outlook.com") {
        echo "<script>alert('E-posta hatalı. (Yalnızca gmail, outlook ve hotmail geçerlidir.)')</script>";
    } else if (strlen(strval($password)) > 16 or strlen(strval($password)) < 8) {
        echo "<script>alert('Geçerli bir şifre giriniz.')</script>";
    } else if (strlen(strval($phone)) != 11) {
        echo "<script>alert('Geçerli bir telefon numarası giriniz.')</script>";
        
    }else if ($gender != "man" and $gender != "woman") {
        echo "<script>alert('Cinsiyet seçiniz.')</script>";
        
    } else {
        if ($name != "" and $surname != "" and $phone != "" and $email != "" and $password != "") {

            header("Location:signin.php");

            

            $ekle = mysqli_query($connect, "INSERT INTO $db_tablo(name,surname,phone,email,password,gender) VALUES ('$name','$surname','$phone','$email','$password','$gender')");

        } else {
            echo "<script>alert('Üyelik başarısız! Lütfen tekrar deneyin.')</script>";
        }

    }
}





?>