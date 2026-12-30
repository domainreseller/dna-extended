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



# Domainnameapi.com WHMCS Addon Modulu

Bu modul, WHMCS platformunda `domainnameapi.com` API'sini istifade edərək bütün domen adlarını idarə etməyə imkan verir. Bu modul vasitəsilə aşağıdakı imkanlara malik olursunuz:

* Bütün domen adlarını görüntüləmək
* Kütləvi sinxronizasiya etmək
* Kütləvi olaraq içəri almaq
* Kütləvi əlaqə dəyişiklikləri etmək
* Kütləvi NS dəyişiklikləri etmək
* Kütləvi Gizlilik və Domen kilidini düzəltmək
* Gələn və gedən transferləri ləğv etmə və ya təsdiqləmək
* Yenilənməsi ödənilən domen adlarını başqa firmalardan Domain Name API-yə avtomatik köçürmək
* Balans hərəkətlərini görüntüləmək
* Bağlantı və sinxronizasiya problemlərini səhifənin yuxarısında göstərmək

## 📦 Yükləmə — həmişə Releases istifadə edin!

⬇️ **Ən son test edilmiş versiyanı buradan yükləyin: https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ Yaşıl **Code → Download ZIP** düyməsini **istifadə etməyin** — bu düymə emal olunmamış inkişaf qolunu (development branch) yükləyir. Release paketləri versiyalanmış, test edilmiş və istehsalata hazırdır.

Tələblər
---------

* WHMCS 7.0 və ya yüksək versiya
* PHP 7.4 və ya yüksək (Aktiv olunmuş Curl tətbiqi olmalıdır)
* Aktivləşdirilmiş və tənzimlənmiş domainnameapi Registrar modulu.

Quraşdırma
----------

1. Yüklədiyiniz faylları serverinizin WHMCS qovluğuna yükləyin (whmcs_qovluğu/modules/Addons/dnaextended qovluğuna düşməlidir).
2. WHMCS idarə panelinə daxil olun.
3. Setup > Addon Modules bölməsinə daxil olun (WHMCS 8.0-dən əvvəl Setup > Addon Modules bölməsi).
4. DNA Extended Modulunu görəcəksiniz, aktivləşdirin və icazələri verəcəyiniz admin qrupunu konfiqurasiyalarında seçin.

## 🔑 API Giriş Məlumatları — Reseller ID və API Key

Əlavə, `domainnameapi` registrar modulunda təyin olunmuş giriş məlumatlarından istifadə edir. Orada **Reseller ID** sahəsinə `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx` formatındakı Reseller ID-nizi, **API Key** sahəsinə isə API Key-inizi daxil edin.

> 💡 **Reseller ID** və **API Key** məlumatlarınızı DomainNameAPI panelinizdə **API Parametrləri** bölməsində tapa bilərsiniz.
> ⚠️ Bunlar **API giriş məlumatlarıdır** — panelə daxil olduğunuz məlumatlar burada **işləməyəcək**.

Tənzimləmələr
------------

