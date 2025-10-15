<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "products";
?>

<!DOCTYPE html>
<html lang="tr">

<head>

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

                #endbarbasliklarid {
                    width: 95%;
                }

                #endbarid {
                    width: 100%;
                }

                .navbarhrler {
                    width: 40px;
                }

                #satinalbuttonid {
                    width: 36%;
                }

                #imgid {
                    width: auto;
                    height: 100%;
                }

                #div1id {
                    height: 200px;
                }

                #div2id {
                    height: 320px;

                    width: 50%;
                }
                
                .eksi20px{
                    margin-left: -20px;
                }

                #griddivid{
                    grid-template-columns: repeat(auto-fill, minmax(140px, 140px));
                    grid-gap: 25px;
                }
                #gridelementid{
                    width:140px;
                }
                #gridustelementid{
                    height:370px;
                }
                #gridaltelementid{
                    height:370px;
                }
                #gridinputid{
                    height:370px;
                    width:140px;
                }
                #fiyatyaziid{
                    font-size: 15px;
                }
                #yayinyaziid{
                    font-size: 15px;
                }
                #baslikyaziid{
                    font-size: 13px;
                    overflow-wrap: break-word;
                    max-width: 100px;
                    max-height: 80px;
                }
                #ucnoktaid{
                    opacity: 0;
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

                #endbarbasliklarid {
                    width: 88%;
                }

                #endbarid {
                    width: 85%;
                }

                .navbarhrler {
                    width: 40px;
                }

                #satinalbuttonid {
                    width: 30%;
                }

                #imgid {
                    width: auto;
                    height: 280px;
                }

                #div1id {
                    height: 280px;
                }

                #div2id {
                    height: 400px;
                    width: 50%;
                }

                #griddivid{
                    grid-template-columns: repeat(auto-fill, minmax(280px, 280px));
                    margin-left:35px;
                    margin-right:35px;
                    grid-gap: 55px;
                }
                #gridelementid{
                    width:280px;
                }
                #gridustelementid{
                    height:530px;
                }
                #gridaltelementid{
                    height:530px;
                }
                #gridinputid{
                    height:530px;
                    width:280px;
                }
                #baslikyaziid{
                    max-width: 243px;
                    white-space: nowrap;
                    text-overflow: ellipsis;
                }
                #ucnoktaid{
                    opacity:0;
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

                #satinalbuttonid {
                    width: 15%;
                }

                #imgid {
                    width: auto;
                    height: 100%;
                }

                #div1id {
                    height: 254px;
                }

                #div2id {
                    height: 374px;
                    width: 70%;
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

                #endbarbasliklarid {
                    width: 80%;
                }

                #endbarid {
                    width: 80%;
                }

                #satinalbuttonid {
                    width: 14%;
                }

                #imgid {
                    width: auto;
                    height: 280px;
                }

                #div1id {
                    height: 280px;
                }

                #div2id {
                    height: 400px;
                }
            }

            @media only screen and (min-width: 1550px) {
                #Anasayfadiv {
                    width: 72%;
                }

                #endbarbasliklarid {
                    width: 70%;
                }

                #endbarid {
                    width: 72%;
                }

                #satinalbuttonid {
                    width: 13%;
                }
            }

            @media only screen and (min-width: 1920px) {
                #Anasayfadiv {
                    width: 62%;
                }

                #endbarid {
                    width: 62%;
                }

                #satinalbuttonid {
                    width: 11%;
                }

                #imgid {
                    width: auto;
                    height: 320px;
                }

                #div1id {
                    height: 320px;
                }

                #div2id {
                    height: 440px;
                }
            }
        </style>
    </head>
</head>

<body>

    <!-- NAVBAR -->
    <?php
    include("./Partials/_navbar.php");
    ?>
    <div style="justify-content: center; display: flex; z-index: -2;">
        <div style="background-color: #eee; min-height: 100vh; height: auto;" id="Anasayfadiv">



            <!-- Ürünler -->
            




            <div
                style="display: grid; justify-content:center; margin-bottom:100px; margin-top:100px;" id="griddivid">
                
                <?php
                include("connection.php");


                $sorgu = $connect->query("SELECT * FROM $db_products ORDER BY id DESC ");



                if ($sorgu->num_rows > 0) {

                    while ($cikti = $sorgu->fetch_assoc()) {
                        echo "<div id='gridustelementid'>
                    <div style='position:absolute;'' id='gridelementid'>
                        <div
                            style='background-color:white; border-radius:10px; border: 1px solid; border-color: #bbb; ' id='gridaltelementid'>
                            <div>
                                <img src='./img/".$cikti['id']."/minifoto.jpg'
                                    style='height:auto; width: 100%; border-top-right-radius:10px; border-top-left-radius:10px;'>
                            </div>
                            <div
                                style='height:20px; width: 100%; background-image: linear-gradient(to right, purple , orangered);'>
                            </div>
                            <div style='margin-left: 10px; margin-top: 10px;'>
                                <h4 style='color: orangered; font-weight: bold;' id='fiyatyaziid'>".$cikti['fiyat']."</h4>
                            </div>
                            <div style='margin-left: 10px; margin-top: 6px;'>
                                <h5  id='yayinyaziid'>".$cikti['yayin']."</h5>
                            </div>
                            <div style='margin-left: 10px; margin-top: 6px;'>
                                <p style='overflow:hidden; position: absolute;' id='baslikyaziid'>
                                    ".$cikti['baslik']."
                                <p style='text-align:end; padding-right: 15px;' id='ucnoktaid'>...</p>
                                </p>
                            </div>

                        </div>

                    </div>
                    <form action='satinal.php' style='position:absolute; z-index: 0.5;' id='gridinputid' method='get'>
                        <input type='submit' style='width: 100%; height: 100%; opacity:0; z-index: 0.5;' value='".$cikti['id']."' name='urun'>
                    </form>
                </div>";
                    }
                }


                ?>




                


            </div>





        </div>
    </div>


    <!-- Anasayfa EndBar -->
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