<div align="center">  
  <a href="README.md"   >   TR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/TR.png" alt="TR" height="20" /></a>  
  <a href="README-EN.md"> | EN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/US.png" alt="EN" height="20" /></a>  
  <a href="README-CN.md"> | CN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/CN.png" alt="CN" height="20" /></a>  
  <a href="README-AZ.md"> | AZ <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/AZ.png" alt="AZ" height="20" /></a>  
  <a href="README-DE.md"> | DE <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/DE.png" alt="DE" height="20" /></a>  
  <a href="README-FR.md"> | FR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/FR.png" alt="FR" height="20" /></a>  
  <a href="README-AR.md"> | SA <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/SA.png" alt="AR" height="20" /></a>  
  <a href="README-NL.md"> | NL <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/NL.png" alt="NL" height="20" /></a>  
</div>


Domainnameapi.com WHMCS Addon Modülü
====================================

Bu modül, `domainnameapi.com` API'sini kullanarak WHMCS üzerindeki tüm alan adlarını yönetmenize olanak tanır. Bu modül
ile aşağıdaki özellikleri elde edebilirsiniz:

* Tüm alan adlarınızı görüntüleme
* Toplu senkronizasyon yapma
* Toplu olarak içe aktarma
* Toplu iletişim değişiklikleri yapma
* Toplu NS değişiklikleri yapma
* Toplu Gizlilik ve Domain kilidi düzenleme
* Toplu Olarak Gelen ve giden transferleri iptal yada onaylama
* Yenilemesi ödenen alan adlarını başka firmalardan Domain Name API'ye otomatik taşıma
* Bakiye hareketlerini görüntüleme
* Bağlantı ve senkronizasyon sorunlarını sayfanın üstünde gösterme

## 📦 İndirme — her zaman Releases kullanın!

⬇️ **En güncel ve test edilmiş sürümü buradan indirin: https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ Yeşil **Code → Download ZIP** düğmesini **kullanmayın** — bu düğme, geliştirme aşamasındaki ham dalı indirir. Release paketleri sürümlenmiş, test edilmiş ve canlı kullanıma hazırdır.

Gereksinimler
-------------

* WHMCS 7.0 veya üzeri
* PHP 7.4 veya üzeri (Curl eklentisi etkin olmalıdır)
* Aktifleştirilmiş ve konfigure edilmiş domainnameapi Registrar modülü.

Kurulum
-------

1. İndirdiğiniz dosyaları sunucunuzun WHMCS dizinine yükleyin. (whmcs_dizini/modules/Addons/dnaextended klasörüne
   gelmeli )
2. WHMCS yönetici paneline giriş yapın.
3. Sistem Ayarları > Eklenti Modülleri veya WHMCS 8.0'den önce Setup > Eklenti Modülleri bölümüne gelin.
4. DNA Extended Modülünü göreceksiniz , aktif edin ve Konfigurasyonlarında hangi admin grubuna yetkileri vereceğinizi
   seçin.

## 🔑 API Kimlik Bilgileri — Reseller ID ve API Key

Eklenti, `domainnameapi` kayıt operatörü (registrar) modülünde tanımlı kimlik bilgilerini kullanır. Orada **Reseller ID** alanına `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx` biçimindeki Reseller ID'nizi, **API Key** alanına ise API Key'inizi girin.

> 💡 **Reseller ID** ve **API Key** bilgilerinizi DomainNameAPI panelinizde **API Ayarları** bölümünde bulabilirsiniz.
> ⚠️ Bunlar **API kimlik bilgileridir** — panele giriş yaptığınız bilgiler burada **ÇALIŞMAZ**! Mutlaka **API Ayarları** bölümündeki **Reseller ID (UUID)** ve **API Key** kullanılmalıdır.

Tanımlamalar
------------

