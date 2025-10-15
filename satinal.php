<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "products";
?>


<?php
include("connection.php");

$urunid = $_GET['urun'];

$sorgu = $connect->query("SELECT * FROM $db_products WHERE id='$urunid' ");
$cikti = $sorgu->fetch_assoc();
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

            #videodivid {
                margin-top: 50px;
                display: none;
            }

            #butonlararasibosluk {
                width: 0;
            }
            #carouselExampleControls{
                width: 80%;
            }
            #anadivid{
                margin-top:85px;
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

            #videodivid {
                margin-top: 50px;
                display: none;
            }

            #butonlararasibosluk {
                width: 20px;
            }
            #carouselExampleControls{
                width: 80%;
            }
            #anadivid{
                margin-top:94px;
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

            #videodivid {
                margin-top: 0;

                display: block;
            }
            #carouselExampleControls{
                width: 60%;
            }
            #anadivid{
                margin-top:120px;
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
            #carouselExampleControls{
                width: 45%;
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
            #carouselExampleControls{
                width: 30%;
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
        <div style="background-color: #eee; min-height: 100vh; height: auto; padding-bottom:80px;" id="Anasayfadiv">
            <div style=" margin-left:40px; margin-right:40px;" id="anadivid">
                <div>
                    <?php echo "<h1 style='color:black; font-weight:bold; font-family:George, sans-serif;'>" . $cikti["yayin"] . " <h1 style='color:rgb(30,30,30); font-family:George, sans-serif;'>" . $cikti["baslik"] . "</h1></h1>"; ?>
                </div>

            </div>
            <div
                style="margin-top:50px; justify-content:center; display: flex; text-align: center; margin-left:40px; margin-right:40px;">
                <h6>Aşağı kısımda ürünün görsellerini ve açıklamasını görüntüleyebilir, ayrıca satın alım talebi
                    oluşturabilirsiniz.
                </h6>
            </div>
            <div style="display: flex; justify-content: center;">
                <hr style="width: 80%; color: black; ">
            </div>

            <div style="display: flex; justify-content: center; background-color: rgba(18, 40, 53, 1);">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="false" style="" >
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <?php echo "<img src='./img/" . $urunid . "/foto.jpg' class='d-block w-100'>"; ?>
                            
                        </div>
                        <div class="carousel-item">
                            <?php echo "<video style='width:100%; height: auto;' controls><source src='img/" . $urunid . "/video.mp4' type='video/mp4'></video>"; ?>
                            
                        </div>
                    </div>
                    <button style="height: 30%; margin-top: 63%;" class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button style="height: 30%; margin-top: 63%;" class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>


            <div style="margin-top:48px; display:flex; justify-content:center; color:orangered;">
                <div style="border:solid; width:190px; display:flex; justify-content:center;">
                    <?php echo "<h1 style=' color:orangered; font-family:George,sans-serif; font-weight:bold; padding-top:10px;'>" . $cikti["fiyat"] . "</h1>"; ?>
                </div>

            </div>


            <div style="margin-top:12px; display:flex; justify-content:center;">
                <?php
                if ($_SESSION["e-mail"] == true) {
                    ?>
                    <button type="button" class="btn btn-lg btn-primary" style="background-color:#061c94;"
                        onclick="aciklamabutton()">Ürün Açıklaması</button>
                    <div id="butonlararasibosluk"></div>
                    <button type="button" class="btn btn-lg btn-primary" style="background-color:orangered;"
                        onclick="talepbutton()">Satın Alma Talebi Oluştur</button>
                <?php } ?>

            </div>

            <div style="margin:40px;" id="aciklamaid">
                <h3>Açıklama:</h3>
                <?php echo "<p>" . $cikti["aciklama"] . "</p>"; ?>
            </div>

            <div style="display:none;" id="formid">
                <div style="display:flex; justify-content: center; width: 100%; margin-top:80px;">
                    <div style="width:50%;">
                        <form action="" method="post">
                            <div class="mb-3">
                                <h4>Teslimat Tipi:</h4>
                                <div style="padding-top: 10px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="teslimat"
                                            id="flexRadioDefault1" value="park" onchange="handleChange(this);">
                                        <label class="form-check-label" for="flexRadioDefault1" style="">
                                            Ortak nokta: Mimar Sinan Parkı
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="teslimat"
                                            id="flexRadioDefault2" value="home" onchange="handleChange(this);">
                                        <label class="form-check-label" for="flexRadioDefault2" style="color: black;">
                                            Adrese Teslim <p style="display:inline; color:red;">(+15 TL)</p>
                                        </label>

                                    </div>
                                </div>
                                <div style="margin-top:22px; display: none;" id="teslimatcheckid">
                                    <h4>Adresiniz:</h4>
                                    <input type="text" class="form-control" name="adres"
                                        placeholder="Detaylı şekilde açıklayınız.">
                                </div>
                            </div>
                            <div class="mb-3">
                                <h4>İkincil Telefon Numarası:</h4>
                                <input type="text" class="form-control" name="phone2" autocomplete="off"
                                    placeholder="Boş bırakılabilir">
                                <small>*Sıfırı dahil ediniz ve boşluk bırakmayınız. Eğer kayıt olurken girdiğiniz
                                    numaradan size ulaşamazsak bu numarayı
                                    kullanacağız.</small>
                            </div>

                            <input class="btn btn-light" type="submit" value="Talebi Gönder" name="ekle"
                                style="background-color:orangered; color: white;">
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <?php
    include("./Partials/_endbar.php");
    ?>




    <script>
        function handleChange(src) {
            if (src.value == "home") {
                document.getElementById("teslimatcheckid").style.display = "block";
            } else {
                document.getElementById("teslimatcheckid").style.display = "none";
            }
        }
    </script>





    <script>
        function aciklamabutton() {
            var form = document.getElementById("formid");
            var aciklama = document.getElementById("aciklamaid");

            form.style.display = "none";
            aciklama.style.display = "block";


        }
    </script>

    <script>
        function talepbutton() {
            var form = document.getElementById("formid");
            var aciklama = document.getElementById("aciklamaid");

            form.style.display = "block";
            aciklama.style.display = "none";
        }
    </script>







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

