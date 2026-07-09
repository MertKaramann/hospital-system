# Hospital Management System (Refactored + AI Feature)

Bu proje, orijinal PHP + MySQL hastane yönetim sistemi ödevinin
üzerine inşa edilmiş, güvenlik açıkları kapatılmış ve bir yapay
zekâ (Claude API) özelliği eklenmiş bir versiyondur.

## Neler değişti / neden

### 1. Giriş sistemi (auth.php, login.php, logout.php) - EN ÖNEMLİ DÜZELTME
Orijinal projede hiçbir login sistemi yoktu: `patient.php` sayfasında
herhangi biri, kendisine ait olmayan bir "Patient ID" yazarak o
hastanın tüm tıbbi geçmişine erişebiliyordu. Şimdi:
- Her sayfa `require_login()` veya `require_role([...])` ile korunuyor.
- Hasta (`patient`), doktor (`doctor`) ve personel (`staff`) rolleri var.
- Bir hasta sadece **kendi** kayıtlarını görebiliyor (ID session'dan
  alınıyor, kullanıcı girdisinden değil). Doktor sadece kendi
  hastalarının ziyaretlerini görebiliyor. Sadece `staff` rolü
  başka birinin kaydına ID ile bakabiliyor (gerçek bir hastanede de
  böyle olur - resepsiyon/idari personel hasta arayabilmeli).

### 2. XSS (Cross-Site Scripting) düzeltmeleri
Orijinalde bazı `echo` ifadeleri (`getAppointment.php`,
`doctorDetails.php`) URL/form değerlerini `htmlspecialchars()`
kullanmadan doğrudan HTML'e yazıyordu. Artık tüm kullanıcı girdileri
ya `(int)` ile sayıya zorlanıyor ya da `htmlspecialchars()` /
`urlencode()` ile güvenli hale getiriliyor.

### 3. Şifreler artık hash'li
Orijinal `user.password` kolonu düz metin (`VARCHAR(20)`) tutuyordu.
Şimdi `VARCHAR(255)` ve `password_hash()` / `password_verify()`
(bcrypt) kullanılıyor. `schema.sql`'deki tüm demo hesapların şifresi
**password123** (hepsi aynı hash'e sahip, sadece demo kolaylığı için).

### 4. Küçük bug düzeltmeleri
- `visit.php`'de var olmayan bir `prescription` tablosuna referans
  veriliyordu; `medications` tablosuna düzeltildi.
- `getAppointment.php`'de eksik olan `time` sütunu eklendi (`visit`
  tablosunda `time` NOT NULL idi, insert hata verirdi).
- `db.php`'deki veritabanı adı (`p3`) ile `schema.sql`'deki
  (`dataproject`) uyuşmuyordu; `config.php` üzerinden tek bir yerde
  toplandı.

### 5. Yeni özellik: AI Symptom Assistant (`ai_advisor.php`)
Hasta girişi yapan kullanıcılar, semptomlarını serbest metin olarak
yazabiliyor; sistem Anthropic'in Claude API'sine (Messages API) bir
istek atıp genel, **teşhis niteliği taşımayan** bir bilgilendirme
üretiyor (olası genel kategoriler, kendine bakım önerileri, ne zaman
doktora gidilmeli). Prompt bilerek modelin kesin teşhis koymasını
engelleyecek şekilde kısıtlanmış ve her cevabın sonuna Türkçe bir
uyarı ekletiliyor. Bu, "prompt engineering" tecrübesini gösteren,
ama sorumlu/güvenli şekilde tasarlanmış bir örnek.

## Kurulum

1. XAMPP/MAMP/Laragon gibi bir PHP + MySQL ortamı kur (veya `php -S
   localhost:8000` ile PHP'nin dahili sunucusunu kullan, MySQL'i ayrı
   çalıştır).
2. `schema.sql` dosyasını MySQL'e import et:
   ```
   mysql -u root -p < schema.sql
   ```
3. `config.php` içindeki `DB_HOST`, `DB_USER`, `DB_PASS` değerlerini
   kendi ortamına göre düzenle.
4. AI özelliğini denemek istersen, https://console.anthropic.com
   adresinden bir API key al ve `ANTHROPIC_API_KEY` ortam değişkeni
   olarak ayarla (ya da `config.php` içine geçici olarak yapıştır -
   ama gerçek bir projede bunu asla git'e commit etme).
5. Dosyaları PHP'nin çalıştığı bir klasöre koy, tarayıcıdan
   `login.php`'yi aç.

## Demo giriş bilgileri

Herhangi bir `email` (schema.sql içindeki INSERT INTO user
satırlarından biri, örn. `ezgi.baylam@gmail.com`) + şifre:
`password123`.

- `isPatient = 1` olan kullanıcılar hasta olarak giriş yapar.
- `isDoctor = 1` olanlar doktor, `isStaff = 1` olanlar personel
  olarak giriş yapar.

## Bilinçli olarak yapılmayanlar (kapsam dışı, zaman kısıtı)

- Kayıt ol (register) akışı eklenmedi, kullanıcılar sadece
  seed data üzerinden giriş yapabiliyor.
- CSRF koruması (token bazlı) eklenmedi - gerçek bir üründe bu da
  gerekli olurdu.
- Rate limiting / brute-force koruması yok.
Bunlar bilerek dışarıda bırakıldı ki proje anlaşılır kalsın; bir
mülakatta "sırada ne var" diye sorulursa bu üçünü söylemek iyi bir
cevap olur.
