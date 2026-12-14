<!DOCTYPE html>
<html>
    <head>
        <meta name="kadam-verification" content="kadam4bb740966bcc0fb1a3f1f1e82b8b1763" /> 
        <meta name="ppck-ver" content="e20363bfaf5ebd4468f84cc216296fa0" />
        <meta name="clckd" content="76823d4942cb0e9c47ceea0569e78bf7" />
        <link rel="stylesheet" href="/style.css"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <meta name="813d368cd49ed51b3e1bd36ad96b5a2f22bf024d" content="813d368cd49ed51b3e1bd36ad96b5a2f22bf024d" />
        
    </head>
    <body>
        <table id="genel"  >
            <tr>
                <header> 
                    <td colspan="2" id="header" >
                
                        <h1 id="siteismi">SHAREIN</h1>
                        <a href="/sikayet" id="sikayet">SİKAYET</a>
                        <div style="clear: both;"></div>
                    </td>
                </header>
            </tr>
            <tr>    
            <main>
                <td id="anasyfmain">
                <h2>Kolayca videolarınızı depolayın</h2>
                  <form action="index.php" method="post" enctype="multipart/form-data" style="text-align:center;">
                    <p style="font-weight: 800;">Video Başlığını Giriniz</p>
                    <input type="text" name="videoname" style="height:2em; width:30em;" required><br><br>
                    <input type="file" accept="video/*" name="video[]" multiple><br><br>
                    <input type="submit" value="ekle" style="font-size:1.5em;">
                    </form>
        <div id="link"></div>
        
        <!-- şimdi bu php kısmında dosya ve başlığı aldım ama içinde bir kaç eksik var mesela dosya ismini kısaltılan link ile aynı yapıcam onu buraya yazmam gerek -->
        <?php



            #veritabanına bağlanıyoruz
            $database=mysqli_connect(getenv("SHAREIN_DB_HOST") ?: "127.0.0.1", getenv("SHAREIN_DB_USER") ?: "", getenv("SHAREIN_DB_PASSWORD") ?: "", getenv("SHAREIN_DB_NAME") ?: "video");
                if(mysqli_connect_errno()){
                    echo "bağlanamadı";
                    die;
                }
                else{
                    mysqli_set_charset($database,"utf8");
                    
                    
                }
            #şimdi random bir link üreticez
            while(true){  
                $sorgu= mysqli_query($database,"SELECT yenilink FROM video");          
                $x="";
                foreach(range(0,5) as $i){
                    $x=$x.chr(rand(97,122));
                }
                $yenilink=$x;    //yenilinkimizin kısa hali burada
                $varmi=false;
                while($veri = mysqli_fetch_assoc($sorgu)){
                    if($veri["yenilink"]==$yenilink){
                        $varmi=true;
                    }    
                }
                if($varmi==false){
                       break; 
                    }
            }

            if(isset($_FILES["video"])){
                for($i=0;$i<count($_FILES["video"]["tmp_name"]);$i++){
                    $src=$_FILES["video"]["tmp_name"][$i];
                    $name=$yenilink.strval($i);
                    $uzanti = pathinfo($_FILES["video"]["name"][$i],PATHINFO_EXTENSION);
                    $newsrc="uploads/".$name.".".$uzanti;
                    $linkful="https://sharein.pro/".$yenilink;
                    if(move_uploaded_file($src,$newsrc)){
                        echo "<script>document.getElementById('link').innerHTML='$linkful'</script>";
                    }    
                    #şimdi veritabanına ekleyeceğiz!       
                    $metin=$_POST["videoname"];
                    $veri=mysqli_query($database,"INSERT INTO video (src,yenilink,videoismi) values ('$newsrc','$yenilink','$metin')");
                    if($veri){
                    }
                    else{
                        echo     "yüklenemedi";
                        echo mysqli_error($database);
                    }
                }
            }
           
                    
                
        ?>   
                </td> 

            </main></tr>
            <tr><footer id="tdfooter">
                <td id="tdfooter"colspan="2" height="100px">
                    <a href="/iletisim" id="iletisim">ILETISIM</a>
                    <p id="fmetin">© SHAREIN 2024 - 2025, Tüm hakları saklıdır.</p>
                </td>
            </footer></tr>
        </table>
    </body>
    
</html>
<?php
                if(isset($_GET["page"])){
                    $progress = $_GET["page"];
                }
                 else{
                    $progress = "";
                }
                #ŞİMDİ VERİ ALMAMIZ GEREKİYOR VERİTABANINDAN LİNKLERE GİDİP ONLARI ALICAZ VE DİYİCEZKİ EĞER LİNK ŞU İSE BUNA YÖNLENDİR.
                $yenisorgu = mysqli_query($database,"SELECT yenilink FROM video");
                while($yeniveri= mysqli_fetch_assoc($yenisorgu)){
                    if ($progress==$yeniveri["yenilink"]){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                    require_once("index1.php");
                    break;
                    }
                    elseif($progress=="sikayet"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                        require_once("sikayet.php");
                        break;
                    }
                    elseif($progress=="sikayetvideo"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                        require_once("sikayetvideo.php");
                        break;
                    }
                    elseif($progress=="iletisim"){
                        echo <<<JS
                        <script>document.body.innerHTML="";</script>
                        JS;
                        require_once("iletisim.php");
                        break;
                    }
                }
                    


            mysqli_close($database);
            ?>
