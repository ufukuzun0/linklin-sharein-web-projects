# OrtaSite

OrtaSite, Linklin/Linkle kısa bağlantı deneyiminin farklı sayfa ve yönlendirme akışlarını içeren PHP uygulama sürümüdür. Ana sayfada bağlantı oluşturma, kısa kodla hedefe gitme, destek/şikâyet sayfaları ve İngilizce bağlantı görünümü yer alır. Ana sayfadaki bazı sürümler eski veya alternatif yönlendirme mantığı içeriyor olabilir; dağıtımdan önce alan adı ve rotaları kendi sunucunuza göre gözden geçirin.

## İçerik

- `html/index.php`: Linklin markalı ana sayfa, kısa link oluşturma ve route mantığı.
- `html/index2.php`, `html/index2en.php`: Türkçe/İngilizce atlama ve yönlendirme sayfaları.
- `html/style*.css`, `html/script*.js`: arayüz ve istemci kodları.
- `html/sw.js`: servis çalışanı dosyası.

## Kurulum

`html` klasörünü PHP/MySQL destekli sunucuda yayınlayın; PHP `mysqli` eklentisi ve Apache URL kuralları için `mod_rewrite` gerekir. `links` veritabanını ve gereken tabloları ayrıca hazırlayın. Bağlantı bilgilerini `ORTASITE_DB_HOST`, `ORTASITE_DB_PORT`, `ORTASITE_DB_USER`, `ORTASITE_DB_PASSWORD`, `ORTASITE_DB_NAME` ortam değişkenleriyle verin. Varsayılan port `3306`'dır.

Veritabanı şeması depoda bulunmaz. Bu klasör, ayrı bir kurulum paketi değil, ana depodaki OrtaSite proje varyantıdır.
