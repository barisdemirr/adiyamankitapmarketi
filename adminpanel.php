<?php
ob_start(); //header çalışsın diye
session_start();
error_reporting(0);
$hangisayfa = "profile";
?>

<?php
include("connection.php");

$email = $_SESSION['e-mail'];

$sorgu = $connect->query("SELECT * FROM $db_tablo WHERE email='$email' ");
$cikti = $sorgu->fetch_assoc();

?>

<?php
if ($cikti['email'] != 'admin') {
    header("Location:./");
}
?>



<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" href="./img/icon2.png">
    <link rel="shortcut icon" type="image/png" href="./img/favicon2.png">
</head>

<body style="background-color:rgb(30,30,30);">



    <div>
        <button class="btn btn-lg btn-primary" onclick="kullanicisilbuton()">Kullanıcı Sil</button>
        <button class="btn btn-lg btn-primary" onclick="kitapeklebuton()">Kitap Ekle</button>
        <button class="btn btn-lg btn-primary" onclick="kitapsilbuton()">Kitap Sil</button>
        <button class="btn btn-lg btn-primary" onclick="duyurueklebuton()">Duyuru Ekle</button>
        <button class="btn btn-lg btn-primary" onclick="duyurusilbuton()">Duyuru Sil</button>
        <button class="btn btn-lg btn-primary" onclick="taleplerbuton()">Talepler</button>
    </div>



    <!-- DUYURU EKLE -->

    <div style='display:none; justify-content: center; width: 100%; margin-top:80px;' id="duyuruekleformid">
        <div style='width:50%;'>
            <form action='adminpanel.php' method='post'>
                <div class='mb-3'>
                    <label for='exampleInputEmail1' class='form-label' style='color:white;'>Başlık:</label>
                    <input type='text' class='form-control' name='duyurubaslik' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Duyuru:</label>
                    <input type='text' class='form-control' name='duyuru' autocomplete='off'>
                </div>
                <input class='btn btn-light' type='submit' value='Ekle' name='duyuruekle'>
            </form>
        </div>
    </div>


    <!-- KİTAP SİL -->

    <div style="display: none; justify-content: center;" id="kitaplartableid">
        <table>
            <tr>
                <td style="padding: 7px; color: white;">id</td>
                <td style="padding: 7px; color: white;">yayın</td>
                <td style="padding: 7px; color: white;">başlık</td>
                <td style="padding: 7px; color: white;">fiyat</td>
                <td style="padding: 7px; color: white;">silme</td>
            </tr>

            <?php
            include("connection.php");


            $sorgu = $connect->query("SELECT * FROM $db_products ORDER BY id DESC ");

            if ($sorgu->num_rows > 0) {

                while ($cikti = $sorgu->fetch_assoc()) {
                    echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['id'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['yayin'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['baslik'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['fiyat'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='adminpanel.php' method='post'>
                                            <input type='submit' name='kitapsilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                }
            }


            ?>

        </table>
    </div>


    <!-- DUYURU SİL -->


    <div style="display: none; justify-content: center;" id="duyurulartableid">
        <table>
            <tr>
                <td style="padding: 7px; color: white;">id</td>
                <td style="padding: 7px; color: white;">baslik</td>
                <td style="padding: 7px; color: white;">yazi</td>
            </tr>

            <?php
            include("connection.php");


            $sorgu = $connect->query("SELECT * FROM $db_duyurular ORDER BY id DESC ");

            if ($sorgu->num_rows > 0) {

                while ($cikti = $sorgu->fetch_assoc()) {
                    echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['id'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['baslik'] . "</td>
                                    <td style='padding: 7px; color: white; max-width: 800px;'>" . $cikti['yazi'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='adminpanel.php' method='post'>
                                            <input type='submit' name='duyurusilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                }
            }


            ?>

        </table>
    </div>




    <!-- KULLANICI SİL -->

    <div style="display: none; justify-content: center;" id="usertableid">
        <table>
            <tr>
                <td style="padding: 7px; color: white;">isim</td>
                <td style="padding: 7px; color: white;">soyisim</td>
                <td style="padding: 7px; color: white;">cinsiyet</td>
                <td style="padding: 7px; color: white;">telefon</td>
                <td style="padding: 7px; color: white;">mail</td>
                <td style="padding: 7px; color: white;">sifre</td>
                <td style="padding: 7px; color: white;">silme</td>
            </tr>

            <?php
            include("connection.php");


            $sorgu = $connect->query("SELECT * FROM $db_tablo WHERE id!='1' ORDER BY id DESC ");

            if ($sorgu->num_rows > 0) {

                while ($cikti = $sorgu->fetch_assoc()) {
                    echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['name'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['surname'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['gender'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['phone'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['email'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['password'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='adminpanel.php' method='post'>
                                            <input type='submit' name='kullanicisilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                }
            }


            ?>



        </table>
    </div>



    <!-- KİTAP EKLE -->

    <div style='display:none; justify-content: center; width: 100%; margin-top:80px;' id="kitapekleformid">
        <div style='width:50%;'>
            <form action='adminpanel.php' method='post'>
                <div class='mb-3'>
                    <label for='exampleInputEmail1' class='form-label' style='color:white;'>Yayın:</label>
                    <input type='text' class='form-control' name='yayin' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Başlık:</label>
                    <div style='margin-top: -10px; margin-bottom: 5px;'>
                        <small style='color: rgba(255,255,255,0.6);'>Buyuk kucuk harfe dikkat et</small>
                    </div>
                    <input type='text' class='form-control' name='baslik' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Açıklama:</label>
                    <input type='text' class='form-control' name='aciklama' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Kitap türü:</label>
                    <div style='margin-top: -10px; margin-bottom: 5px;'>
                        <small style='color: rgba(255,255,255,0.6);'>kucuk harflerle: ayt,tyt,12,11,10,9</small>
                    </div>
                    <input type='text' class='form-control' name='kitapturu' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Ders:</label>
                    <div style='margin-top: -10px; margin-bottom: 5px;'>
                        <small style='color: rgba(255,255,255,0.6);'>kucuk harflerle!</small>
                    </div>
                    <input type='text' class='form-control' name='ders' autocomplete='off'>
                </div>
                <div class='mb-3'>
                    <label for='exampleInputPassword1' class='form-label' style='color:white;'>Fiyat:</label>
                    <div style='margin-top: -10px; margin-bottom: 5px;'>
                        <small style='color: rgba(255,255,255,0.6);'>Sonuna TL yaz</small>
                    </div>
                    <input type='text' class='form-control' name='fiyat' autocomplete='off'>
                </div>
                <input class='btn btn-light' type='submit' value='Ekle' name='ekle'>
            </form>
        </div>
    </div>


    <!-- TALEPLER -->

    <div id="taleplerdivid" style="display: none;">
        <div style="display: flex; justify-content: center;">
            <div style="margin-top: 40px;">
                <button class="btn btn-light" onclick="tumtaleplerbuton()">Tüm Talepler</button>
                <button class="btn btn-light" onclick="talepsorgulabuton()">Sorgula</button>
            </div>
        </div>

        <div style="display: flex; justify-content: center; margin-top: 50px;" id="tumtaleplerdivid">
            <table>
                <tr>
                    <td style="padding: 7px; color: white;">talep id</td>
                    <td style="padding: 7px; color: white;">isim</td>
                    <td style="padding: 7px; color: white;">soyisim</td>
                    <td style="padding: 7px; color: white;">kitap id</td>
                    <td style="padding: 7px; color: white;">kitap</td>
                    <td style="padding: 7px; color: white;">1. numara</td>
                    <td style="padding: 7px; color: white;">2. numara</td>
                    <td style="padding: 7px; color: white;">teslimat tipi</td>
                    <td style="padding: 7px; color: white;">adres</td>
                    <td style="padding: 7px; color: white;">silme</td>
                </tr>

                <?php
                include("connection.php");


                $sorgu = $connect->query("SELECT * FROM $db_talepler ORDER BY id DESC ");

                if ($sorgu->num_rows > 0) {

                    while ($cikti = $sorgu->fetch_assoc()) {
                        echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['id'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['ad'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['soyad'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['kitapid'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['hangikitap'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['phone1'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['phone2'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['teslimatTipi'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['adres'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='adminpanel.php' method='post'>
                                            <input type='submit' name='talepsilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                    }
                }


                ?>



            </table>
        </div>

        <div id="talepsorgudivid" style="display: none;">
            <div style="display: flex; justify-content: center; margin-top: 50px;">
                <form action="" method="post">
                    <input type="text" name="talepidsorguinput">
                    <input type="submit" name="talepsorgusubmit">
                </form>
            </div>
            <div style="display: flex; justify-content: center; margin-top: 50px;" id="tumtaleplerdivid">
                <table>
                    <tr>
                        <td style="padding: 7px; color: white;">talep id</td>
                        <td style="padding: 7px; color: white;">isim</td>
                        <td style="padding: 7px; color: white;">soyisim</td>
                        <td style="padding: 7px; color: white;">kitap</td>
                        <td style="padding: 7px; color: white;">1. numara</td>
                        <td style="padding: 7px; color: white;">2. numara</td>
                        <td style="padding: 7px; color: white;">teslimat tipi</td>
                        <td style="padding: 7px; color: white;">adres</td>
                        <td style="padding: 7px; color: white;">silme</td>
                    </tr>

                    <?php
                    include("connection.php");


                    if (isset($_POST["talepsorgusubmit"])) {
                        $kitapid = $_POST["talepidsorguinput"];

                        $sorgu = $connect->query("SELECT * FROM $db_talepler WHERE kitapid ='$kitapid'");

                        if ($sorgu->num_rows > 0) {

                            while ($cikti = $sorgu->fetch_assoc()) {
                                echo "<tr>
                                    <td style='padding: 7px; color: white;'>" . $cikti['id'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['ad'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['soyad'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['hangikitap'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['phone1'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['phone2'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['teslimatTipi'] . "</td>
                                    <td style='padding: 7px; color: white;'>" . $cikti['adres'] . "</td>
                                    <td style='padding: 7px; color: white;'>
                                        <form action='adminpanel.php' method='post'>
                                            <input type='submit' name='talepsilmebutonu' value='" . $cikti['id'] . "'>
                                        </form>
                                    </td>
                            </tr>";
                            }
                        }

                    }





                    ?>



                </table>
            </div>
        </div>

    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>


<script>
    function kullanicisilbuton() {
        document.getElementById('usertableid').style.display = 'flex';
        document.getElementById('kitapekleformid').style.display = 'none';
        document.getElementById('kitaplarformid').style.display = 'none';
        document.getElementById('duyuruekleformid').style.display = 'none';
        document.getElementById('duyurulartableid').style.display = 'none';
        document.getElementById('taleplerdivid').style.display = 'none';
    }
    function kitapeklebuton() {
        document.getElementById('kitapekleformid').style.display = 'flex';
        document.getElementById('kitaplartableid').style.display = 'none';
        document.getElementById('usertableid').style.display = 'none';
        document.getElementById('duyuruekleformid').style.display = 'none';
        document.getElementById('duyurulartableid').style.display = 'none';
        document.getElementById('taleplerdivid').style.display = 'none';
    }
    function kitapsilbuton() {
        document.getElementById('kitaplartableid').style.display = 'flex';
        document.getElementById('duyuruekleformid').style.display = 'none';
        document.getElementById('kitapekleformid').style.display = 'none';
        document.getElementById('usertableid').style.display = 'none';
        document.getElementById('duyurulartableid').style.display = 'none';
        document.getElementById('taleplerdivid').style.display = 'none';
    }
    function duyurueklebuton() {
        document.getElementById('duyuruekleformid').style.display = 'flex';
        document.getElementById('kitapekleformid').style.display = 'none';
        document.getElementById('kitaplartableid').style.display = 'none';
        document.getElementById('usertableid').style.display = 'none';
        document.getElementById('duyurulartableid').style.display = 'none';
        document.getElementById('taleplerdivid').style.display = 'none';
    }
    function duyurusilbuton() {
        document.getElementById('duyurulartableid').style.display = 'flex';
        document.getElementById('duyuruekleformid').style.display = 'none';
        document.getElementById('kitapekleformid').style.display = 'none';
        document.getElementById('kitaplartableid').style.display = 'none';
        document.getElementById('usertableid').style.display = 'none';
        document.getElementById('taleplerdivid').style.display = 'none';
    }
    function taleplerbuton() {
        document.getElementById('taleplerdivid').style.display = 'block';
        document.getElementById('duyurulartableid').style.display = 'none';
        document.getElementById('duyuruekleformid').style.display = 'none';
        document.getElementById('kitapekleformid').style.display = 'none';
        document.getElementById('kitaplartableid').style.display = 'none';
        document.getElementById('usertableid').style.display = 'none';
    }



    function tumtaleplerbuton() {
        document.getElementById('tumtaleplerdivid').style.display = 'flex';
        document.getElementById('talepsorgudivid').style.display = 'none';
    }
    function talepsorgulabuton() {
        document.getElementById('tumtaleplerdivid').style.display = 'none';
        document.getElementById('talepsorgudivid').style.display = 'block';
    }
</script>




<?php
include("connection.php");

if (isset($_POST["ekle"])) {






    $yayin = $_POST["yayin"];
    $baslik = $_POST["baslik"];
    $aciklama = $_POST["aciklama"];
    $kitapturu = $_POST["kitapturu"];
    $ders = $_POST["ders"];
    $fiyat = $_POST["fiyat"];

    $kitapcheckresult = mysqli_query($connect, "SELECT * FROM $db_products WHERE yayin='$yayin' && baslik='$baslik' && aciklama='$aciklama' LIMIT 1");

    if ($yayin == "" and $baslik == "" and $aciklama == "" and $fiyat == "") {
        echo "<script>alert('yanlislik var canim')</script>";
    } else if (mysqli_fetch_row($kitapcheckresult)) {
        echo "<script>alert('zaten ekledin')</script>";
    } else {
        $urunekle = mysqli_query($connect, "INSERT INTO $db_products(yayin,baslik,aciklama,kitapturu,ders,fiyat) VALUES ('$yayin','$baslik','$aciklama','$kitapturu','$ders','$fiyat')");
    }






}



if (isset($_POST["kullanicisilmebutonu"])) {
    $hangikullanici = $_POST["kullanicisilmebutonu"];

    $sil = mysqli_query($connect, "DELETE FROM `users` WHERE id='$hangikullanici'");
}


if (isset($_POST["kitapsilmebutonu"])) {
    $hangikitap = $_POST["kitapsilmebutonu"];

    $kitapsil = mysqli_query($connect, "DELETE FROM `products` WHERE id='$hangikitap'");
}


if (isset($_POST["duyurusilmebutonu"])) {
    $hangiduyuru = $_POST["duyurusilmebutonu"];

    $duyurusil = mysqli_query($connect, "DELETE FROM `duyurular` WHERE id='$hangiduyuru'");
}

if (isset($_POST["talepsilmebutonu"])) {
    $hangitalep = $_POST["talepsilmebutonu"];

    $talepsil = mysqli_query($connect, "DELETE FROM `talepler` WHERE id='$hangitalep'");
}



if (isset($_POST["duyuruekle"])) {
    $dbaslik = $_POST["duyurubaslik"];
    $duyuru = $_POST["duyuru"];

    $duyurucheckresult = mysqli_query($connect, "SELECT * FROM $db_duyurular WHERE baslik='$dbaslik' && yazi='$duyuru' LIMIT 1");

    if ($dbaslik == "" and $yazi == "") {
        echo "<script>alert('yanlislik var canim')</script>";
    } else if (mysqli_fetch_row($duyurucheckresult)) {
        echo "<script>alert('zaten ekledin')</script>";
    } else {
        $duyuruekle = mysqli_query($connect, "INSERT INTO $db_duyurular(baslik,yazi) VALUES ('$dbaslik','$duyuru')");
    }

}

?>