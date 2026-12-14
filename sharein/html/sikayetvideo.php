<script>document.body.innerHTML="";</script>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="/style.css"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    </head>
    <body>
        <table id="genel" >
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
                <td>
                <form action="sikayet.php" method="post" id="sikayetform">
                <label for="isim">Adınız:</label><br>
                <input type="text" id="isim" name="isim" required><br><br>
                
                <label for="email">E-posta:</label><br>
                <input type="email" id="email" name="email" required><br><br>

                <label for="mesaj">İçerik link'ini giriniz:</label><br>
                <textarea id="link" name="link" rows="5" required></textarea><br><br>
                
                <label for="mesaj">Şikayet sebebiniz:</label><br>
                <textarea id="mesaj" name="mesaj" rows="5" required></textarea><br><br>
                
                <input type="submit" value="Gönder">
                </form>
                </td>
                <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Form verilerini al
                        $isim = trim($_POST["isim"]);
                        $email = trim($_POST["email"]);
                        $mesaj = trim($_POST["mesaj"]);
                        $link = trim($_POST["link"]);
                        
                        // Basit doğrulama
                        if (empty($isim) || empty($email) || empty($mesaj) || empty($link)) {
                            echo "Lütfen tüm alanları doldurun.";
                            exit;
                        }
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            echo "Geçerli bir e-posta adresi girin.";
                            exit;
                        }
                        
                        // Mail bilgileri
                        $to = "linkle.ufuk@gmail.com";  // Buraya kendi mail adresini yaz
                        $subject = "Yeni Şikayet Formu Gönderimi";
                        
                        // Mail içeriği
                        $body = "Şikayetçi: $isim\n";
                        $body .= "E-posta: $email\n\n";
                        $body .= "Mesaj:\n$mesaj\n";
                        $body.=" link:\n$link\n";
                        
                        // Mail başlıkları
                        $headers = "From: $email" . "\r\n" .
                                "Reply-To: $email" . "\r\n" .
                                "X-Mailer: PHP/" . phpversion();
                        
                        // Mail gönder
                        if (mail($to, $subject, $body, $headers)) {
                            echo "Şikayetiniz başarıyla gönderildi. Teşekkürler!";
                        } else {
                            echo "Mail gönderilemedi. Lütfen daha sonra tekrar deneyin.";
                        }
                    } else {
                        echo "Form gönderilmedi.";
                    }
                ?>

            </main></tr>
            <tr><footer>
                <td id="tdfooter"colspan="2" height="100px">
                    <a href="/iletisim" id="iletisim">ILETISIM</a>
                    <p id="fmetin">© SHAREIN 2024 - 2025, Tüm hakları saklıdır.</p>
                </td>
            </footer></tr>
        </table>
    </body>
    
</html>
