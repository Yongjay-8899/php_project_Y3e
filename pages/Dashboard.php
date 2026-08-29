<?php

$page_title = "Dashboard";

include '../includes/header.php';
include '../includes/db.php';

/* =========================
   DASHBOARD DATA
========================= */

$totalProducts  = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customer")->fetchColumn();
$totalSuppliers = $pdo->query("SELECT COUNT(*) FROM supplier")->fetchColumn();
$totalBuys      = $pdo->query("SELECT COUNT(*) FROM buy")->fetchColumn();

$lowStock = $pdo->query("
    SELECT COUNT(*)
    FROM products
    WHERE QTY <= 5
")->fetchColumn();

$recentProducts = $pdo->query("
    SELECT *
    FROM products
    ORDER BY Create_at DESC
    LIMIT 8
")->fetchAll();
?>

<style>

/* =========================
   DASHBOARD THEME
========================= */

body{
    background:#0b1120;
}

/* HERO */

.dashboard-hero{
    background: linear-gradient(135deg,#111827 0%,#1f2937 100%);
    border-radius:30px;
    padding:45px;
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.06);
    box-shadow:0 20px 50px rgba(0,0,0,.35);
    margin-bottom:35px;
}

.dashboard-hero::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    background:rgba(245,158,11,.08);
    border-radius:50%;
    top:-120px;
    right:-120px;
}

.dashboard-hero::after{
    content:'';
    position:absolute;
    width:220px;
    height:220px;
    background:rgba(59,130,246,.08);
    border-radius:50%;
    bottom:-80px;
    left:-80px;
}

.hero-title{
    font-size:42px;
    font-weight:800;
    color:#fff;
    position:relative;
    z-index:2;
}

.hero-text{
    color:#9ca3af;
    font-size:16px;
    margin-top:10px;
    position:relative;
    z-index:2;
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:10px;
    margin-top:22px;
    background:rgba(245,158,11,.12);
    color:#f59e0b;
    padding:12px 22px;
    border-radius:50px;
    font-size:14px;
    font-weight:600;
    position:relative;
    z-index:2;
}

/* =========================
   STAT CARD (จุดปรับปรุง: รองรับการทำลิงก์คลุมทั้งกล่อง)
========================= */

.stat-link {
    text-decoration: none;
    display: block;
    height: 100%;
}

.stat-card{
    background:#111827;
    border-radius:24px;
    padding:26px;
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.05);
    transition:.35s;
    height:100%;
}

.stat-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,.35);
    border-color: rgba(245,158,11,.3);
}

.stat-top{
    display:flex;
    justify-content:between;
    align-items:center;
}

.stat-info-box {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.stat-icon{
    width:72px;
    height:72px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    color:#fff;
}

.icon-amber{
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
}

.icon-red{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.icon-green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.icon-blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.stat-value{
    font-size:38px;
    font-weight:800;
    color:#fff;
    line-height:1;
}

.stat-label{
    color:#9ca3af;
    font-size:15px;
    margin-top:8px;
}

/* =========================
   PRODUCT GRID
========================= */

.card-dark{
    background:#111827;
    border-radius:28px;
    padding:32px;
    border:1px solid rgba(255,255,255,.05);
    box-shadow:0 15px 35px rgba(0,0,0,.25);
}

.section-title{
    font-size:24px;
    font-weight:700;
    color:#fff;
}

.section-sub{
    color:#9ca3af;
    font-size:14px;
}

.btn-modern{
    border:none;
    background:linear-gradient(135deg,#f59e0b,#fbbf24);
    color:#111827;
    padding:12px 22px;
    border-radius:14px;
    font-weight:700;
    text-decoration:none;
    transition:.3s;
}

.btn-modern:hover{
    transform:translateY(-2px);
    color:#000;
}

.product-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(240px,1fr));
    gap:24px;
}

.product-card{
    background:#1f2937;
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.05);
    transition:.35s;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,.35);
}

.product-image{
    width:100%;
    height:220px;
    overflow:hidden;
}

.product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.4s;
}

.product-card:hover img{
    transform:scale(1.05);
}

.no-image{
    width:100%;
    height:220px;
    background:#374151;
    display:flex;
    align-items:center;
    justify-content:center;
}

.product-body{
    padding:22px;
}

.p-name{
    color:#fff;
    font-size:20px;
    font-weight:700;
    margin-bottom:12px;
}

.p-price{
    font-size:26px;
    font-weight:800;
    color:#f59e0b;
}

.p-stock{
    margin-top:12px;
    color:#d1d5db;
    font-size:14px;
}

.stock-badge{
    display:inline-block;
    margin-top:10px;
    background:rgba(16,185,129,.12);
    color:#10b981;
    padding:6px 12px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

</style>

<div class="dashboard-hero">
    <div class="hero-title">
        <i class="bi bi-speedometer2 text-warning me-2"></i>
        Dashboard Overview
    </div>
    <div class="hero-text">
        ພາບລວມຂອງລະບົບຂາຍສິນຄ້າ ແລະ ການຈັດການສະຕ໋ອກ
    </div>
    <div class="hero-badge">
        <i class="bi bi-fire"></i>
        Modern Construction POS System
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-lg-3 col-md-6">
        <a href="products.php" class="stat-link">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-info-box">
                        <div class="stat-value"><?= $totalProducts ?></div>
                        <div class="stat-label">ສິນຄ້າທັງໝົດ</div>
                    </div>
                    <div class="stat-icon icon-amber">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="products.php?filter=low_stock" class="stat-link">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-info-box">
                        <div class="stat-value"><?= $lowStock ?></div>
                        <div class="stat-label">ສິນຄ້າໃກ້ໝົດ</div>
                    </div>
                    <div class="stat-icon icon-red">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="customers.php" class="stat-link">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-info-box">
                        <div class="stat-value"><?= $totalCustomers ?></div>
                        <div class="stat-label">ລູກຄ້າ</div>
                    </div>
                    <div class="stat-icon icon-green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="suppliers.php" class="stat-link">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-info-box">
                        <div class="stat-value"><?= $totalSuppliers ?></div>
                        <div class="stat-label">ຜູ້ສະໜອງ</div>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

<div class="card-dark">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <div class="section-title">
                <i class="bi bi-stars text-warning me-2"></i>
                ສິນຄ້າລ່າສຸດ
            </div>
            <div class="section-sub">
                ສິນຄ້າທີ່ຖືກເພີ່ມເຂົ້າລະບົບຫຼ້າສຸດ
            </div>
        </div>
        <a href="products.php" class="btn-modern">
            <i class="bi bi-grid me-2"></i>
            ເບິ່ງທັງໝົດ
        </a>
    </div>

    <div class="product-grid">
        <?php foreach($recentProducts as $p): ?>
        <div class="product-card">
            <?php if($p['image'] && file_exists("../uploads/products/".$p['image'])): ?>
                <div class="product-image">
                    <img src="../uploads/products/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['Pro_name']) ?>">
                </div>
            <?php else: ?>
                <div class="no-image">
                    <img src="../image/no-image.png" alt="No Image" style="width:100%; height:100%; object-fit:cover;">
                </div>
            <?php endif; ?>

            <div class="product-body">
                <div class="p-name">
                    <?= htmlspecialchars($p['Pro_name']) ?>
                </div>
                <div class="p-price">
                    <?= number_format($p['price_sales'] ?? 0) ?> ກີບ
                </div>
                <div class="p-stock">
                    ຈຳນວນຄົງເຫຼືອ: <?= $p['QTY'] ?> <?= htmlspecialchars($p['Unit']) ?>
                </div>
                <div class="stock-badge">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Available
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>