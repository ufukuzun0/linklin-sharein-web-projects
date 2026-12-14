# Linklin & Sharein — Web Projeleri

Bu depo, Ufuk tarafından geliştirilen üç PHP tabanlı web projesinin kaynak kodlarını bir arada tutar. Her proje kendi klasöründe bulunur; proje özelindeki kurulum notları ilgili klasörlerdeki README dosyalarındadır.

## Projeler

| Proje | Klasör | Açıklama |
|---|---|---|
| Linklin | [`linklin.pro/html`](linklin.pro/html) | Türkçe ve İngilizce arayüz seçenekleri olan bağlantı kısaltma ve yönlendirme uygulaması. |
| OrtaSite | [`ortasite/html`](ortasite/html) | Linklin/Linkle markaları için kısa bağlantı oluşturma, reklam/atlama akışı ve yönlendirme sayfaları içeren varyant. |
| Sharein | [`sharein/html`](sharein/html) | Video yükleme, kısa bağlantı üretme, videoları listeleme/izleme ve içerik bildirme akışları içeren uygulama. |

## Teknoloji ve çalıştırma

Projeler PHP, MySQL, HTML, CSS ve JavaScript kullanır. PHP çalıştırabilen bir web sunucusu (Apache gibi), PHP `mysqli` eklentisi ve proje verisine göre hazırlanmış MySQL tabloları gerekir. `.php` dosyalarını statik bir GitHub Pages sitesi olarak çalıştırmak mümkün değildir.

Her proje klasörünün `html` dizinini web sunucusunun document root'u olarak ayarlayın. `html/.htaccess` dosyaları URL yönlendirme kurallarını barındırır; Apache'de `mod_rewrite` ve uygun `AllowOverride` ayarı gerekebilir. Projeye göre `index.php` ana giriş noktasıdır.

## Veritabanı ayarları

Bağlantı bilgileri kaynak kodda tutulmaz. PHP'yi çalıştıran ortamda aşağıdaki değişkenleri ayarlayın:

- Linklin: `LINKLIN_DB_HOST`, `LINKLIN_DB_USER`, `LINKLIN_DB_PASSWORD`, `LINKLIN_DB_NAME`
- OrtaSite: `ORTASITE_DB_HOST`, `ORTASITE_DB_PORT`, `ORTASITE_DB_USER`, `ORTASITE_DB_PASSWORD`, `ORTASITE_DB_NAME`
- Sharein: `SHAREIN_DB_HOST`, `SHAREIN_DB_USER`, `SHAREIN_DB_PASSWORD`, `SHAREIN_DB_NAME`

Veritabanı şemaları bu depoya eklenmemiştir. Kendi şemanızı hazırlayın ve uygulamaya yalnızca gerekli izinlere sahip ayrı bir DB kullanıcısı tanımlayın. Gerçek parolaları Git'e eklemeyin.

## Depo kapsamı

Bu depo uygulama kaynak kodlarını ve dokümantasyonu içerir. SQL yedekleri, MySQL'in canlı veri/çalışma klasörleri, kullanıcıların yüklediği videolar ve yerel `x` klasörü `.gitignore` ile dışarıda tutulur. Bu dosyalar hem gereksiz büyüklükte olabilir hem de kişisel/kullanıcı verisi barındırabilir.

## Proje notları

- [Linklin](linklin.pro/README.md)
- [OrtaSite](ortasite/README.md)
- [Sharein](sharein/README.md)
