<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "anasayfa";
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


        #anasayfagirisbutonu {
            background-color: rgb(243, 104, 39);
        }

        #anasayfagirisbutonu:hover {
            background-color: #ba5120;
        }

        .anasayfabutonlar {
            color: rgb(32, 68, 90);
            background-color: rgba(0, 0, 0, 0);
        }

        .anasayfabutonlar:hover {
            color: rgba(255, 255, 255, 1);
            background-color: rgb(32, 68, 90);
        }


        .dropdown-item {
            color: rgba(255,255,255,0.6);
            background-color: rgb(32, 68, 90);
        }
        .dropdown-item:hover {
            background-color: rgb(18,40,53);
            color: white;
        }
        


        @keyframes resimbuyukkucuk {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
            }

            100% {
                transform: scale(1);
            }
        }
        @keyframes yazibuyukkucuk {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(0.76923);
            }

            100% {
                transform: scale(1);
            }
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

            .navbarhrler {
                width: 40px;
            }

            #misyonumuztextid {
                line-height: 24px;
                font-size: 17px;
                margin-left: 40px; 
                margin-right: 40px;
            }
            #misyonumuzbaslikid{
                margin-left: 40px;
                font-size: 38px;
            }

            #anasayfaresimlidiv {
                
                <?php
                    if ($_SESSION['e-mail']) {
                        echo "height: 322px;
                        background-size: auto 322px;";
                    } else {
                        echo "height: 400px;
                        background-size: auto 400px;";
                    }
                ?> 
            }

            #adiyamankitapmarketibaslikid {
                font-size: 48px;
                padding-top: 25px;
                padding-left: 20px;
            }

            #dahafazlasiicingirisdivid {
                margin-left: 20px;
                margin-top: 20px;
            }

            #kitaplarresimid {
                margin-top: 24px;
                background-size: 240px 90px;
                height: 150px;
                animation-name: resimbuyukkucuk;
                animation-duration: 6s;
                animation-iteration-count: infinite;
            }

            #urunleregozatdivid {
                margin-top: 88px;
                animation-name: yazibuyukkucuk;
                animation-duration: 6s;
                animation-iteration-count: infinite;
            }

            #urunleregozatyaziid {
                font-size: 17px;
            }

            #duyurubaslikid {
                font-size: 20px;
            }

            #duyurutextid {
                font-size: 15px;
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

            #endbarbasliklarid {
                width: 88%;
            }

            #endbarid {
                width: 85%;
            }

            .navbarhrler {
                width: 40px;
            }

            #misyonumuztextid {
                line-height: 28px;
                font-size: 19px;
                margin-left: 40px; 
                margin-right: 40px;
            }
            #misyonumuzbaslikid{
                margin-left: 40px;
                font-size: 50px;
            }

            #anasayfaresimlidiv {
                
                <?php
                    if ($_SESSION['e-mail']) {
                        echo "height: 412px;
                        background-size: auto 412px;";
                    } else {
                        echo "height: 500px;
                        background-size: auto 500px;";
                    }
                ?> 

            }

            #adiyamankitapmarketibaslikid {
                font-size: 60px;
                padding-top: 30px;
                padding-left: 60px;
            }

            #dahafazlasiicingirisdivid {
                margin-left: 60px;
                margin-top: 30px;
            }

            #kitaplarresimid {
                margin-top: 30px;
                background-size: 320px 120px;
                height: 200px;
            }

            #urunleregozatdivid {
                margin-top: 120px;
                
            }

            #urunleregozatyaziid {
                font-size: 28px;
            }

            #kitaplarresimid:hover {
                transform: scale(1.3);
                transition: 0.4s;
                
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

            #misyonumuztextid {
                line-height: 35px;
                font-size: 21px;
            }

            #anasayfaresimlidiv {
                
                <?php
                    if ($_SESSION['e-mail']) {
                        echo "height: 502px;
                        background-size: auto 502px;";
                    } else {
                        echo "height: 600px;
                        background-size: auto 600px;";
                    }
                ?> 
            }

            #adiyamankitapmarketibaslikid {
                font-size: 80px;
                padding-top: 40px;
                padding-left: 60px;
            }

            #dahafazlasiicingirisdivid {
                margin-left: 60px;
                margin-top: 40px;
            }

            #kitaplarresimid {
                margin-top: 62px;
                background-size: 400px 150px;
                height: 200px;
            }

            #urunleregozatdivid {
                margin-top: 100px;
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

            #endbarbasliklarid {
                width: 80%;
            }

            #endbarid {
                width: 80%;
            }

            #anasayfaresimlidiv {
                
                <?php
                    if ($_SESSION['e-mail']) {
                        echo "height: 692px;
                        background-size: auto 692px;";
                    } else {
                        echo "height: 800px;
                        background-size: auto 800px;";
                    }
                ?>  
            }

            #adiyamankitapmarketibaslikid {
                font-size: 100px;
                padding-top: 90px;
                padding-left: 90px;
            }

            #dahafazlasiicingirisdivid {
                margin-left: 90px;
                margin-top: 50px;
            }

            #kitaplarresimid {
                margin-top: 54px;
                background-size: auto auto;
                height: 300px;
            }

            #urunleregozatdivid {
                margin-top: 200px;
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
            #misyonumuztextid{
                margin-left: 0x; 
                margin-right: 0px;
                width: 80%;
            }
            #misyonumuzbaslikid{
                margin-left: 0px;
                width: 80%;
            }
            #misyonbaslikustid{
                display: flex; 
                justify-content: center;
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

            <div style="height: 75px; width: 100%; background-color:rgb(26,26,26);"></div>
            <div style="background-image: url('./img/anasayfadiv.png');  background-color:rgb(26,26,26); background-position: center center;background-repeat: no-repeat; width: 100%;"
                id="anasayfaresimlidiv">
                <h1 style="font-family: Noto Sans, sans-serif; font-weight: bold; color: white"
                    id="adiyamankitapmarketibaslikid">
                    Adıyaman<br>Kitap Marketi</h1>
                <div id="dahafazlasiicingirisdivid" >
                    <p style="color: white; position: absolute;">Daha fazlası için</p>
                    <a href="./signin.php" class="btn btn-light"
                        style="border-radius: 20px; margin-top: 30px; width: 112.58px;  border: none; color: white; font-weight: bold;"
                        id="anasayfagirisbutonu">Giriş Yap</a>
                </div>

                

                <a href="./products.php" style="text-decoration: none;" id="anasayfakitaplar">
                    <div style="display:flex; justify-content: center; overflow: hidden;">
                        <div style="width: 600px; background-image: url('./img/kitaplar.png'); background-repeat: no-repeat; background-position: center bottom;"
                            id="kitaplarresimid"  onmouseenter="mousegeldikitaplar()" onmouseleave="mousegittikitaplar()">
                            <div style=" display: flex; justify-content: center; transition: 0.4s;" id="urunleregozatdivid">
                                <p style="color: white; font-weight: bold; background-color: rgba(0,0,0,0.45);text-shadow: 0 0 10px black; border: 2px solid; border-color: black; border-radius: 20px; padding-left:10px;padding-right:10px;user-select: none;"
                                    id="urunleregozatyaziid">
                                    Ürünlere Göz At</p>
                            </div>
                        </div>

                    </div>
                </a>


            </div>

            <div style="display: flex; justify-content: center; margin-top: 90px;">
                <button
                    style="width: 140px; height: 40px; border-radius: 20px; margin-right: 12px; border: 3px solid rgb(32,68,90); background-color: rgb(32,68,90); color: white; font-weight: bold; transition: 0.4s;box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.4)"
                    class="anasayfabutonlar" id="galeributonid" onclick="galeributonu()">
                    GALERİ
                </button>
                <button
                    style="width: 140px; height: 40px; border-radius: 20px; margin-left: 12px; border: 3px solid rgb(32,68,90); font-weight: bold; transition: 0.4s;"
                    class="anasayfabutonlar" id="duyurubutonid" onclick="duyurubutonu()">
                    DUYURULAR
                </button>
            </div>
            <!-- Anasayfa resimler -->
            <div style="width: 100%; display: flex; justify-content: center;" id="anasayfaresimustdivid">
                <div style="background-color: black; height: auto; margin-top: 30px;" id="anasayfaresimid">
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel"
                        id="anasayfaresimaltdivid">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="img/ornekresim.png" class="d-block w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="img/ornekresim.png" class="d-block w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="img/ornekresim.png" class="d-block w-100">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Anasayfa duyurular -->
            <div style=" display: none;" id='duyurulardivid'>


                <?php
                include("connection.php");


                $duyurular = $connect->query("SELECT * FROM $db_duyurular ORDER BY id DESC ");


                $a = 0;

                if ($duyurular->num_rows > 0) {

                    while ($duyurucek = $duyurular->fetch_assoc() and $a < 3) {
                        echo "<div style='margin-top: 30px; width: 100%; display: flex; justify-content: center;'>
                    <div style='width: 80%; background-color: rgb(32, 68, 90); border-radius: 10px;'>
                        <div style='padding-top: 20px; padding-left: 40px;'>
                            <h2 style='color: white;' id='duyurubaslikid'>".$duyurucek['baslik']."</h2>
                        </div>
                        <div style='padding-left: 40px; padding-right: 40px;'>
                            <hr style='color: #fff;height:2px'>
                        </div>
                        <div>
                            <h5 style='padding-left: 40px; padding-right: 40px; padding-bottom: 20px; color: rgba(255,255,255,0.7);'
                                id='duyurutextid'>".$duyurucek['yazi']."
                            </h5>
                        </div>
                    </div>
                </div>";
                        $a = $a + 1;
                    }
                } else {
                    echo "";

                }
                ?>


                




            </div>



            <!-- Anasayfa Misyonumuz -->
            <div style="height: auto; width: 100%; background-color: #ccc; margin-top: 140px; margin-bottom: 90px;">
                <div style="padding-top: 50px; padding-bottom: 20px;">
                    <div  id="misyonbaslikustid">
                        <h1 style="color: black; font-family: Sofia; font-weight: bold; " id="misyonumuzbaslikid">
                            Misyonumuz</h1>
                    </div>
                    <div style="display: flex; justify-content: center; margin-top: 20px;">
                        <hr style="width: 100%; color: black;">
                    </div>
                    <div style="display: flex; justify-content: center;">
                        <h4 style="color: rgb(40, 40, 40); font-style: italic;"
                            id="misyonumuztextid">
                            Bugün hava çok güzel ve güneşli. TÖMER’in öğrencileri
                            Çubuk Barajı’na pikniğe gidiyorlar. Okuldan bir otobüse biniyorlar.
                            Pikniğe 30 öğrenci ve 8 öğretmen gidiyor. Orada yemek için
                            meyveler, peynir, ekmek ve salam alıyorlar. Bir öğrencinin teybi
                            ve güzel kasetleri var. Bazı öğrencilerin de topları var. Otobüs saat
                            11’de kalkıyor ve 20 dakikada Baraja gidiyor. Orada tahta masalar ve
                            sıralar var. Öğrenciler ve öğretmenler masalarda oturuyorlar, yemek
                            yiyorlar, müzik dinliyorlar ve konuşuyorlar. Biraz da çalışıyorlar,
                            çünkü yarın onların Türkçe sınavları var. Onlar çok çalışıyorlar,
                            çünkü çabuk Türkçe öğrenmek istiyorlar.</h4>
                    </div>
                    <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                        <hr style="width: 100%; color: black;">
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





    
    <?php
                        if ($_SESSION["e-mail"] != false) {
                            echo "<script>
                                    document.getElementById('dahafazlasiicingirisdivid').style.display = 'none';
                            </script>";
                        } else {
                            echo "<script>
                                    document.getElementById('dahafazlasiicingirisdivid').style.display = 'block';
                            </script>";
                        }

                ?>








    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>


