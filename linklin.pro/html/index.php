<script>
    function anasayfa(){
        window.location.href="https://linklin.pro"
    }</script>


<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LİNKİ GÖR</title>
        <link rel="stylesheet" href="style.css">
         <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-Q1DBHJGPJK"></script>
            <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-Q1DBHJGPJK');
            </script>
    </head>
    <body>
        <table>
        <tr id=header>
            <!-- header kısmımız burada  iletişim hattı, destek , açıklamamız vb yerlere iletilecek linkler bulunur -->
            <header>
                <div>
                <span id="siteismi" onclick="anasayfa()">LINKLIN</span>
                <span id="destek"><a href="destek">Destek</a></span>

                </div>
        </header>
        </tr>

        <tr id="main">
            <!-- main kısmımız burada -->
            <main>
                <div id="awn-z10236442"></div>
                <div id="metin"><p>Link kısaltmak artık çok kolay <br>uzun linkleri hemen kısaltın ve akılda tutulabilecek hale getirin</p></div>
                <div id="form1">
                <div id="bir">
                <!-- link alma kısmın oluşturalım -->
                <h2>KOLAYCA URL KISALTIN</h1>
                <form action="index.php" method="POST">
                    <input type="url" name="url" id="url"><br>
                    <input type="submit" id="urlsubmit" value="KISALT">
                </form>
                </div>
                <div id="linkgoster">
                <p>Linkiniz :</p> 
                <div id="showlink" style="color:white; text-align:center;font-weight:bolder; font-size:25px;"></div><br>
                <div id="showlinken" style="color:white; text-align:center;font-weight:bolder; font-size:25px;"></div>
                <div style="clear: both;"></div>
            </div>
            </div>     
            </main>
        </tr>
        <tr id="footer">
        <!-- şimdi en alt kısıma geçiyoruz -->
            <footer>
                <div id="footer">
                    <p id="yazi">© Sitem 2024 - 2025, Tüm hakları saklıdır.</p>
                    <div id="linkler">
                        <a id="fdestek" href="destek">Destek</a>
                        <a id="fsart" href="sart">Kullanım Koşulları</a>
                        <a id="fsikayet" href="sikayet">Şikayet Bildirimi</a>
                    </div>

                </div>
            </footer>
        </tr>
        </table>
    </body>
    <?php
                $url = isset($_POST["url"]) ? $_POST["url"] : "";
                //veritabanına girme kısmı
                $database=mysqli_connect(getenv("LINKLIN_DB_HOST") ?: "127.0.0.1", getenv("LINKLIN_DB_USER") ?: "", getenv("LINKLIN_DB_PASSWORD") ?: "", getenv("LINKLIN_DB_NAME") ?: "links");
                //veritabanına başarıyla girildimi kontrolü
                if(mysqli_connect_errno()){
                    echo "<script>alert('database e ulaşılamadı')</script>";
                    echo mysqli_connect_error();
                    die();
                }
                //eğer giriş başarılı ise
                else{
                    mysqli_set_charset($database,"utf8");
                    //veritabanını okuyoruz
                    $sorgu = mysqli_query($database,"SELECT asillink,yenilink FROM links");
                    $dahaonce=false;
                    if($sorgu){
                        if(mysqli_num_rows($sorgu)>0){
                        while($veri = mysqli_fetch_assoc($sorgu)){
                            #daha önce bu link koyulduysa direkt veritabanından çekip göstericez yani tekrar oluşturmaya gerek yok
                            if($veri["asillink"]==$url){
                                $yenilink=$veri["yenilink"];
                                #daha önce oluşturulmadığı için false yazdım
                                $dahaonce=true;
                                
                            }
                            else{

                            }

                        }
                    }
                    else{
                        echo "<script>alert('Hiç veri yok')</script>";
                        die();
                    }

                    }
                    else{
                        echo "<script>alert('Veri okunamadı')</script>";
                        die();
                    }
                    #şimdi random bir link üreticez
                    if(strlen($url)>0){
                        if($dahaonce==false){
                            
                            
                            while(true){
                                $sorgu1 = mysqli_query($database,"SELECT yenilink FROM links");
                                $x="";
                                foreach(range(0,5) as $i){
                                    $x=$x.chr(rand(97,122));
                                }
                                $yenilink=$x;
                                $varmi=false;
                                while($verim = mysqli_fetch_assoc($sorgu1)){
                                    if($verim["yenilink"]==$yenilink){
                                    $varmi=true;
                                    }    
                                }
                                if($varmi==false){
                                    break; 
                                }
                                
                            }
                            #random link oluştu ve bu oluşan random linki veritabanına ekleyelim
                            $ekle = mysqli_query($database,"INSERT INTO links (asillink,yenilink) values ('$url','$yenilink')");
                        }
                    }
                }
                
                if(isset($yenilink)){
                    $yenilinken="linklin.pro/en/".$yenilink;
                    $yenilink="linklin.pro/".$yenilink;
                    
                    echo "<script>document.getElementById('showlink').innerHTML='$yenilink'</script>";
                    echo "<script>document.getElementById('showlinken').innerHTML='$yenilinken'</script>";
                    

                }

                // // link dönüştürme ve bunu veritabanına aktarma ve sitede gösterme işlemi tamamlandı düzgünce çalışıyor.


                



                ?>
<?php
                if(isset($_GET["page"])){
                    $progress = $_GET["page"];
                }
                 else{
                    $progress = "";
                }
                #ŞİMDİ VERİ ALMAMIZ GEREKİYOR VERİTABANINDAN LİNKLERE GİDİP ONLARI ALICAZ VE DİYİCEZKİ EĞER LİNK ŞU İSE BUNA YÖNLENDİR.
                $sorgu = mysqli_query($database,"SELECT yenilink FROM links");
                while($veri = mysqli_fetch_assoc($sorgu)){
                    if ($progress==$veri["yenilink"]){
                        echo <<<JS
                        <script>document.body.innerHTML="";
                        document.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
                            if (link.href.includes("/style.css")) {
                                link.remove();
                            }
                        });</script>
                        JS;
                    require_once("index1.php");
                    break;
                    }
                    elseif ($progress=="en/".$veri["yenilink"]){
                        echo <<<JS
                        <script>document.body.innerHTML="";
                        document.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
                            if (link.href.includes("/style.css")) {
                                link.remove();
                            }
                        });</script>
                        JS;
                    require_once("index1eu.php");
                    break;
                    }
                    elseif($progress=="go/".$veri["yenilink"]){
                        echo <<<JS
                        <script>document.body.innerHTML="";
                        document.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
                            if (link.href.includes("/style.css")) {
                                link.remove();
                            }
                        });</script>
                        JS;
                        require_once("index2.php");
                        break;
                }
                    elseif($progress=="destek"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                    require_once("destek.php");
                    break;
                }
                    elseif($progress=="sart"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                    require_once("sart.php");
                    break;
                }
                    elseif($progress=="sikayet"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                    require_once("sikayet.php");
                    break;
                }
                    elseif($progress=="deneme"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                    require_once("deneme.php");
                    break;
                }

                }



            mysqli_close($database);
            ?>
</html>
