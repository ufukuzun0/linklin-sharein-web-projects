# Linklin

Linklin, uzun adresleri daha kısa bağlantılara dönüştürmek ve oluşturulan kısa kod üzerinden hedef adrese yönlendirmek için geliştirilmiş PHP/MySQL uygulamasıdır. Türkçe/İngilizce sayfalar, destek ve şikâyet bağlantıları ile mobil uygulama manifest/service worker dosyaları bulunur.

## İçerik

- `html/index.php`: ana arayüz ve kısa bağlantı oluşturma akışı.
- `html/index2.php`: kısa bağlantıyla hedefe yönlendirme görünümü/akışı.
- `html/index1.php`, `html/index1eu.php`: alternatif ve İngilizce arayüz sayfaları.
- `html/destek.php`, `html/sikayet.php`, `html/sart.php`: destek, bildirim ve kullanım koşulları sayfaları.
- `html/style*.css`, `html/script*.js`: arayüz stilleri ve istemci davranışları.
- `html/sw.js`, `html/firebase-messaging-sw.js`: servis çalışanı ve bildirim altyapısı dosyaları.

## Kurulum

`html` klasörünü PHP/MySQL destekli web sunucusunun document root'u yapın. PHP `mysqli` eklentisini etkinleştirin ve Linklin için `links` veritabanı/tablo şemasını kendiniz hazırlayın. DB bağlantısı `LINKLIN_DB_HOST`, `LINKLIN_DB_USER`, `LINKLIN_DB_PASSWORD`, `LINKLIN_DB_NAME` ortam değişkenlerinden okunur. `.htaccess` URL kurallarını kullanmak için Apache `mod_rewrite` gerekir.

Veritabanı şeması ve veriler bu depoya dahil değildir.