<?php

include("connection.php");

?>




<script>
    function duyurubutonu() {
        document.getElementById('anasayfaresimustdivid').style.display = 'none';
        document.getElementById('duyurulardivid').style.display = 'block';
        document.getElementById('duyurubutonid').style.color = 'rgba(255, 255, 255, 1)';
        document.getElementById('duyurubutonid').style.backgroundColor = 'rgb(32, 68, 90)';
        document.getElementById('galeributonid').style.color = '';
        document.getElementById('galeributonid').style.backgroundColor = '';
        document.getElementById('duyurubutonid').style.boxShadow = '0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.4)';
        document.getElementById('galeributonid').style.boxShadow = 'none';
    }

    function galeributonu() {
        document.getElementById('anasayfaresimustdivid').style.display = 'flex';
        document.getElementById('duyurulardivid').style.display = 'none';
        document.getElementById('galeributonid').style.color = 'rgba(255, 255, 255, 1)';
        document.getElementById('galeributonid').style.backgroundColor = 'rgb(32, 68, 90)';
        document.getElementById('duyurubutonid').style.color = '';
        document.getElementById('duyurubutonid').style.backgroundColor = '';
        document.getElementById('galeributonid').style.boxShadow = '0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.4)';
        document.getElementById('duyurubutonid').style.boxShadow = 'none';
    }
</script>


<script>
    function mousegeldikitaplar(){
        document.getElementById('urunleregozatdivid').style.transform = 'scale(0.76923)';
    }
    function mousegittikitaplar(){
        document.getElementById('urunleregozatdivid').style.transform = 'scale(1)';
    }
</script>

