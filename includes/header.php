<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="lo">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? $page_title . ' — Yong Store' : 'Yong Store' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;600;700;800&family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">
      <i class="bi bi-building-fill"></i>
    </div>
    <div class="brand-text">
      <span class="brand-name"> ຮ້ານ ບຸນຫຼາຍ</span>
      <span class="brand-sub">ວັດສະດຸກໍ່ສ້າງ</span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">ໜ້າຫຼັກ</div>
    <!-- HOME BUTTON -->
    <div class="mb-3">
      <a href="Dashboard.php" class="btn btn-warning">
        <i class="bi bi-house-door-fill"></i>
        Home
      </a>
    </div>

    <a href="Dashboard.php" class="nav-item <?= $current_page=='Dashboard.php'?'active':'' ?>">
      <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>

    <div class="nav-section-label">ສິນຄ້າ</div>
    <a href="products.php" class="nav-item <?= $current_page=='products.php'?'active':'' ?>">
      <i class="bi bi-box-seam-fill"></i><span>ສິນຄ້າທັງໝົດ</span>
    </a>
    <a href="product_type.php" class="nav-item <?= $current_page=='product_type.php'?'active':'' ?>">
      <i class="bi bi-tags-fill"></i><span>ປະເພດສິນຄ້າ</span>
    </a>

    <div class="nav-section-label">ການຊື້-ຂາຍ</div>
    <a href="sales.php" class="nav-item <?= $current_page=='sales.php'?'active':'' ?>">
      <i class="bi bi-cart-fill"></i><span>ການຂາຍ</span>
    </a>
    

    <a href="sales_detail.php" class="nav-item <?= $current_page=='sales_detail.php'?'active':'' ?>">
      <i class="bi bi-graph-up-arrow"></i><span>ລາຍລະອຽດການຂາຍ</span> 
    </a>
    <!-- <a href="buy_detail.php" class="nav-item <?= $current_page=='buy_detail.php'?'active':'' ?>">
      <i class="bi bi-eye-fill"></i>
      ລາຍລະອຽດການຊື້ຂອງລູກຄ້າ
    </a> -->


    <a href="buy.php" class="nav-item <?= $current_page=='buy.php'?'active':'' ?>">
      <i class="bi bi-truck"></i><span>ການສັ່ງຊື້ສິນຄ້າເຂົ້າຮ້ານ</span>
    </a>

    <div class="nav-section-label">ຄົນ</div>
    <a href="customers.php" class="nav-item <?= $current_page=='customers.php'?'active':'' ?>">
      <i class="bi bi-people-fill"></i><span>ລູກຄ້າ</span>
    </a>
    <a href="suppliers.php" class="nav-item <?= $current_page=='suppliers.php'?'active':'' ?>">
      <i class="bi bi-shop"></i><span>ຜູ້ສະໜອງ</span>
    </a>
    <a href="employees.php" class="nav-item <?= $current_page=='employees.php'?'active':'' ?>">
      <i class="bi bi-person-badge-fill"></i><span>ພະນັກງານ</span>
    </a>

    <div class="nav-section-label">ລາຍງານ</div>

    <!-- REPORT MENU -->
    <div class="dropdown">
      <a class="nav-item dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-bar-chart-fill"></i>
        <span>ລາຍງານ</span>
      </a>

      <ul class="dropdown-menu">
        <li>
          <a class="dropdown-item" href="sales_report.php">
            <i class="bi bi-graph-up-arrow text-primary"></i>
            ລາຍງານສະຫລຸບຍອດຂາຍສິນຄ້າ
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="product_report.php">
            <i class="bi bi-box-seam-fill text-success"></i>
            ລາຍງານສິນຄ້າທີ່ຍັງເຫຼືອ
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="employees_report.php">
            <i class="bi bi-people-fill text-info"></i>
            ລາຍງານຂໍ້ມູນພະນັກງານ
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="import_report.php">
            <i class="bi bi-truck-flatbed text-danger"></i>
            ລາຍງານການສັ່ງສິນຄ້າເຂົ້າຮ້ານ
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="bill_report.php">
            <i class="bi bi-receipt-cutoff text-dark"></i>
            ລາຍງານຂໍ້ມູນໃບບິນ
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <a href="../logout.php"
     class="nav-item <?= $current_page=='logout.php' ? 'active' : '' ?>"
     onclick="return confirm('ທ່ານຕ້ອງການອອກຈາກລະບົບບໍ?')">
    <i class="bi bi-box-arrow-right"></i>
    <span>ອອກຈາກລະບົບ</span>
  </a>

  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
      <div>
        <div class="user-name">Admin</div>
        <div class="user-role">ຜູ້ຈັດການລະບົບ</div>
      </div>
    </div>
  </div>
</div>

<!-- Top Bar -->
<div class="main-content" id="mainContent">
<div class="topbar">
  <button class="btn sidebar-toggle" id="sidebarToggle">
    <i class="bi bi-list"></i>
  </button>
  <div class="topbar-title"><?= isset($page_title) ? $page_title : 'Dashboard' ?></div>
  <div class="topbar-right">
    <div class="date-time" id="dateTime"></div>
  </div>
</div>
<div class="page-content">
