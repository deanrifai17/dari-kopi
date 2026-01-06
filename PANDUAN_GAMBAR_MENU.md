# 📸 Panduan Menampilkan Gambar di Menu

## ✅ Yang Sudah Dilakukan

1. **Folder gambar sudah dibuat**: `assets/images/menu/`
2. **Gambar sudah dipindahkan**: `iced-lychee-tea.jpg` → `assets/images/menu/iced-lychee-tea.jpg`
3. **Database sudah diupdate**: Path gambar untuk "Iced Lychee Tea" sudah diset
4. **Kode sudah dimodifikasi**: `menu_card.php` sekarang bisa menampilkan gambar dari database

## 🎯 Cara Menambahkan Gambar untuk Menu Lain

### Langkah 1: Siapkan Gambar

- Format yang disarankan: **JPG** atau **PNG**
- Ukuran yang disarankan: **400x280 pixels** (atau rasio 4:3)
- Nama file: gunakan huruf kecil dan tanda hubung (contoh: `espresso.jpg`, `cappuccino.jpg`)

### Langkah 2: Upload Gambar

Letakkan file gambar di folder:

```
/Applications/XAMPP/xamppfiles/htdocs/admin/assets/images/menu/
```

### Langkah 3: Update Database

#### Cara 1: Menggunakan phpMyAdmin

1. Buka: `http://localhost/phpmyadmin`
2. Pilih database: `coffee_shop_oxsociety`
3. Pilih tabel: `menus`
4. Klik tab **SQL**
5. Jalankan query seperti ini:

```sql
-- Update berdasarkan nama menu
UPDATE menus
SET image = 'assets/images/menu/nama-file.jpg'
WHERE name = 'Nama Menu Anda';

-- Contoh:
UPDATE menus SET image = 'assets/images/menu/espresso.jpg' WHERE name = 'Espresso';
UPDATE menus SET image = 'assets/images/menu/cappuccino.jpg' WHERE name = 'Cappuccino';
```

#### Cara 2: Menggunakan Terminal

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root coffee_shop_oxsociety -e "UPDATE menus SET image = 'assets/images/menu/espresso.jpg' WHERE name = 'Espresso'"
```

### Langkah 4: Refresh Browser

Buka atau refresh halaman menu:

```
http://localhost/admin/?page=menu
```

## 🔍 Cara Cek Menu yang Belum Ada Gambar

Jalankan query ini untuk melihat menu mana saja yang belum punya gambar:

```sql
SELECT id, name, category, image
FROM menus
WHERE image IS NULL OR image = '';
```

Atau via terminal:

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root coffee_shop_oxsociety -e "SELECT id, name, category, image FROM menus WHERE image IS NULL OR image = ''"
```

## 📝 Contoh Lengkap

### Menambahkan gambar untuk "Espresso":

1. **Upload gambar**: `espresso.jpg` ke `assets/images/menu/`

2. **Update database**:

```sql
UPDATE menus
SET image = 'assets/images/menu/espresso.jpg'
WHERE name = 'Espresso';
```

3. **Verifikasi**:

```sql
SELECT name, image FROM menus WHERE name = 'Espresso';
```

## 🎨 Fitur yang Sudah Ada

- ✅ **Auto fallback**: Jika gambar tidak ditemukan, akan menampilkan `logo.jpg` otomatis
- ✅ **Error handling**: Jika gambar gagal load, akan otomatis ganti ke `logo.jpg`
- ✅ **Lazy loading**: Gambar dimuat hanya saat terlihat di layar (performa lebih baik)
- ✅ **Responsive**: Gambar otomatis menyesuaikan ukuran layar

## 🚨 Troubleshooting

### Gambar tidak muncul?

1. **Cek path file**: Pastikan file ada di `assets/images/menu/`
2. **Cek database**: Pastikan kolom `image` terisi dengan path yang benar
3. **Cek permission**: Pastikan file bisa dibaca (chmod 644)
4. **Cek nama file**: Pastikan tidak ada typo di nama file

### Cara cek apakah file ada:

```bash
ls -la /Applications/XAMPP/xamppfiles/htdocs/admin/assets/images/menu/
```

## 📊 Status Saat Ini

Menu yang sudah punya gambar:

- ✅ **Iced Lychee Tea** → `assets/images/menu/iced-lychee-tea.jpg`

Menu lainnya masih menggunakan placeholder otomatis.

## 🎯 Tips

1. **Nama file konsisten**: Gunakan format `nama-menu.jpg` (huruf kecil, tanpa spasi)
2. **Optimasi gambar**: Compress gambar untuk loading lebih cepat (gunakan tools seperti TinyPNG)
3. **Backup database**: Sebelum update banyak data, backup dulu database Anda
4. **Batch update**: Untuk update banyak menu sekaligus, buat file SQL dan import via phpMyAdmin

## 📁 Struktur Folder

```
/Applications/XAMPP/xamppfiles/htdocs/admin/
├── assets/
│   └── images/
│       └── menu/              ← Letakkan gambar di sini
│           └── iced-lychee-tea.jpg
├── components/
│   └── menu_card.php          ← File yang menampilkan gambar
└── update_menu_images.sql     ← Template SQL untuk update
```
