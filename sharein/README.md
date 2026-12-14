# Sharein

Sharein, kullanıcıların video dosyaları yüklemesi, başlık vermesi, kısa bir bağlantı oluşturması ve videoları izleme sayfasında sunması için hazırlanmış PHP/MySQL uygulamasıdır. İletişim ve içerik şikâyeti sayfaları da kaynak kodda yer alır.

## İçerik

- `html/index.php`: video başlığı/dosyası alma ve yükleme/kısa bağlantı akışı.
- `html/index1.php`: kayıtları okuyup video bağlantılarını listeleme ve görüntüleme akışı.
- `html/iletisim.php`, `html/sikayet.php`, `html/sikayetvideo.php`: iletişim ve bildirim sayfaları.
- `html/style.css`, `html/script1.js`, `html/sw.js`: arayüz ve tarayıcı tarafı dosyaları.
- `html/uploads/`: çalışma zamanında kullanıcı medyası için ayrılmış klasör; Git'e dahil edilmez.

## Kurulum

`html` klasörünü PHP/MySQL destekli bir sunucuda yayınlayın. PHP `mysqli` eklentisi, dosya yükleme izinleri ve `video` veritabanının kendi şemanızla hazırlanması gerekir. DB ayarlarını `SHAREIN_DB_HOST`, `SHAREIN_DB_USER`, `SHAREIN_DB_PASSWORD`, `SHAREIN_DB_NAME` ortam değişkenleriyle sağlayın. Web sunucusunun `html/uploads` dizinine yazma izni olmalıdır; yükleme boyutu sınırlarını PHP ve web sunucusunda ayrıca ayarlayın.

`uploads` içindeki mevcut medya ve veritabanı dosyaları bu kaynak deposuna dahil değildir. Canlıya almadan önce yükleme doğrulamasını, erişim izinlerini, kötü amaçlı dosya risklerini ve kişisel verilerin saklama politikasını kontrol edin. Veritabanı şeması depoda yoktur.
