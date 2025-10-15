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

<?php
include("connection.php");

$email = $_SESSION['e-mail'];

$sorgu = $connect->query("SELECT * FROM $db_tablo WHERE email='$email' ");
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


        .profilbutonlar {
            color: rgb(32, 68, 90);
            background-color: rgba(0, 0, 0, 0);
        }

        .profilbutonlar:hover {
            color: rgba(255, 255, 255, 1);
            background-color: rgb(32, 68, 90);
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

            #profileformid {
                width: 100%;
            }

            #logoutbuttonid {
                width: 46%;
                margin-top: 20px;
                padding-top: 10px;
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
            #taleplertablosu{
                width: 100%;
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

            #profileformid {
                width: 75%;
                border-top-left-radius: 30px;
                border-top-right-radius: 30px;
            }

            #logoutbuttonid {
                padding-top: 10px;
                width: 75%;
                border-bottom-left-radius: 30px;
                border-bottom-right-radius: 30px;
                border-top-right-radius: 0;
                border-top-left-radius: 0;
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
            #taleplertablosu{
                width: 100%;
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

            #profileformid {
                width: 50%;
            }

            #logoutbuttonid {
                width: 50%;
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
            #taleplertablosu{
                width: 80%;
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
            #taleplertablosu{
                width: 70%;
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
            #taleplertablosu{
                width: 60%;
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

            <div style="display: flex; justify-content: center; margin-top: 120px;">
                <button
                    style="height: 40px; border-radius: 20px; margin-right: 12px; border: 3px solid rgb(32,68,90); background-color: rgb(32,68,90); color: white; font-weight: bold; transition: 0.4s;box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.5)"
                    class="profilbutonlar" id="profilbutonid" onclick="profilbutonu()">
                    Profil Bilgileri
                </button>
                <button
                    style="height: 40px; border-radius: 20px; margin-left: 12px; border: 3px solid rgb(32,68,90); font-weight: bold; transition: 0.4s;"
                    class="profilbutonlar" id="taleplerbutonid" onclick="taleplerbutonu()">
                    Gönderilen Talepler
                </button>
            </div>

            <div style="margin-top:30px; width:100%; z-index: 0;" id="profildivid">
                <div style="justify-content:center; display:flex; width:100%;">
                    <div style="background-color: #ddd; height: auto;" id="profileformid">
                        <div style="justify-content:center; display:flex; padding-top: 40px;">
                            <img src="<?php if ($cikti['gender'] == "woman") { ?> ./img/female.png <?php } else { ?> ./img/male.png <?php } ?>"
                                width="240px" height="240px">
                        </div>
                        <div style="justify-content: center; display: flex; padding-top: 16px">
                            <?php echo "<h4 style='font-family: Georgia, serif;'>" . $cikti['name'] . "</h4>"; ?>
                        </div>
                        <div style="justify-content: center; display: flex;">

                            <?php echo "<h4 style='font-family: Georgia, serif;'>" . $cikti['surname'] . "</h4>"; ?>


                        </div>

                        <div style="margin-top:40px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>E-posta</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <?php echo "<p style='font-size:19px;'>" . $cikti['email'] . "</p>"; ?>
                            </div>
                        </div>

                        <div style="margin-top:40px; padding-bottom:12px;">
                            <div style="display: flex; justify-content: center;">
                                <div>
                                    <h3>Telefon</h3>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <hr style="width: 50%; color: rgb(20, 20,20); ">
                            </div>
                            <div style="display: flex; justify-content: center;">
                                <?php echo "<p style='font-size:19px;'>" . $cikti['phone'] . "</p>"; ?>
                            </div>
                        </div>

                        <div
                            style="margin-top:30px; width: 100%; display:flex; justify-content: end;  padding-bottom:28px; padding-right: 20px;">
                            <div>

                                <a class="btn btn-light" href="./editprofile.php" role="button"
                                    style="background-color:#eee;"><img src="./img/edit.png" alt="" width="20px"
                                        height="20px" style="margin-right:8px;"> Profili Düzenle</a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <div style="display:flex; justify-content: center; width:100%; padding-bottom:120px;" id="cikisyapbutonid">
                <a class="btn btn-danger" href="./logout.php" role="button" id="logoutbuttonid"
                    style="height:60px; font-size:22px;">Çıkış Yap</a>
            </div>

            <div style="display: none; justify-content: center; margin-top: 60px; margin-left: 20px; margin-right: 20px;" id="uyaridivid">
                <div style="justify-content: center; display: flex;">
                    <p>UYARI: İptal et kısmındaki butona bastığınız anda talebiniz silinir!</p>
                </div>
                <div style="justify-content: center; display: flex;">
                    <p>Butona bir kere basmanız yeterlidir. Talep sayfa yenilenince otomatik olarak silinecektir.</p>
                </div>
            </div>

            
            <div style="display: none; justify-content: center;" id="taleplerdivid">

                <table class="table table-dark table-striped" id="taleplertablosu">
                    <thead>
                        <tr>
                            <th class="col-4" scope="col">Kitap</th>
                            <th class="col-4" scope="col">Adres</th>
                            <th class="col-2" scope="col">Fiyat</th>
                            <th class="col-2" scope="col">İptal Et</th>
                        </tr>
                    </thead>
                    <?php
                    include("connection.php");

                    $phone = $_SESSION["phone"];
                    $sorgu = $connect->query("SELECT * FROM $db_talepler WHERE phone1 = '$phone' ORDER BY id DESC ");

                    if ($sorgu->num_rows > 0) {

                        while ($cikti = $sorgu->fetch_assoc()) {
                            echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['hangikitap'] . "</td>
                                    <td style='padding: 7px; color: white; max-width: 800px;'>" . $cikti['adres'] . "</td>
                                    <td style='padding: 7px; color: white; max-width: 800px;'>" . $cikti['fiyat'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='' method='post'>
                                            <input type='submit' name='talepsilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                        }
                    }


                    ?>
                </table>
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




    <script>
        function profilbutonu() {
            document.getElementById('profildivid').style.display = 'block'; taleplerdivid
            document.getElementById('cikisyapbutonid').style.display = 'flex';

            document.getElementById('taleplerdivid').style.display = 'none';
            document.getElementById('uyaridivid').style.display = 'none';

            document.getElementById('profilbutonid').style.backgroundColor = 'rgb(32,68,90)';
            document.getElementById('profilbutonid').style.color = 'white';
            document.getElementById('taleplerbutonid').style.backgroundColor = '';
            document.getElementById('taleplerbutonid').style.color = '';
            document.getElementById('profilbutonid').style.boxShadow = '0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.50)';
            document.getElementById('taleplerbutonid').style.boxShadow = 'none';
        }

        function taleplerbutonu() {
            document.getElementById('profildivid').style.display = 'none';
            document.getElementById('cikisyapbutonid').style.display = 'none';

            document.getElementById('taleplerdivid').style.display = 'flex';
            document.getElementById('uyaridivid').style.display = 'block';

            document.getElementById('profilbutonid').style.backgroundColor = '';
            document.getElementById('profilbutonid').style.color = '';
            document.getElementById('taleplerbutonid').style.backgroundColor = 'rgb(32,68,90)';
            document.getElementById('taleplerbutonid').style.color = 'white';
            document.getElementById('taleplerbutonid').style.boxShadow = '0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.50)';
            document.getElementById('profilbutonid').style.boxShadow = 'none';
        }
    </script>













    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>


<?php
include("connection.php");

if (isset($_POST["talepsilmebutonu"])) {
    $hangitalep = $_POST["talepsilmebutonu"];

    $talepsil = mysqli_query( $connect, "DELETE FROM `talepler` WHERE id='$hangitalep'");

}
?>