1. Sol taraftaki menüden "Addons" seçeneğini seçin ve "DNA Extended" seçeneğine tıklayın.
2. Gelen Ekranda settings e tıklayın.
3. Sistem Çalışması için tüm alan adlarınızın belirli sürede bir senkron edilmesi gerekir bunun için Cron ayarlarını
   göründüğü gibi ayarlayın. (Sistem özelliklerine göre cron un nasıl ayarlandığı farklılık
   gösterebilir. [cPanel Cron ayarlama](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Plesk Cron ayarlama](https://www.youtube.com/watch?v=ur1_ua9TMXs) )
4. Bir sefere mahsus tüm alan adlarınızı senkron etmek için "Cron Manual Run" butonuna tıklayın.

Kullanım
--------

### Tüm alan adlarını görüntüleme , ve filtreleme

- All domains sekmesine basın , tüm alan adlarınızı göreceksiniz.
- Arama yapabilir , statülerine göre filtreleyebilirsiniz.
- Bir işlem yapmak için en baştaki checkbox a tıklayın veya soldaki ilgili butona tıklayın.
- İşlemi onaylayın.

### Alan adları toplu olarak içe aktarma

- Import Butonuna basın , alan adlarınızı içe aktarabileceğiniz sayfaya gideceksiniz.
- Bu özellik sadece whmcs üzerinde alan adının herhangi bir kullanıcıya aktarılmadığı alan adlarında çıkacak.
- Gelen ekranda her bir alan adının eşleşeceği müşteriyi seçin.
- İşlemi onaylayın.

### Alan adları arasında senkronizasyon yapma

- Senronizasyon butonuna tıkladığınızda ilgili alan adı hem DNA panelindeki hemde WHMCS deki bilgileri ile güncellenir.
  Eğer alan adı Eşleşmediyse sadece DNA üzerinde senkron olur.
- Eşleşen alan adları WHMCS üzerinde "Registrar, Bitiş Tarihi ve Durum " bilgileri ile senkronlanır.

### Alan adları arasında iletişim bilgilerini toplu olarak değiştirme

- İletişim bilgilerini değiştirmek istediğiniz alan adlarını seçin.
- İletişim bilgilerini girin , Registrant ile aynı olmasını istediğiniz Bloğu seçin.
- İşlemi onaylayın.

### Alan adları arasında NS değişikliği yapma

- NS değişikliği yapmak istediğiniz alan adlarını seçin.
- Yeni NS leri girin
- İşlemi onaylayın.

### Alan adları arasında Gizlilik ve Domain Kilidi değişikliği yapma

- Gizlilik ve Domain Kilidi değişikliği yapmak istediğiniz alan adlarını seçin.
- Yeni değerleri girin
- İşlemi onaylayın.

### Alan adları arasında Gelen ve Giden transferleri iptal yada onaylama

- Gelen ve Giden transferleri iptal yada onaylamak istediğiniz alan adlarını seçin.
- İşlemi onaylayın.

### Alan adlarını yenilemede Domain Name API'ye taşıma

Müşteri, başka bir firmadaki alan adının yenilemesini ödediğinde eklenti alan adını orada yenilemez, Domain Name API'ye transfer eder. Transfer, alan adının süresini 1 yıl uzatır; böylece müşteri tek yenileme öder. Özellik **kapalı** gelir.

1. "Domain Taşıma" sekmesini açın.
2. Taşınacak registrar modüllerinin adlarını virgülle ayırarak yazın.
3. Bitişe en az kaç gün kaldığında taşınacağını (varsayılan 15, 0 olabilir) ve uzantıları girin.
4. İsterseniz önce "Deneme" modunu seçin; hiçbir işlem yapılmaz, yalnızca WHMCS aktivite günlüğüne yazılır.
5. Modu "Açık" yapıp kaydedin.

- **Kriterlere uymayan** alan adları eski firmada her zamanki gibi yenilenir ve sebebi listede yazar. `.tr` uzantıları, çok yıllık yenilemeler ve 60 günden yeni kayıtlar taşınmaz.
- **Sorun çıkarsa** alan adı kendiliğinden yenilenmez, kararınızı bekler. Listeden taşımayı tekrar deneyebilir, eski firmada yenileyebilir ya da kaydı kapatabilirsiniz. Bekleyen alan adlarını bitiş tarihinden önce kontrol edin.

> ⚠️ WHMCS cron'unun çalışıyor olması gerekir. Transfer ücreti Domain Name API bakiyenizden düşer.

#### Transfer nasıl çalışır?

1. **Müşteri yenilemeyi öder.** Eklenti araya girer, eski firmaya yenileme isteği **gönderilmez**. Alan adı sıraya alınır, bitiş tarihi değişmez.
2. **Eski firmada hazırlık yapılır.** WHMCS cron'u çalışınca transfer kilidi açılır, gizlilik (varsa) kapatılır ve transfer kodu (EPP) alınır.
3. **Transfer başlar.** Kod geçerliyse transfer Domain Name API'de başlatılır. WHMCS'te registrar `domainnameapi`, durum `Pending Transfer` olur.
4. **Transfer izlenir.** Durum yaklaşık 6 saatte bir kontrol edilir. Eski firmanın onay süresi nedeniyle transfer birkaç gün sürebilir.
5. **Transfer tamamlanır.** Durum `Active` olur, bitiş tarihi Domain Name API'den alınır (1 yıl uzamış olarak), kilit ve önceden açıksa gizlilik yeniden açılır.

**Örnek:**

| Aşama | Registrar | Bitiş tarihi |
|---|---|---|
| Yenileme ödenmeden önce | eski firma | 07.01.2027 |
| Ödendi, sırada | eski firma | 07.01.2027 |
| Transfer sürüyor | domainnameapi | 07.01.2027 |
| Tamamlandı | domainnameapi | **07.01.2028** |

- **Transfer kodu alınamazsa** ya da geçersizse kodu listeden kendiniz girebilirsiniz.
- **Transfer başlamaz ya da iptal edilirse** alan adı WHMCS'te eski firmasına döner, kilidi yeniden kapatılır, size bildirilir ve kararınız beklenir.
- Eski firmanın kendi nameserver'larını kullanan alan adları kesinti olmaması için taşınmaz, kararınıza bırakılır. Eklenti bunları adında modülün adı geçiyorsa kendisi tanır; diğerlerini "Nameserver'ında şunlar geçen domainleri taşıma (virgülle ayırın)" ayarına yazın.

### Bakiye hareketleri

- "Bakiye ve Ödemeler" sekmesinde bakiyenizi ve son hareketleri 10'arlı sayfalar halinde görürsünüz.

### Sorun bandı

- Domain Name API'ye ulaşılamıyorsa, IP adresiniz izinli değilse, alan adı listesi yenilenemiyorsa ya da kararınızı bekleyen bir taşıma varsa sayfanın üstünde sebebi ve yapılması gereken yazar.
