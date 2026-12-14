<script>
    function anasayfa(){
        window.location.href="https://linklin.pro"
    }</script>
<?php
// veritabanına girme kısmı
            $url=$_GET['page'];
            $url = explode("/",$url);
            $url = $url[1];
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
                if($sorgu){
                    
                    if(mysqli_num_rows($sorgu)>0){
                        
                    while($veri = mysqli_fetch_assoc($sorgu)){
                            if($veri["yenilink"]==$url){                            
                            $asilurl=$veri["asillink"];
                            break;
                            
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
    mysqli_close($database);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LİNKİ GÖR</title>
        <link rel="stylesheet" href="/style2.css">
        <!-- reklamlar -->
            <!-- monetag multireklam -->
                <script src="https://fpyf8.com/88/tag.min.js" data-zone="162498" async data-cfasync="false"></script>            
            <!-- adsterra popunder -->
                <!-- <script type='text/javascript' src='//notorietyinflected.com/5e/e2/62/5ee262ed79de9c1787c76bfe1d794bdb.js'></script> -->
            <!-- adsterra native banner                          -->
                <script async="async" data-cfasync="false" src="//notorietyinflected.com/173b7c216b588a3d298c12bfb5b8f688/invoke.js"></script>

        </head>
    <body onclick="ilktiklama()">
        <table>
            <tr>
                <header>
                    <td id="tdheader" colspan="2">
                        <h1 id="siteismi" onclick="anasayfa()">LINKLE</h1>
                        <div id="ilk">
                            <div id="reklamnasilgecilir"><a href="reklamgec">Reklam Nasıl Gecilir?</a></div>
                            <div id="destek"><a href="destek">Destek</a></div>
                        </div>
                        <div style="clear:both"></div>
                    </td>
                </header>
                
            </tr>
            <tr>
                
                <main>
                    <td id="tdmain">
                    
                        <div id="beyazkisim">
                            <div id="reklam">
                                <script type="text/javascript">
	atOptions = {
		'key' : '1e86b3e64800982812383fe046cd6732',
		'format' : 'iframe',
		'height' : 250,
		'width' : 300,
		'params' : {}
	};
</script>
<script type="text/javascript" src="//notorietyinflected.com/1e86b3e64800982812383fe046cd6732/invoke.js"></script>
                            </div> 
                            
                            

                            <div id="islem">
                                <span id="sayac">5</span><br>
                                <span id="butonspan"><button onclick="ikincibuton()" id="butonum" style="pointer-events: none; opacity: 0.5;">Linki Gec<br>(Skip Link)</button></span>
                            </div>
                        </div>
                    </td>
                    <td id="tdreklamalt">
                        <div id="reklamalt">            
                            <div id="container-173b7c216b588a3d298c12bfb5b8f688"></div>
                    </div>
                    </td>
                </main>
                
            </tr>
            <tr>
                
                <footer> 
                    <td id="tdfooter">      
                        <div id="footer">
                            <div id="linkler">
                                <a href="destek">Destek</a>
                                <a href="sart">Kullanım Koşulları</a>
                                <a href=sikayet>Şikayet Bildirimi</a>
                            </div>

                        </div>
                    </td>
                </footer>
                
            </tr>
        </table>
        <script src="/script2.js"></script>
        <script>
        var count=0;
        function ikincibuton(){
            if(count==0){
                window.open("https://otieu.com/4/9532908","_blank");
                // kademin direct linki
                count++;
            }
            else if (count==1){
                document.location.href="<?=$asilurl?>";
            }
        }
        </script>
    </body>
    

</html>

