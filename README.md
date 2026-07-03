### 2. Backend ve Web Deposu İçin (`ChronoLock-Backend-Web`)

```markdown
# 🌐 ChronoLock - PHP REST API & Admin Dashboard

ChronoLock mobil uygulamasının tüm veri akışını, güvenliğini ve yönetimini sağlayan backend (arka plan) katmanıdır. Proje; mobil uygulama için güvenli bir **REST API** sunarken, sistem yöneticileri için de dinamik bir **Web Yönetim Paneli** barındırır.

## 🚀 Teknolojiler

* **Backend Dil & Mimari:** PHP (PDO Nesne Yönetimi ile Nesne Yönelimli Veri Tabanı Süreçleri)
* **Veri Tabanı:** MySQL (İlişkisel Veri Tabanı Tasarımı)
* **Front-End (Web Panel):** Bootstrap 5 (Responsive & Clean UI), HTML5, CSS3
* **Veri Tipi:** JSON (JavaScript Object Notation)

## 📌 Öne Çıkan Özellikler

* **Veri Güvenliği (Kriptolama):** Kullanıcı şifreleri veri tabanına asla düz metin olarak yazılmaz; `password_hash()` (b-crypt) algoritması ile şifrelenerek saklanır.
* **XSS ve SQL Injection Koruması:** PDO prepare-statement mimarisiyle SQL Injection engellenmiştir. Web panelinde ise `htmlspecialchars()` fonksiyonuyla XSS saldırılarına karşı tam koruma sağlanmıştır.
* **Dinamik İstatistik Kartları (Metrics):** Admin panelinde toplam kullanıcı, toplam kapsül ve zamanı gelip açılan kapsül sayıları SQL aggregate fonksiyonları ile anlık olarak hesaplanır.
* **Dinamik Zaman Süzgeci:** Kapsüllerin açılma durumları sadece statik veri tabanı değerine bağımlı kalmaksızın, sunucu saati (`date('Y-m-d')`) ile eş zamanlı olarak süzülür ve web panelinde anlık listelenir.

## 🗄️ Veri Tabanı Şeması (MySQL)

Proje birbiriyle ilişkili iki ana tablodan oluşmaktadır:
* **users:** `id`, `username`, `password`, `created_at`
* **capsules:** `id`, `user_id` (Foreign Key), `title`, `message`, `unlock_date`, `is_opened`, `created_at`
