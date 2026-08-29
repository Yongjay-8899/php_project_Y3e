<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/db.php'; // ✅ ມີແຄ່ອັນດຽວ

$image = "5.png";
$path  = "image/" . $image;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM employee WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $emp = $stmt->fetch();

    if ($emp) {
        $_SESSION['user']    = $email;
        $_SESSION['Em_ID']   = $emp['Em_ID'];
        $_SESSION['Em_name'] = $emp['Full_name'];
        header("Location: pages/Dashboard.php");
        exit();
    } else {
        $error = "ອີເມວ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ";
    }
}
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ຮ້ານ ບຸນຫຼາຍ ວັດສະດຸກໍ່ສ້າງ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=IBM+Plex+Sans:wght@300;400;500;600;700&family=Noto+Sans+Lao:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }
:root{
    --bg:#0a0a0a; --card:#111827; --card2:#1f2937;
    --red:#dc2626; --red2:#ef4444;
    --gold:#f59e0b; --gold2:#fbbf24;
    --white:#f9fafb; --text:#d1d5db; --muted:#9ca3af;
    --border:rgba(255,255,255,.05);
}
body{ background:var(--bg); color:var(--white); font-family:'IBM Plex Sans','Noto Sans Lao',sans-serif; overflow-x:hidden; min-height:100vh; }
.bg-grid{ position:fixed; inset:0; background-image:linear-gradient(rgba(220,38,38,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(220,38,38,.04) 1px,transparent 1px); background-size:40px 40px; z-index:0; }
.bg-blur{ position:fixed; width:500px; height:500px; background:rgba(245,158,11,.06); filter:blur(100px); border-radius:50%; top:-150px; right:-150px; z-index:0; }
.hero{ position:relative; z-index:2; min-height:100vh; display:flex; align-items:center; }
.brand-title{ font-size:90px; line-height:.9; font-weight:700; font-family:'Bebas Neue',sans-serif; color:#fff; }
.brand-title span{ color:var(--red); }
.brand-sub{ color:var(--muted); margin-top:20px; line-height:1.8; font-size:15px; border-left:3px solid var(--gold); padding-left:20px; }
.brand-badge{ display:inline-flex; align-items:center; gap:10px; padding:10px 18px; border-radius:50px; background:rgba(220,38,38,.08); color:var(--red2); font-size:13px; margin-bottom:25px; }
.login-card{ background:rgba(17,24,39,.92); border:1px solid var(--border); border-radius:30px; padding:45px; backdrop-filter:blur(12px); box-shadow:0 20px 60px rgba(0,0,0,.45); position:relative; overflow:hidden; }
.login-card::before{ content:''; position:absolute; width:200px; height:200px; background:rgba(245,158,11,.06); border-radius:50%; top:-60px; right:-60px; }
.login-title{ font-size:42px; font-family:'Bebas Neue',sans-serif; letter-spacing:2px; margin-bottom:5px; }
.login-text{ color:var(--muted); margin-bottom:35px; }
.form-control{ background:#0f172a !important; border:1px solid rgba(255,255,255,.06); color:#fff !important; height:55px; border-radius:16px; padding-left:18px; }
.form-control:focus{ border-color:var(--gold); box-shadow:0 0 0 .2rem rgba(245,158,11,.15); }
.form-label{ margin-bottom:10px; color:#d1d5db; }
.btn-login{ height:55px; border:none; border-radius:16px; background:linear-gradient(135deg,var(--red),var(--red2)); color:#fff; font-weight:700; letter-spacing:1px; transition:.3s; }
.btn-login:hover{ transform:translateY(-2px); box-shadow:0 10px 25px rgba(220,38,38,.35); }
.error-box{ margin-top:18px; background:rgba(220,38,38,.1); border:1px solid rgba(220,38,38,.25); color:#fca5a5; padding:14px; border-radius:14px; }
.logo-img{ width:150px; margin-bottom:25px; filter:drop-shadow(0 10px 20px rgba(0,0,0,.4)); }
.footer-note{ margin-top:30px; text-align:center; color:var(--muted); font-size:13px; }
.fade-up{ animation:fadeUp .7s ease; }
@keyframes fadeUp{ from{ opacity:0; transform:translateY(30px); } to{ opacity:1; transform:translateY(0); } }
@media(max-width:991px){ .brand-title{ font-size:60px; } .hero{ padding:40px 0; } .login-card{ margin-top:40px; } }
</style>
</head>
<body>
<div class="bg-grid"></div>
<div class="bg-blur"></div>
<div class="container hero">
    <div class="row align-items-center w-100">
        <div class="col-lg-6 mb-5 mb-lg-0 fade-up">
            <div class="brand-badge">
                <i class="bi bi-buildings-fill"></i>
                Construction Materials
            </div>
            <h1 class="brand-title">ຮ້ານ <span>ບຸນຫຼາຍ</span></h1>
            <h2 style="font-size:48px;font-weight:700;color:#fff;margin-top:10px;">ວັດສະດຸກໍ່ສ້າງ</h2>
            <div class="brand-sub">
                ຈັດຈຳໜ່າຍວັດສະດຸກໍ່ສ້າງຄຸນນະພາບສູງ
                ສຳລັບງານກໍ່ສ້າງທຸກປະເພດ
                ດ້ວຍລະບົບ POS ທີ່ທັນສະໄໝ
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1 fade-up">
            <div class="login-card">
                <center><img src="<?= $path ?>" class="logo-img"></center>
                <div class="login-title" style="text-align: center;">ຍິນດີຕ້ອນຮັບ</div>
                <div class="login-text">ກະລຸນາເຂົ້າສູ່ລະບົບ</div>
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-envelope-fill me-2"></i>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>ກົດເຂົ້າສູ່ລະບົບ
                    </button>
                    <?php if($error): ?>
                        <div class="error-box">
                            <i class="bi bi-exclamation-circle-fill me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>
                </form>
                <div class="footer-note">Bounlaiy Construction Materials © 2026</div>
            </div>
        </div>
    </div>
</div>
<script>
// ⚡ ລະບົບ Live Auto-Reload ເວລາ Code ມີການປ່ຽນແປງ
let lastModifiedTime = null;

function checkFileChanges() {
    fetch(window.location.href, { method: 'HEAD' })
    .then(response => {
        const modifiedHeader = response.headers.get('Last-Modified');
        if (lastModifiedTime === null) {
            lastModifiedTime = modifiedHeader;
        } else if (lastModifiedTime !== modifiedHeader) {
            console.log('🔄 Code detected change, auto-refreshing...');
            window.location.reload();
        }
    })
    .catch(error => console.log('Auto-reload check error:', error));
}

// ตรวจสอบทุกๆ 2 ວິນາທີ (2000 ms)
setInterval(checkFileChanges, 2000);
</script>
</body>
</html>
