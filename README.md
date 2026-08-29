# 🏪 YONG STORE — ລະບົບຮ້ານວັດສະດຸກໍ່ສ້າງ

## ໂຄງສ້າງ Project
```
store/
├── index.php              ← Dashboard ຫຼັກ
├── includes/
│   ├── db.php             ← ເຊື່ອມຕໍ່ Database
│   ├── header.php         ← Sidebar + Navbar
│   └── footer.php         ← Scripts
├── pages/
│   ├── products.php       ← ສິນຄ້າ (CRUD + Upload ຮູບ)
│   ├── product_type.php   ← ປະເພດສິນຄ້າ (CRUD)
│   ├── sales.php          ← ຂາຍ POS (ຕະກ້າ + ໃບເກັງ)
│   ├── buy.php            ← ຊື້/ສັ່ງຊື້ (CRUD)
│   ├── customers.php      ← ລູກຄ້າ (CRUD)
│   ├── suppliers.php      ← ຜູ້ສະໜອງ (CRUD)
│   └── employees.php      ← ພະນັກງານ (CRUD)
├── assets/
│   ├── css/style.css      ← Theme ຫຼັກ
│   └── js/main.js         ← JavaScript
└── uploads/products/      ← ຮູບພາບສິນຄ້າ
```

## ຕັ້ງຄ່າ

### 1. Database
```sql
-- Import ໄຟລ໌ yong.sql ໃນ phpMyAdmin
-- ຊື່ Database: your_database
```

### 2. ແກ້ໄຂ includes/db.php
```php
$host     = "localhost";
$dbname   = "your_database";   // ← ຊື່ database ຂອງທ່ານ
$username = "root";             // ← username MySQL
$password = "";                 // ← password MySQL
```

### 3. ວາງໄວ້ໃນ XAMPP
```
C:/xampp/htdocs/store/
```

### 4. ເປີດ Browser
```
http://localhost/store/
```

### 5. Permission ໂຟລເດີ uploads
ໃຫ້ folder `uploads/products/` ສາມາດຂຽນໄດ້ (writable)

## ໜ້າທຳງານທີ່ມີ

| ໜ້າ | ທຳງານ |
|-----|--------|
| Dashboard | ສະຖິຕິລວມ, ສິນຄ້າລ່າສຸດ |
| ສິນຄ້າ | CRUD + ອັບໂຫຼດຮູບ + Drag&Drop |
| ປະເພດ | CRUD ປະເພດ/ໝວດໝູ່ |
| ການຂາຍ | POS ຕະກ້າ, ຄຳນວນ, ໃບເກັງ, ຕັດສາງ |
| ການຊື້ | CRUD + ເພີ່ມສາງ |
| ລູກຄ້າ | CRUD |
| ຜູ້ສະໜອງ | CRUD |
| ພະນັກງານ | CRUD |

## Technology Stack
- **PHP 8.x** + PDO
- **MariaDB / MySQL**
- **Bootstrap 5.3**
- **Bootstrap Icons**
- **Vanilla JavaScript**
- **Google Fonts** (Noto Sans Lao + Sarabun)
