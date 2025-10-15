<div style="position: fixed; width: 100%; height: 80px; top: 0; z-index: 2; transition: 0.4s;" id="navbar">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgb(32,68,90); transition: 0.4s;"
        id="navbar">
        <div class="container-fluid">
            <a class="navbar-brand"><img src="./img/navbarlogo.png" style="width: auto; height: 50px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mt-2 mb-lg-0"
                    style="display: flex; justify-content: center; width: 100%;">
                    <li class="nav-item" id="navitem1" <?php if ($hangisayfa != "anasayfa") { ?>onmouseenter="mousegeldi1()" onmouseleave="mousegitti1()" <?php } ?>>
                        <a class="nav-link" href="./"
                            style="height: 20px; <?php if ($hangisayfa == "anasayfa") { ?> font-weight: bold; color: white;<?php } ?>">Anasayfa</a>
                        <div class="navbarhrdivler">
                            <hr style="<?php if ($hangisayfa == "anasayfa") { ?>color: #fff;<?php } else { ?>color: rgb(32,68,90);<?php } ?>"
                                id="navitem1hr" class="navbarhrler">
                        </div>
                    </li>
                    <li class="nav-item" id="navitem2" <?php if ($hangisayfa != "products") { ?>onmouseenter="mousegeldi2()" onmouseleave="mousegitti2()" <?php } ?>>
                        <a class="nav-link" href="./products.php"
                            style="height: 20px; <?php if ($hangisayfa == "products") { ?> font-weight: bold; color: white;<?php } ?>">Tüm
                            Ürünler</a>
                        <div class="navbarhrdivler">
                            <hr style="<?php if ($hangisayfa == "products") { ?>color: #fff;<?php } else { ?>color: rgb(32,68,90);<?php } ?>"
                                id="navitem2hr" class="navbarhrler">
                        </div>
                    </li>
                    <li class="nav-item dropdown" >
                        <a class="btn btn-secondary dropdown-toggle"
                            style="background-color: rgba(0,0,0,0); border: none; height: 20px;<?php if ($hangisayfa == "categories") { ?> font-weight: bold; color: white;<?php } else { ?>color: rgba(255,255,255,0.6);<?php } ?>"
                            type="button" id="dropdownMenuClickableInside" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside" aria-expanded="false">
                            Kategoriler
                        </a>
                        <div class="navbarhrdivler" style="height: 5px;">
                            <hr
                                style="<?php if ($hangisayfa == "categories") { ?>color: rgba(0,0,0,0);<?php } else { ?>color: rgba(0,0,0,0);<?php } ?>">
                        </div>
                        <ul style="background-color: rgb(32,68,90);z-index: 6;" class="dropdown-menu"
                            aria-labelledby="navbarDropdown" >
                            <li>
                                <div style="display: flex;">

                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">AYT</h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown1()"
                                            onmouseleave="mousegittidropdown1()" name="filter" value="AYT"
                                            style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon1()" id="navbaracmabuton1"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar1"
                                    onmouseenter="mousegeldidropdown1()" onmouseleave="mousegittidropdown1()">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get" style="">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none;opacity: 0;"
                                                type="submit" name="filter" value="ayt-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none;opacity: 0;"
                                                type="submit"  name="filter" value="ayt-fizik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none;opacity: 0;"
                                                type="submit"  name="filter" value="ayt-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none;opacity: 0;"
                                                type="submit"  name="filter" value="ayt-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <div style="display: flex;">
                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">TYT</h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown2()"
                                            onmouseleave="mousegittidropdown2()" name="filter" value="TYT" style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon2()" id="navbaracmabuton2"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar2"
                                    onmouseenter="mousegeldidropdown2()" onmouseleave="mousegittidropdown2()"
                                    style="display: none;">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get" style="">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="tyt-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="tyt-fizik">
                                        </form>
                                    </li>
                                    <li class="aytli">
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="tyt-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="tyt-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <div style="display: flex;">
                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">12. Sınıf
                                            </h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown3()"
                                            onmouseleave="mousegittidropdown3()" name="filter" value="12" style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon3()" id="navbaracmabuton3"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar3"
                                    onmouseenter="mousegeldidropdown3()" onmouseleave="mousegittidropdown3()"
                                    style="display: none;">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="12-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="12-fizik">
                                        </form>
                                    </li>
                                    <li class="aytli">
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="12-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="12-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <div style="display: flex;">
                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">11. Sınıf
                                            </h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown4()"
                                            onmouseleave="mousegittidropdown4()" name="filter" value="11" style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon4()" id="navbaracmabuton4"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar4"
                                    onmouseenter="mousegeldidropdown4()" onmouseleave="mousegittidropdown4()"
                                    style="display: none;">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="11-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="11-fizik">
                                        </form>
                                    </li>
                                    <li class="aytli">
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="11-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="11-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <div style="display: flex;">
                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">10. Sınıf
                                            </h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown5()"
                                            onmouseleave="mousegittidropdown5()" name="filter" value="10" style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon5()" id="navbaracmabuton5"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar5"
                                    onmouseenter="mousegeldidropdown5()" onmouseleave="mousegittidropdown5()"
                                    style="display: none;">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="10-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="10-fizik">
                                        </form>
                                    </li>
                                    <li class="aytli">
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="10-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="10-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <div style="display: flex;">
                                    <form action="./categories.php" method="get" style="width: 100%;">
                                        <div style="position:absolute; z-index: 0;">
                                            <h6 style="padding-top: 3px; padding-left: 10px; color: white;">9. Sınıf
                                            </h6>
                                        </div>
                                        <input type="submit" class="dropdown-item" onmouseenter="mousegeldidropdown6()"
                                            onmouseleave="mousegittidropdown6()" name="filter" value="9" style="opacity: 0;">
                                    </form>
                                    <div class="navbaracmabutondiv" style="width: 40%;justify-content: end;">
                                        <button onclick="kategoributon6()" id="navbaracmabuton6"
                                            style="background-color: rgba(0,0,0,0); color: white; width: 100%; border: none; text-align: end; padding-right:40px;">v</button>
                                    </div>
                                </div>
                                <ul style="list-style: none; display: none;" id="kategoribasliklar6"
                                    onmouseenter="mousegeldidropdown6()" onmouseleave="mousegittidropdown6()"
                                    style="display: none;">
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Matematik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="9-matematik">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Fizik</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="9-fizik">
                                        </form>
                                    </li>
                                    <li class="aytli">
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Kimya</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="9-kimya">
                                        </form>
                                    </li>
                                    <li>
                                        <form style="width: 100%;" action="./categories.php" method="get">
                                            <div style="position:absolute; z-index: 0;">
                                                <p style="padding-top: 3px; padding-left: 10px; color: white;">Biyoloji</p>
                                            </div>
                                            <input
                                                style="width: 100%; text-align:start;background-color: rgb(32,68,90); color: rgba(255,255,255,0.6); border: none; opacity: 0;"
                                                type="submit" name="filter" value="9-biyoloji">
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>

                    </li>
                    <li class="nav-item" id="navitem3" <?php if ($hangisayfa != "contactus") { ?>onmouseenter="mousegeldi3()" onmouseleave="mousegitti3()" <?php } ?>>
                        <a class="nav-link" href="./contactus.php"
                            style="height: 20px; <?php if ($hangisayfa == "contactus") { ?> font-weight: bold; color: white;<?php } ?>">Bize
                            Ulaşın</a>
                        <div class="navbarhrdivler">
                            <hr style="<?php if ($hangisayfa == "contactus") { ?>color: #fff;<?php } else { ?>color: rgb(32,68,90);<?php } ?>"
                                id="navitem3hr" class="navbarhrler">
                        </div>
                    </li>

                </ul>


                <?php
                if ($_SESSION["e-mail"] == false) {
                    ?>
                    <a href="./signup.php"
                        style="<?php if ($hangisayfa == "signup") { ?>color: #fff; font-weight: bold;<?php } else { ?>color: #dfdfdfff;<?php } ?> text-decoration:none; white-space: nowrap; padding-right: 20px;">Üye
                        Ol</a>
                    <a href="./signin.php" role="button" style=" white-space: nowrap; margin-right: 10px;"
                        onmouseenter="mousegeldisignin()" onmouseleave="mousegittisignin()" id="signinbutton">Giriş Yap</a>
                    <?php
                } else {
                    ?>

                    <?php
                    if ($hangisayfa == "profile") {
                        ?>
                        <div style="padding-right: 15px">
                            <a href="./profile.php"><img src="./img/userprofileactive.png" width="50px" height="50px"></a>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div style="padding-right: 15px">
                            <a href="./profile.php"><img src="./img/userprofilepassive.png" width="50px" height="50px"></a>
                        </div>
                        <?php
                    }
                    ?>


                    <?php
                }
                ?>

            </div>
        </div>
    </nav>