if (isset($_POST["ekle"])) {

    $phone1 = $_SESSION["phone"];
    $phone2 = $_POST["phone2"];
    $ad = $_SESSION["isim"];
    $soyad = $_SESSION["soyisim"];
    $kitapid = $urunid;
    $hangiKitap = $cikti['yayin'] . " " . $cikti['baslik'];
    $teslimatTipi = $_POST["teslimat"];
    $adres = $_POST["adres"];
    $fiyat = $cikti["fiyat"];

    $tumtalepler = mysqli_query($connect, "SELECT * FROM $db_talepler WHERE phone1='$phone1' && hangiKitap='$hangiKitap' ");
    $talepcheck = mysqli_num_rows($tumtalepler);

    if ($phone1 == $phone2) {
        echo "<script>alert('Girdiğiniz numarayı zaten kayıt olurken de kullandınız. Lütfen farklı bir numara girin veya boş bırakın.')</script>";
    } else if ($adres == false and $teslimatTipi == "home") {
        echo "<script>alert('Lütfen adres bilgisi giriniz.')</script>";
    } else if ($talepcheck > 0) {
        echo "<script>alert('Talebiniz zaten alındı!')</script>";
    } else if (strlen($phone2) != 11 && $phone2 != '') {
        echo "<script>alert('İkincil telefon numarası hatalı!')</script>";
    } else if ($teslimatTipi == false) {
        echo "<script>alert('Teslimat tipi seçiniz.')</script>";
    } else {
        $talepekle = mysqli_query($connect, "INSERT INTO $db_talepler(phone1,phone2,ad,soyad,kitapid,hangiKitap,teslimatTipi,adres,fiyat) VALUES ('$phone1','$phone2','$ad','$soyad','$kitapid','$hangiKitap','$teslimatTipi','$adres','$fiyat')");
        header("Location:siparisalindi.php");
    }





}

?>