<script>
    function anasayfa(){
        window.location.href="https://linklin.pro"
    }
</script>
<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LİNKİ GÖR</title>
        <link rel="stylesheet" href="/style.css">
    </head>
   
        <body>

        <!-- header kısmımız burada  iletişim hattı, destek , açıklamamız vb yerlere iletilecek linkler bulunur -->
        <header>
            <div>
            <span id="siteismi" onclick="anasayfa()">LINKLIN</span>
            <span id="reklamnasilgecilir" style="opacity: 0; pointer-events:none;"><a href="#">Reklam Nasıl Gecilir?</a></span>
            <span id="destek"><a href="destek">Destek</a></span>

            </div>
        </header>
        <!-- main kısmımız burada -->
        <main id="maind" style="background-color: white; height:45em;">
           <section style="margin-top: 50px;">
     <form action="mailto:linkle.ufuk@gmail.com" method="POST" enctype="text/plain" style="margin-top: 20px;">
      <label for="name">Adınız:</label><br>
      <input type="text" id="name" name="name" required style="width: 100%; padding: 8px;"><br><br>

      <label for="email">E-Posta Adresiniz:</label><br>
      <input type="email" id="email" name="email" required style="width: 100%; padding: 8px;"><br><br>

      <label for="message">Şikayet / Mesajınız:</label><br>
      <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 8px;"></textarea><br><br>

      <button type="submit" style="padding: 10px 20px;">Gönder</button>
    </form>

    <p style="margin-top: 10px;">
      Veya e-posta gönderin: <a href="mailto:linkle.ufuk@gmail.com">linkle.ufuk@gmail.com</a>
    </p>
  </section>
        </main>

        <!-- şimdi en alt kısıma geçiyoruz -->
         <footer>
            <footer>
            <div id="footer">
                <p>© Sitem 2024 - 2025, Tüm hakları saklıdır.</p>
                <div id="linkler">
                    <a href="destek">Destek</a>
                    <a href="sart">Kullanım Koşulları</a>
                    <a href=sikayet>Şikayet Bildirimi</a>
                </div>

            </div>
         </footer>

    </body> 
</html>