</div>


<script>
    function mousegeldi1() {
        document.getElementById("navitem1hr").style.color = "#fff";
    }
    function mousegitti1() {
        document.getElementById("navitem1hr").style.color = "rgb(32,68,90)";
    }

    function mousegeldi2() {
        document.getElementById("navitem2hr").style.color = "#fff";
    }
    function mousegitti2() {
        document.getElementById("navitem2hr").style.color = "rgb(32,68,90)";
    }

    function mousegeldi3() {
        document.getElementById("navitem3hr").style.color = "#fff";
    }
    function mousegitti3() {
        document.getElementById("navitem3hr").style.color = "rgb(32,68,90)";
    }



    function mousegeldidropdown1() {
        document.getElementById("kategoribasliklar1").style.display = "block";
    }
    function mousegittidropdown1() {
        document.getElementById("kategoribasliklar1").style.display = "none";
    }

    function mousegeldidropdown2() {
        document.getElementById("kategoribasliklar2").style.display = "block";
    }
    function mousegittidropdown2() {
        document.getElementById("kategoribasliklar2").style.display = "none";
    }

    function mousegeldidropdown3() {
        document.getElementById("kategoribasliklar3").style.display = "block";
    }
    function mousegittidropdown3() {
        document.getElementById("kategoribasliklar3").style.display = "none";
    }

    function mousegeldidropdown4() {
        document.getElementById("kategoribasliklar4").style.display = "block";
    }
    function mousegittidropdown4() {
        document.getElementById("kategoribasliklar4").style.display = "none";
    }

    function mousegeldidropdown5() {
        document.getElementById("kategoribasliklar5").style.display = "block";
    }
    function mousegittidropdown5() {
        document.getElementById("kategoribasliklar5").style.display = "none";
    }

    function mousegeldidropdown6() {
        document.getElementById("kategoribasliklar6").style.display = "block";
    }
    function mousegittidropdown6() {
        document.getElementById("kategoribasliklar6").style.display = "none";
    }



    function kategoributon1() {
        var a = document.getElementById("kategoribasliklar1")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton1").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton1").innerText = "v";
        }
    }

    function kategoributon2() {
        var a = document.getElementById("kategoribasliklar2")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton2").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton2").innerText = "v";
        }
    }

    function kategoributon3() {
        var a = document.getElementById("kategoribasliklar3")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton3").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton3").innerText = "v";
        }
    }

    function kategoributon4() {
        var a = document.getElementById("kategoribasliklar4")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton4").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton4").innerText = "v";
        }
    }

    function kategoributon5() {
        var a = document.getElementById("kategoribasliklar5")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton5").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton5").innerText = "v";
        }
    }

    function kategoributon6() {
        var a = document.getElementById("kategoribasliklar6")
        if (a.style.display == 'none') {
            a.style.display = "block";
            document.getElementById("navbaracmabuton6").innerText = "^";
        } else {
            a.style.display = "none";
            document.getElementById("navbaracmabuton6").innerText = "v";
        }
    }


</script>


<?php
if ($hangisayfa == "signin") {
    echo "<script>document.getElementById('signinbutton').className = 'btn btn-light';</script>";
} else {
    echo "<script>document.getElementById('signinbutton').className = 'btn';
        document.getElementById('signinbutton').style.backgroundColor = 'rgb(243,104,39)';
        document.getElementById('signinbutton').style.color = 'white';
        function mousegeldisignin(){
        document.getElementById('signinbutton').style.backgroundColor = '#ba5120';
    }   
        function mousegittisignin(){
        document.getElementById('signinbutton').style.backgroundColor = 'rgb(243,104,39)';
    }
        </script>";
}
?>