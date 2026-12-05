# Appon HTTP sorğuları API

[Azərbaycanca](README.md) · [English](README.en.md) · [Русский](README.ru.md)

İstənilən saytın ünvanına sorğunu Appon üzərindən göndərin və hədəfin cavabını alın: status kodu, başlıqlar və gövdə. Ölkə seçə, rezidensial IP və ya brauzerdə yükləmə istifadə edə bilərsiniz.

> Bu sənəd müştəri API-sinin açıq versiyasıdır.

**Baza ünvanı:** `https://appon.az/api/http-requests`

## Sürətli başlanğıc

1. Panelin “API” bölməsindən API açarı yaradın və ya mövcud açarınızdan istifadə edin.

2. Aşağıdakı endpoint-ə POST göndərin: gövdədə url, istəyə görə country və başqa parametrlər olsun.

Panelin “HTTP sorğuları” səhifəsində sorğuları kod yazmadan canlı yoxlaya bilərsiniz.

## API sənədləri

Aşağıdakı endpoint, başlıqlar və JSON gövdə ilə HTTP POST sorğusu göndərin. Standart olaraq sorğu sinxron işləyir: cavab hədəf cavab verəndən sonra qaytarılır. Çoxlu sorğu göndərirsinizsə [async rejimdən](#async-rejim) istifadə edin: eyni anda 200 sorğu qəbul olunur.

```http
POST https://appon.az/api/http-requests
Authorization: Bearer <API_KEY>
Content-Type: application/json
Accept: application/json
```

Hər sorğuda Authorization başlığında API açarınız olmalıdır. Açar olmasa 401, aktiv deyilsə və ya müddəti bitibsə 403 qaytarılır.

### Sorğu nümunəsi

```json
{
  "url": "https://example.com/api/items",
  "method": "GET",
  "headers": { "Accept": "application/json" },
  "country": "US"
}
```

### Parametrlər

| Parametr | Tip | Standart | Təsvir |
|---|---|---|---|
| `url` | `string` | məcburi | Hədəf ünvan (http və ya https). İctimai ünvana işarə etməlidir, 2048 simvola qədər. |
| `method` | `string` | `GET` | GET, POST, PUT, PATCH, DELETE və ya HEAD. |
| `headers` | `object` | - | Hədəfə göndəriləcək başlıqlar, məsələn User-Agent, Accept-Language, Cookie. |
| `body` | `string \| object` | - | Sorğunun gövdəsi: mətn və ya JSON obyekt (obyekt JSON kimi göndərilir). 1 MB-a qədər. |
| `country` | `string` | - | Sorğunun çıxacağı ölkə: 2 hərfli kod (US, DE, AZ...). Verilməsə ölkə seçilmir. |
| `residential` | `boolean` | `false` | true olsa sorğu rezidensial (real istifadəçi) IP ilə göndərilir. Qiyməti artırır. |
| `render` | `boolean` | `false` | true olsa səhifə real brauzerdə açılır və JavaScript işləyir. Qiyməti artırır. |
| `wait_for_selector` | `string` | - | Yalnız render ilə: bu CSS selektor səhifədə görünənə qədər gözləyir. |
| `wait_until` | `string` | `domcontentloaded` | Yalnız render ilə: load, domcontentloaded və ya networkidle. |
| `follow_redirects` | `boolean` | `true` | false olsa yönləndirmələr izlənmir və ilk cavab qaytarılır. |
| `timeout` | `integer` | `30` | Hədəfi gözləmə müddəti saniyə ilə. Sinxron rejimdə ən çoxu 30, async rejimdə 60. |
| `async` | `boolean` | `false` | true olsa sorğu növbəyə qoyulur və request_id qaytarılır. |
| `webhook_url` | `string` | - | Async nəticənin POST olunacağı ünvan (ictimai ünvan). |
| `session` | `string` | - | Sessiya adı (hərf, rəqəm, `. _ ~ -`; 64 simvola qədər). Eyni adla göndərilən sorğular əvvəlkinin cookie-ləri, brauzer məlumatları və mümkün qədər eyni IP ilə davam edir. Bax: [Sessiyalar və cookie-lər](#sessiyalar-və-cookie-lər). |
| `actions` | `array` | - | Yalnız `render: true` ilə: səhifə açıldıqdan sonra ardıcıl icra olunan brauzer addımları. Bax: [Brauzer addımları və skript](#brauzer-addımları-və-skript). |

## Rejimlər və ölkə seçimi

Sorğunun necə göndəriləcəyini seçin: qiymət buna görə dəyişir.

### Adi sorğu

Ən sürətli və ucuz rejim. API-lər, JSON, sadə HTML səhifələr və fayllar üçün uyğundur. JavaScript işləmir.

### Rezidensial IP (residential: true)

Sorğu real ev istifadəçilərinin ünvanından gedir. Datasentr ünvanlarını bloklayan saytlar üçün faydalıdır.

### Brauzerdə yükləmə (render: true)

Səhifə real brauzerdə açılır, JavaScript işləyir və cavabda hazır HTML gəlir. Dinamik səhifələr üçün lazımdır. Elementi gözləmək üçün wait_for_selector, yükləmə mərhələsi üçün wait_until istifadə edin. Render və residential birlikdə işləyir.

```json
{
  "url": "https://example.com/products",
  "render": true,
  "wait_for_selector": ".product-list",
  "wait_until": "networkidle",
  "country": "DE"
}
```

### Ölkə seçimi (country)

country sahəsinə 2 hərfli ölkə kodu yazın: sorğu həmin ölkədən çıxır və sayt həmin ölkənin məzmununu göstərir. Ən çox istifadə olunan kodlar:

```
US, GB, DE, FR, NL, IT, ES, PT, BE, CH, AT, IE, SE, NO, DK, FI, PL, CZ, HU, RO, BG, GR, LT, LV, EE, UA, RU, TR, AZ, GE, AM, KZ, UZ, AE, SA, IL, EG, IN, CN, JP, KR, SG, HK, TH, VN, ID, BR, MX, AR, CA, AU, ZA
```

## Cavab

```json
{
  "success": true,
  "request_id": 1,
  "data": {
    "ok": true,
    "status": 200,
    "final_url": "https://example.com/api/items",
    "redirects": [],
    "headers": { "content-type": "application/json" },
    "body": "{\"items\":[]}",
    "body_base64": null,
    "truncated": false,
    "took_ms": 420
  },
  "charged": "0.0020 AZN"
}
```

data hədəfin cavabıdır: status kodu, başlıqlar və body. Mətn olmayan cavab body_base64 sahəsində base64 ilə gəlir. Cavab 2 MB-dan böyükdürsə kəsilir və truncated true olur. Cavablar bizdə saxlanmır.

| Sahə | Təsvir |
|---|---|
| `success` | Sorğunun emal olunub-olunmadığı. |
| `request_id` | Sorğunun nömrəsi (tarixçədə və status ünvanında). |
| `charged` | Balansdan tutulan məbləğ. |
| `data.ok` | Hədəfin cavab kodu 2xx-dirsə true. |
| `data.status` | Hədəfin HTTP status kodu. |
| `data.final_url` | Yönləndirmələrdən sonra son ünvan. |
| `data.redirects` | Keçilən yönləndirmə ünvanları. |
| `data.headers` | Hədəfin cavab başlıqları. |
| `data.body` | Cavabın gövdəsi (mətn). |
| `data.body_base64` | Mətn olmayan cavab (şəkil, fayl) base64 ilə burada gəlir; onda body boş olur. |
| `data.truncated` | Cavab limitdən böyük olduğu üçün kəsilibsə true. |
| `data.took_ms` | Hədəfin cavab müddəti, millisaniyə. |
| `data.cookies` | Sorğudan sonra brauzerdə olan cookie-lər (sessiya ilə — sessiyanın bütün cookie-ləri). |
| `data.session` | Yalnız `session` göndərildikdə: ad, cookie sayı, sorğu sayı, silinmə vaxtı. |
| `data.actions_ok` | Yalnız `actions` göndərildikdə: bütün addımlar uğurlu olubsa true. |
| `data.actions` | Hər addımın nəticəsi: index, type, ok, error, value, image (skrinşot, base64 JPEG), tookMs. |

## Async rejim

Uzun sorğular və çoxlu paralel sorğu üçün sorğuya "async": true əlavə edin. Sinxron rejimdə eyni anda 5 sorğu icra oluna bilər, async rejimdə isə 200 sorğu növbəyə qəbul olunur və paralel işlənir. Cavab dərhal request_id ilə qayıdır. İstəsəniz "webhook_url" verin: nəticə bu ünvana POST olunacaq. Yoxsa nəticəni aşağıdakı status ünvanından alın.

```json
{
  "url": "https://example.com/slow-page",
  "render": true,
  "async": true,
  "webhook_url": "https://your-site.example/hooks/http"
}
```

```json
{
  "success": true,
  "async": true,
  "request_id": 1,
  "status": "queued",
  "status_url": "https://appon.az/api/http-requests/1"
}
```

### Status sorğusu

```http
GET https://appon.az/api/http-requests/<request_id>
Authorization: Bearer <API_KEY>
```

Status: queued, processing, success və ya failed. Hədəfin cavabı 24 saat ərzində götürülə bilər, sonra silinir (result_expired true olur).

```json
{
  "success": true,
  "request": {
    "request_id": 1,
    "status": "success",
    "created_at": "2026-12-04T10:00:00+00:00",
    "completed_at": "2026-12-04T10:00:02+00:00",
    "data": { "ok": true, "status": 200, "body": "..." },
    "result_expired": false,
    "charged": "0.0020 AZN",
    "error": null
  }
}
```

### Webhook

webhook_url verilibsə, sorğu bitəndə nəticə həmin ünvana POST olunur. Gövdə status ünvanındakı sorğu obyekti ilə eynidir (success sahəsi əlavə olunur). Webhook çatmasa, nəticəni status ünvanından götürün.

## Sessiyalar və cookie-lər

Adi halda hər sorğu təmiz brauzerlə açılır və cookie-lər saxlanmır. Sorğuya `"session": "ad"` əlavə etsəniz, saytın qoyduğu cookie-lər, localStorage və brauzerin User-Agent-i həmin adla saxlanılır, eyni adla göndərilən növbəti sorğu isə onlarla davam edir. Sayta bir dəfə daxil olursunuz, sonra hər dəfə sıfırdan başlamırsınız. Adi və `render: true` sorğularını bir sessiyada qarışdırmaq olar.

```json
{ "url": "https://example.com/login", "method": "POST", "body": { "email": "me@example.com", "password": "********" }, "session": "my-shop" }
```

```json
{ "url": "https://example.com/account/orders", "session": "my-shop" }
```

Cavabda:

```json
{
  "data": {
    "status": 200,
    "body": "...",
    "cookies": [
      { "name": "session_id", "value": "f3a9c1...", "domain": ".example.com", "path": "/", "expires": 1767225600, "httpOnly": true, "secure": true, "sameSite": "Lax" }
    ],
    "session": { "name": "my-shop", "cookies_count": 3, "requests_count": 2, "expires_at": "2026-12-12T15:30:00+04:00" }
  }
}
```

| Nə saxlanılır | Təsvir |
|---|---|
| Cookie-lər | Saytın qoyduğu bütün cookie-lər, httpOnly daxil. Müddəti bitən və ya saytın sildiyi cookie-lər avtomatik çıxarılır. |
| localStorage | `render: true` sorğularında saytın localStorage məlumatı. |
| User-Agent | Sessiyanın ilk sorğusundakı brauzer kimliyi sonrakı sorğularda da istifadə olunur. `headers` ilə göndərdiyiniz User-Agent üstün tutulur. |
| IP ünvanı | `country` və ya `residential` ilə göndərilən sorğularda sessiya eyni çıxış IP-sini saxlamağa çalışır: residential üçün ~30 dəqiqə, digərləri üçün 26 saata qədər. IP yenə də dəyişə bilər; o zaman IP-yə bağlı cookie-lər (məs. `cf_clearance`) yenidən alınmalıdır. Bu parametrlər olmadan IP sabit deyil. |

### Sessiyaları idarə etmək

| Sorğu | Təsvir |
|---|---|
| `GET /api/http-sessions` | Bütün sessiyalarınız: ad, cookie sayı, son istifadə, silinmə vaxtı. |
| `GET /api/http-sessions/{name}` | Sessiyanın cookie-ləri, User-Agent və localStorage. |
| `PUT /api/http-sessions/{name}` | Öz cookie-lərinizi yükləyin: sessiya yoxdursa yaradılır, varsa cookie-ləri əvəz olunur. `user_agent` da göndərmək olar. |
| `DELETE /api/http-sessions/{name}` | Sessiyanı və bütün cookie-lərini silir. |

```bash
curl -X PUT https://appon.az/api/http-sessions/my-shop \
  -H "Authorization: Bearer YOUR_API_KEY" -H "Content-Type: application/json" \
  -d '{"cookies":[{"name":"session_id","value":"f3a9c1...","domain":".example.com","path":"/","expires":null,"httpOnly":true,"secure":true,"sameSite":"Lax"}],"user_agent":"Mozilla/5.0 ..."}'
```

Cookie formatı brauzerlərin və Playwright/Puppeteer-in formatıdır: `name`, `value`, `domain` məcburidir. Nöqtə ilə başlayan domen (`.example.com`) alt domenlərə də göndərilir. `expires` Unix vaxtıdır (saniyə) və ya `null`. `sameSite`: `Strict`, `Lax` və ya `None`.

- Sessiyalar pulsuzdur, sorğular adi qiymətlə hesablanır.
- Bir sessiyada sorğuları ardıcıl göndərmək ən etibarlısıdır. Eyni anda göndərilən sorğuların cookie-ləri birləşdirilir; eyni cookie hər ikisində dəyişsə, sonuncu qalır.
- Sessiya captcha və ya bot yoxlamalarını özü keçmir və formaları özü doldurmur. Xidmətdən yalnız istifadəsinə icazəniz olan saytlar və hesablarla işləyin.

## Brauzer addımları və skript

`render: true` sorğusuna `actions` siyahısı əlavə edin: səhifə açılandan sonra addımlar yazıldığı ardıcıllıqla real brauzerdə icra olunur, sonda səhifənin son HTML-i, hər addımın nəticəsi və cookie-lər qaytarılır. session ilə birlikdə istifadə etsəniz, addımlarla bir dəfə daxil olub sonrakı işi ucuz adi sorğularla davam etdirə bilərsiniz. Addımlı sorğunun qiyməti 0.02 AZN-dir. Uzun ssenarilər üçün `async: true` istifadə edin (timeout 120 saniyəyə qədər).

```json
{
  "url": "https://example.com/login",
  "render": true,
  "session": "my-shop",
  "async": true,
  "timeout": 90,
  "actions": [
    { "type": "fill", "selector": "input[name=email]", "value": "me@example.com" },
    { "type": "fill", "selector": "input[type=password]", "value": "********" },
    { "type": "click", "selector": "button[type=submit]" },
    { "type": "wait_for", "selector": ".dashboard" },
    { "type": "scroll", "to": "bottom" },
    { "type": "evaluate", "script": "return [...document.querySelectorAll('.price')].map(e => e.textContent.trim())" },
    { "type": "screenshot" }
  ]
}
```

### Addım növləri

| Növ | Sahələr | Təsvir |
|---|---|---|
| `click` | `selector`, `click_count` | Elementə klikləyir (click_count: 2 — iki dəfə). |
| `fill` | `selector`, `value` | Sahəni təmizləyib mətni birdəfəyə yazır. |
| `type` | `selector`, `value`, `delay` | Mətni hərf-hərf yazır (delay — hərflər arası ms), axtarış təklifləri kimi klaviaturaya reaksiya verən sahələr üçün. |
| `press` | `key`, `selector` | Klaviş basır: Enter, Tab, Escape, ArrowDown, Control+A və s. selector verilsə həmin elementdə. |
| `select` | `selector`, `value` | Açılan siyahıda dəyəri seçir. |
| `check` | `selector`, `checked` | Checkbox və ya radio düyməsini işarələyir (checked: false — işarəni götürür). |
| `hover` | `selector` | Siçanı elementin üzərinə gətirir (açılan menyular üçün). |
| `wait` | `ms` | Göstərilən millisaniyə qədər gözləyir (30 000-ə qədər). |
| `wait_for` | `selector` \| `url` \| `state` | Element görünənə (state: visible, hidden, attached, detached), URL dəyişənə (url, * işarəsi ilə) və ya səhifə yüklənənə (state: load, networkidle) qədər gözləyir. |
| `scroll` | `to` \| `y` \| `selector` | Səhifəni aşağı/yuxarı (to: bottom | top), piksellə (y) və ya elementə qədər (selector) sürüşdürür; sonsuz yüklənən siyahılar üçün. |
| `goto` | `url`, `wait_until` | Eyni brauzerdə başqa ünvanı açır, cookie-lər qalır. |
| `evaluate` | `script` | Səhifənin içində JavaScript işlədir; return ilə qaytarılan dəyər (JSON) value sahəsində gəlir. await istifadə etmək olar. |
| `screenshot` | `full_page` | Görünən hissənin (full_page: true — bütün səhifənin) JPEG skrinşotunu base64 ilə qaytarır; bir sorğuda ən çox 3. |

Hər addıma optional: true (xəta olsa da davam et) və timeout (ms) əlavə etmək olar. Selektorlar CSS-dir; text=Daxil ol kimi mətn selektorları da işləyir. Bütün addımlar sorğunun timeout müddətinə sığmalıdır.

Cavabda:

```json
{
  "data": {
    "status": 200,
    "final_url": "https://example.com/dashboard",
    "body": "<html>...</html>",
    "actions_ok": true,
    "actions": [
      { "index": 0, "type": "fill", "ok": true, "tookMs": 85 },
      { "index": 5, "type": "evaluate", "ok": true, "value": ["19 900 ₼", "24 500 ₼"], "tookMs": 3 },
      { "index": 6, "type": "screenshot", "ok": true, "image": "/9j/4AAQSkZJRg...", "contentType": "image/jpeg", "tookMs": 140 }
    ]
  }
}
```

- Addım alınmasa (element tapılmadı, vaxt bitdi) qalan addımlar icra olunmur, actions_ok false olur, səhifənin həmin andakı HTML-i və uğursuz addımın error mətni qaytarılır. Sorğu yenə də ödənişlidir, çünki brauzer işləyib.
- Skript yalnız açılan səhifənin içində, adi brauzer JavaScript-i kimi işləyir: document, window, fetch və localStorage əlçatandır, serverə və fayllara çıxış yoxdur. Qaytarılan dəyər 1 MB-a qədər ola bilər.
- Addımlar captcha və bot yoxlamalarını (reCAPTCHA, Turnstile və s.) keçmir. Kütləvi hesab qeydiyyatı, spam göndərişi, captcha və ya qorumaları aşmaq, icazəniz olmayan hesablara giriş qadağandır; belə istifadə aşkar edilərsə giriş bloklanır.

## Məhdudiyyətlər

| Məhdudiyyət | Dəyər |
|---|---|
| Sinxron sorğunun maksimum gözləmə müddəti | 30 s |
| Async sorğunun maksimum gözləmə müddəti | 60 s |
| Sorğu gövdəsinin maksimum ölçüsü | 1 MB |
| Saxlanan cavab gövdəsinin maksimum ölçüsü | 2 MB |
| Dəqiqədə sorğu sayı | 120 |
| Eyni anda icra olunan sinxron sorğu sayı | 5 |
| Eyni anda növbədə və icrada olan async sorğu sayı | 200 |
| Async cavabın saxlanma müddəti | 24 h |
| Saxlanan sessiyaların sayı | 100 |
| İstifadəsiz sessiyanın silinmə müddəti | 7 gün |
| Bir sorğuda brauzer addımlarının sayı | 50 |
| Addımlı async sorğunun maksimum gözləmə müddəti | 120 s |

## Qiymətlər

Hədəf cavab verəndə sorğu balansdan tutulur, cavabın status kodu (404, 500 və s.) nəticəyə təsir etmir. Hədəfə qoşulmaq alınmasa və ya xidmət müvəqqəti əlçatan deyilsə pul tutulmur. Eyni sorğudan pul yalnız bir dəfə tutulur.

Cari qiymətlər [Appon panelində](https://appon.az/panel/http-requests) göstərilir. Dörd səviyyə var: adi sorğu, rezidensial IP ilə sorğu, brauzerdə yükləmə və brauzer addımları (actions) ilə yükləmə.

### Xəta kodları

| Kod | Təsvir |
|---|---|
| `401` | API açarı yoxdur və ya yanlışdır. |
| `403` | API açarı aktiv deyil, müddəti bitib və ya müştəriyə bağlı deyil. |
| `402` | Balans kifayət deyil (icrada olan sorğuların qiyməti də nəzərə alınır). |
| `404` | Status ünvanında belə sorğu yoxdur və ya o sizə aid deyil. |
| `422` | Parametr yanlışdır: ünvan ictimai deyil, timeout limitdən böyükdür, metod yanlışdır və s. Cavabda hansı sahənin səhv olduğu yazılır. |
| `429` | Dəqiqəlik limit aşılıb və ya eyni anda çox sorğu icra olunur (sinxron 5, async 200). Retry-After başlığına baxın. |
| `502` | Hədəf ünvana qoşulmaq alınmadı. Pul tutulmur. |
| `503` | Xidmət müvəqqəti əlçatan deyil. Bir az sonra yenidən cəhd edin. Pul tutulmur. |
| `504` | Sorğu vaxt aşımına görə dayandırıldı. Pul tutulmur. |

## Faydalı məsləhətlər

- Əvvəlcə adi rejimi yoxlayın; sayt boş və ya bloklanmış cavab verirsə residential, məzmun JavaScript ilə yüklənirsə render əlavə edin.
- Uzun və ya yavaş saytlar üçün async rejimdən istifadə edin: sorğu bloklamır və 60 saniyəyə qədər gözləyir.
- Çoxlu sorğu göndərəndə async rejimdən istifadə edin: sinxron rejimdə eyni anda 5, async rejimdə 200 sorğu qəbul olunur. 429 alsanız Retry-After qədər gözləyib təkrar edin.
- Async nəticəni tez-tez yoxlamaq əvəzinə webhook_url verin və ya status ünvanını 1-2 saniyədən bir sorğulayın.
- Sorğunun başlıq və gövdəsi bizdə saxlanmır: sorğu icra olunan kimi silinir. Tarixçədə yalnız host, status, qiymət və vaxt görünür.

## Nümunələr

Hazır nümunələr [`examples`](examples) qovluğundadır: cURL, PHP, Python, Node.js.

Maşın tərəfindən oxunan təsvir: [`openapi.yaml`](openapi.yaml).