1. Sol tərəfdəki menyudan "Addons" seçimini seçin və "DNA Extended" seçimini edin.
2. Görünən ekran üzərində "Settings"ə klikləyin.
3. Sistem işləməsi üçün bütün domen adlarınızın müəyyən bir zaman aralığında sinxronizasiya edilməsi lazımdır. Bunun üçün Cron tənzimləmələrini aşağıdakı kimi qurun. (Cronun necə tənzimləndiyi sistem tələblərinə görə fərqlənə bilər. [cPanel Cron tənzimləməsi](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Plesk Cron tənzimləməsi](https://www.youtube.com/watch?v=ur1_ua9TMXs))
4. Bütün domen adlarını bir dəfə sinxronizasiya etmək üçün "Cron Manual Run" düyməsinə klikləyin.

İstifadə
--------

### Bütün domen adlarını görüntüləmə və filtrləmə

- Bütün domen adlarını görmək üçün "All domains" düyməsinə klikləyin.
- Onları axtara, statuslarına görə filtrləyə bilərsiniz.
- Əməliyyat yerinə yetirmək üçün yuxarıdakı checkboxa vurun və ya soldakı müvafiq düyməyə klikləyin.
- Əməliyyatı təsdiqləyin.

### Domen adlarını kütləvi olaraq içəri alma

- "Import" düyməsinə klikləyin, domen adlarınızı içəri ala biləcəyiniz səhifəyə keçəcəksiniz.
- Bu imkan yalnız WHMCS üzərində hər hansı bir istifadəçiyə köçürülməmiş domen adlarında görsənəcəkdir.
- Görünən ekran üzərində hər bir domen adının uyğunlaşacağı müştəriyi seçin.
- Əməliyyatı təsdiqləyin.

### Domen adları arasında sinxronizasiya etmə

- "Synchronize" düyməsinə kliklədikdə, müvafiq domen adı DNA panelindəki və WHMCS-dəki məlumatlarla yenilənir. Domen adı uyğunlaşmazsa, yalnız DNA-də sinxronizasiya ediləcəkdir.
- Uyğunlaşan domen adları WHMCS üzərində "Registrar, Bitiş Tarixi və Status" məlumatları ilə sinxronizasiya olunacaq.

### Domen adları arasında əlaqə məlumatlarını kütləvi olaraq dəyişmə

- Əlaqə məlumatlarını dəyişmək istədiyiniz domen adlarını seçin.
- Yeni əlaqə məlumatlarını daxil edin və Registrant ilə eyni olmasını istədiyiniz Bloku seçin.
- Əməliyyatı təsdiqləyin.

### Domen adları arasında NS dəyişikliyi etmə

- NS dəyişikliyi etmək istədiyiniz domen adlarını seçin.
- Yeni NS-ləri daxil edin.
- Əməliyyatı təsdiqləyin.

### Domen adları arasında Gizlilik və Domen Kilidi dəyişikliyi etmə

- Gizlilik və Domen Kilidi dəyişikliyi etmək istədiyiniz domen adlarını seçin.
- Yeni dəyərləri daxil edin.
- Əməliyyatı təsdiqləyin.

### Gələn və gedən transferləri ləğv etmə və ya təsdiqləmə

- Gələn və gedən transferləri ləğv etmək və ya təsdiqləmək istədiyiniz domen adlarını seçin.
- Əməliyyatı təsdiqləyin.

### Domen adlarını yenilənmə zamanı Domain Name API-yə köçürmək

Müştəri başqa firmadakı domen adının yenilənməsini ödədikdə modul onu orada yeniləmir, Domain Name API-yə transfer edir. Transfer domen adının müddətini 1 il uzadır, beləliklə müştəri yalnız bir yenilənmə ödəyir. Bu xüsusiyyət əvvəlcədən **söndürülmüş** gəlir.

1. "Domain Move" bölməsini açın.
2. Köçürüləcək registrar modullarının adlarını vergüllə ayıraraq yazın.
3. Bitməyə ən azı neçə gün qaldıqda köçürüləcəyini (standart 15, 0 ola bilər) və uzantıları daxil edin.
4. İstəsəniz əvvəlcə "Test" rejimini seçin; heç bir əməliyyat edilmir, yalnız WHMCS fəaliyyət jurnalına yazılır.
5. Rejimi "On" edin və yadda saxlayın.

- **Meyarlara uyğun olmayan** domen adları köhnə firmada həmişəki kimi yenilənir və səbəbi siyahıda yazılır. `.tr` uzantıları, çoxillik yenilənmələr və 60 gündən yeni qeydiyyatlar köçürülmür.
- **Problem olarsa** domen adı özbaşına yenilənmir, qərarınızı gözləyir. Siyahıdan köçürməni yenidən sınaya, köhnə firmada yeniləyə və ya qeydi bağlaya bilərsiniz. Gözləyən domen adlarını bitmə tarixindən əvvəl yoxlayın.

> ⚠️ WHMCS cron-u işləməlidir. Transfer haqqı Domain Name API balansınızdan çıxılır.

#### Transfer necə işləyir?

1. **Müştəri yenilənməni ödəyir.** Modul işə qarışır, köhnə firmaya yenilənmə sorğusu **göndərilmir**. Domen adı növbəyə alınır, bitmə tarixi dəyişmir.
2. **Köhnə firmada hazırlıq görülür.** WHMCS cron-u işləyəndə transfer kilidi açılır, gizlilik (varsa) söndürülür və transfer kodu (EPP) alınır.
3. **Transfer başlayır.** Kod etibarlıdırsa, transfer Domain Name API-də başladılır. WHMCS-də registrar `domainnameapi`, status `Pending Transfer` olur.
4. **Transfer izlənir.** Status təxminən 6 saatdan bir yoxlanılır. Köhnə firmanın təsdiq müddətinə görə transfer bir neçə gün çəkə bilər.
5. **Transfer tamamlanır.** Status `Active` olur, bitmə tarixi Domain Name API-dən götürülür (1 il uzadılmış), kilid və əvvəl açıq idisə gizlilik yenidən aktiv edilir.

**Nümunə:**

| Mərhələ | Registrar | Bitmə tarixi |
|---|---|---|
| Ödənişdən əvvəl | köhnə firma | 07.01.2027 |
| Ödənilib, növbədə | köhnə firma | 07.01.2027 |
| Transfer davam edir | domainnameapi | 07.01.2027 |
| Tamamlandı | domainnameapi | **07.01.2028** |

- **Transfer kodu alınmazsa** və ya etibarsızdırsa, onu siyahıdan özünüz daxil edə bilərsiniz.
- **Transfer başlamazsa və ya ləğv edilərsə**, domen adı WHMCS-də köhnə firmasına qayıdır, yenidən kilidlənir, sizə bildiriş göndərilir və qərarınız gözlənilir.
- Köhnə firmanın öz nameserver-lərindən istifadə edən domen adları kəsinti olmasın deyə köçürülmür, qərar sizə qalır. Modul onları yalnız adında modulun adı varsa özü tanıyır; digərlərini "Do not move domains whose nameserver contains" ayarına yazın.

### Balans hərəkətləri

- Balans və ödənişlər bölməsində balansınızı və son hərəkətləri hər səhifədə 10 ədəd olmaqla görürsünüz.

### Problem zolağı

- Domain Name API-yə çatmaq mümkün deyilsə, IP ünvanınıza icazə verilməyibsə, domen siyahısı yenilənmirsə və ya qərarınızı gözləyən köçürmə varsa, səhifənin yuxarısında səbəbi və nə etməli olduğunuz yazılır.
