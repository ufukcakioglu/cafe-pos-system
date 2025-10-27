# ☕ Kafe POS Sistemi

Modern ve kullanıcı dostu kafe adisyon sistemi. PHP backend ve responsive frontend ile geliştirilmiştir.

## 🚀 Özellikler

### 📋 Sipariş Yönetimi
- Hızlı sipariş oluşturma
- Masa bazlı sipariş takibi
- Sipariş durumu yönetimi (Bekliyor, Hazırlanıyor, Hazır, Tamamlandı)
- Gerçek zamanlı sipariş güncellemeleri

### 🍽️ Menü Yönetimi
- Kategori bazlı menü organizasyonu
- Ürün ekleme, düzenleme, silme
- Fiyat ve stok yönetimi
- Ürün görsel desteği

### 📊 Raporlama
- Günlük, haftalık, aylık satış raporları
- Kategori bazlı analiz
- Popüler ürün istatistikleri
- Detaylı sipariş geçmişi

### 💻 Modern Arayüz
- Responsive tasarım (mobil uyumlu)
- Kullanıcı dostu arayüz
- Hızlı ve kolay navigasyon
- Gerçek zamanlı bildirimler

## 🛠️ Teknolojiler

- **Backend**: PHP 7.4+
- **Veritabanı**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Stil**: Modern CSS Grid & Flexbox
- **API**: RESTful JSON API

## 📦 Kurulum

### Gereksinimler
- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Apache/Nginx web sunucusu
- PDO MySQL extension

### Adım 1: Projeyi İndirin
```bash
git clone [repository-url]
cd cafe-pos-system
```

### Adım 2: Veritabanını Oluşturun
1. MySQL'de yeni bir veritabanı oluşturun:
```sql
CREATE DATABASE cafe_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. SQL dosyasını import edin:
```bash
mysql -u root -p cafe_pos < sql/database.sql
```

### Adım 3: Yapılandırma
`config/database.php` dosyasını düzenleyin:
```php
private $host = 'localhost';
private $db_name = 'cafe_pos';
private $username = 'root';
private $password = 'your_password';
```

### Adım 4: Web Sunucusu Ayarları
Proje dizinini web sunucunuzun document root'una kopyalayın veya virtual host oluşturun.

### Adım 5: İzinleri Ayarlayın
```bash
chmod 755 cafe-pos-system/
chmod 644 cafe-pos-system/*
```

## 🚀 Kullanım

### İlk Giriş
1. Web tarayıcınızda `http://localhost/cafe-pos-system` adresine gidin
2. Dashboard sayfasında sistem özetini görüntüleyin

### Sipariş Alma
1. **Siparişler** sayfasına gidin
2. Masa numarası girin
3. Menüden ürünleri seçin
4. Siparişi kaydedin
5. Sipariş durumunu güncelleyin

### Menü Yönetimi
1. **Menü** sayfasına gidin
2. "Yeni Menü Öğesi" butonuna tıklayın
3. Ürün bilgilerini doldurun
4. Kaydedin

### Raporlar
1. **Raporlar** sayfasına gidin
2. Tarih aralığını seçin
3. Rapor türünü belirleyin
4. Raporu görüntüleyin

## 📱 Mobil Uyumluluk

Sistem tamamen responsive tasarıma sahiptir ve tüm cihazlarda mükemmel çalışır:
- 📱 Telefon
- 📱 Tablet
- 💻 Desktop

## 🔧 API Endpoints

### Sipariş İşlemleri
- `GET api/index.php?action=get_orders` - Siparişleri listele
- `POST api/index.php?action=create_order` - Yeni sipariş oluştur
- `POST api/index.php?action=update_order_status` - Sipariş durumu güncelle

### Menü İşlemleri
- `GET api/index.php?action=get_menu_items` - Menü öğelerini listele
- `POST api/index.php?action=create_menu_item` - Yeni menü öğesi oluştur
- `POST api/index.php?action=update_menu_item` - Menü öğesi güncelle
- `POST api/index.php?action=delete_menu_item` - Menü öğesi sil

### Rapor İşlemleri
- `GET api/index.php?action=get_dashboard_stats` - Dashboard istatistikleri
- `GET api/index.php?action=get_summary_stats` - Özet istatistikler
- `GET api/index.php?action=get_category_sales` - Kategori bazlı satışlar
- `GET api/index.php?action=get_popular_items` - Popüler ürünler

## 🎨 Özelleştirme

### Tema Değişiklikleri
`assets/css/style.css` dosyasından renk şemasını değiştirebilirsiniz:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #56ab2f;
    --warning-color: #f093fb;
    --danger-color: #ff416c;
}
```

### Logo Değiştirme
`pages/dashboard.php` dosyasında logo alanını düzenleyin:
```html
<div class="logo">☕ Kafe POS</div>
```

## 🔒 Güvenlik

- SQL Injection koruması (PDO prepared statements)
- XSS koruması (htmlspecialchars)
- CSRF koruması (session tabanlı)
- Input validation

## 📈 Performans

- Veritabanı indeksleri optimize edilmiştir
- Lazy loading ile hızlı sayfa yüklenmesi
- Minified CSS/JS dosyaları
- Gzip compression desteği

## 🐛 Hata Ayıklama

### Geliştirme Modu
`config/config.php` dosyasında:
```php
define('DEBUG', true);
```

### Log Dosyaları
Hataları `error_log` dosyasında takip edebilirsiniz.

## 🤝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit yapın (`git commit -m 'Add amazing feature'`)
4. Push yapın (`git push origin feature/amazing-feature`)
5. Pull Request oluşturun

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

## 📞 Destek

Herhangi bir sorun yaşarsanız:
- GitHub Issues kullanın
- E-posta: support@example.com
- Dokümantasyon: [Wiki sayfası]

## 🔄 Güncellemeler

### v1.0.0 (İlk Sürüm)
- ✅ Temel sipariş yönetimi
- ✅ Menü yönetimi
- ✅ Raporlama sistemi
- ✅ Responsive tasarım
- ✅ RESTful API

### Gelecek Özellikler
- 🔄 Çoklu kullanıcı desteği
- 🔄 Stok yönetimi
- 🔄 Müşteri yönetimi
- 🔄 Ödeme entegrasyonu
- 🔄 Mobil uygulama

---

**Geliştirici**: Kafe POS Ekibi  
**Son Güncelleme**: 2024  
**Versiyon**: 1.0.0

