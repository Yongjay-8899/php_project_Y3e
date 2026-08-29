<?php
$page_title = "Employees";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'];
  $fullName = trim($_POST['Full_name']);
  $number = trim($_POST['Number']);
  $address = trim($_POST['Address']);
  $emId = isset($_POST['Em_ID']) ? (int)$_POST['Em_ID'] : 0;

  // 1. ກວດສອບຄວາມຍາວຂອງຊື່ບໍ່ໃຫ້ເກີນ 50 ຕົວອັກສອນ (VARCHAR 50)
  if (mb_strlen($fullName) > 50) {
    $_SESSION['flash_msg'] = '<div class="alert alert-danger">❌ ຊື່ພະນັກງານຕ້ອງບໍ່ເກີນ 50 ຕົວອັກສອນ!</div>';
    header("Location: employees.php");
    exit;
  } 
  // 2. ກວດສອບຄວາມຍາວຂອງເບີໂທບໍ່ໃຫ້ເກີນ 15 ຕົວອັກສອນ (VARCHAR 15)
  elseif (mb_strlen($number) > 15) {
    $_SESSION['flash_msg'] = '<div class="alert alert-danger">❌ ເບີໂທລະສັບຕ້ອງບໍ່ເກີນ 15 ຕົວອັກສອນ!</div>';
    header("Location: employees.php");
    exit;
  }
  // 3. ກວດສອບຄວາມຍາວຂອງທີ່ຢູ່ບໍ່ໃຫ້ເກີນ 50 ຕົວອັກສອນ (VARCHAR 50)
  elseif (mb_strlen($address) > 50) {
    $_SESSION['flash_msg'] = '<div class="alert alert-danger">❌ ທີ່ຢູ່ຕ້ອງບໍ່ເກີນ 50 ຕົວອັກສອນ!</div>';
    header("Location: employees.php");
    exit;
  } else {
    // 4. ກວດສອບວ່າເບີໂທຊ້ຳກັນບໍ
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM employee WHERE Number = ? AND Em_ID != ?");
    $checkStmt->execute([$number, $emId]);
    $isDuplicate = $checkStmt->fetchColumn() > 0;

    if ($isDuplicate && !empty($number)) {
      $_SESSION['flash_msg'] = '<div class="alert alert-danger">❌ ເບີໂທລະສັບນີ້ ("' . htmlspecialchars($number) . '") ມີໃນລະບົບແລ້ວ ບໍ່ສາມາດໃຊ້ຊ້ຳກັນໄດ້!</div>';
      header("Location: employees.php");
      exit;
    } else {
      if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO employee (Full_name, Number, Address) VALUES (?,?,?)");
        $stmt->execute([$fullName, $number, $address]);
        
        $_SESSION['flash_msg'] = '<div class="alert alert-success">✅ ເພີ່ມພະນັກງານສຳເລັດ!</div>';
        header("Location: employees.php");
        exit;
      }
      if ($action === 'edit') {
        $stmt = $pdo->prepare("UPDATE employee SET Full_name=?, Number=?, Address=? WHERE Em_ID=?");
        $stmt->execute([$fullName, $number, $address, $emId]);
        
        $_SESSION['flash_msg'] = '<div class="alert alert-success">✅ ແກ້ໄຂສຳເລັດ!</div>';
        header("Location: employees.php");
        exit;
      }
    }
  }
}

if (isset($_GET['delete'])) {
  $pdo->query("DELETE FROM employee WHERE Em_ID=" . (int)$_GET['delete']);
  $_SESSION['flash_msg'] = '<div class="alert alert-danger">🗑 ລຶບພະນັກງານສຳເລັດ!</div>';
  header("Location: employees.php");
  exit;
}

// ດຶງຂໍ້ຄວາມແຈ້ງເຕືອນທີ່ບັນທຶກໄວ້ໃນ Session ອອກມາສະແດງຜົນ
if (isset($_SESSION['flash_msg'])) {
  $msg = $_SESSION['flash_msg'];
  unset($_SESSION['flash_msg']);
}

$editData = null;
if (isset($_GET['edit'])) {
  $editData = $pdo->query("SELECT * FROM employee WHERE Em_ID=" . (int)$_GET['edit'])->fetch();
}
$rows = $pdo->query("SELECT * FROM employee ORDER BY Em_ID")->fetchAll();

include '../includes/header.php';
?>

<?= $msg ?>
<div class="page-header animate-in">
  <div>
    <h1><i class="bi bi-person-badge-fill me-2" style="color:var(--accent)"></i>ພະນັກງານ</h1>
    <p>ຈັດການຂໍ້ມູນພະນັກງານ</p>
  </div>
  <button class="btn-amber btn" data-bs-toggle="modal" data-bs-target="#crudModal" onclick="clearForm()">
    <i class="bi bi-plus-lg me-1"></i>ເພີ່ມພະນັກງານ
  </button>
</div>

<div class="card-dark animate-in mb-3">
  <div class="search-box" style="max-width:320px">
    <i class="bi bi-search"></i>
    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="ຄົ້ນຫາ...">
  </div>
</div>

<div class="card-dark animate-in">
  <div class="table-responsive">
    <table class="table-dark-custom" id="mainTable">
      <thead>
        <tr><th>ID</th><th>ຊື່ພະນັກງານ</th><th>ເບີໂທ</th><th>ທີ່ຢູ່</th><th>ຈັດການ</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
              <strong><?= htmlspecialchars($r['Full_name']) ?></strong>
            </div>
          </td>
          <td><i class="bi bi-telephone me-1" style="color:var(--accent)"></i><?= htmlspecialchars($r['Number']) ?></td>
          <td><?= htmlspecialchars($r['Address']) ?></td>
          <td>
            <a href="?edit=<?= $r['Em_ID'] ?>" class="btn-icon edit">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <button class="btn-icon del ms-1" onclick="confirmDelete('?delete=<?= $r['Em_ID'] ?>', '<?= addslashes($r['Full_name']) ?>')">
              <i class="bi bi-trash-fill"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade modal-dark" id="crudModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-person-badge me-2" style="color:var(--accent)"></i><?= $editData ? 'ແກ້ໄຂ' : 'ເພີ່ມ' ?>ພະນັກງານ</h5>
        <a href="employees.php" class="btn-close"></a>
      </div>
      <form method="post">
        <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
        <?php if ($editData): ?><input type="hidden" name="Em_ID" value="<?= $editData['Em_ID'] ?>"><?php endif; ?>
        <div class="modal-body row g-3">
          <div class="col-12">
            <label class="form-label-dark">ຊື່-ນາມສະກຸນ * (ສູງສຸດ 50 ຕົວອັກສອນ)</label>
            <input type="text" name="Full_name" class="form-control form-control-dark" required maxlength="50"
              value="<?= $editData ? htmlspecialchars($editData['Full_name']) : '' ?>">
          </div>
          <div class="col-6">
            <label class="form-label-dark">ເບີໂທ * (ສູງສຸດ 15 ຕົວອັກສອນ, ຫ້າມຊ້ຳ)</label>
            <input type="text" name="Number" class="form-control form-control-dark" required maxlength="15"
              value="<?= $editData ? htmlspecialchars($editData['Number']) : '' ?>">
          </div>
          <div class="col-6">
            <label class="form-label-dark">ທີ່ຢູ່ (ສູງສຸດ 50 ຕົວອັກສອນ)</label>
            <input type="text" name="Address" class="form-control form-control-dark" maxlength="50"
              value="<?= $editData ? htmlspecialchars($editData['Address']) : '' ?>">
          </div>
        </div>
        <div class="modal-footer">
          <a href="employees.php" class="btn-outline-custom btn">ຍົກເລີກ</a>
          <button type="submit" class="btn-amber btn"><i class="bi bi-check-lg me-1"></i>ບັນທຶກ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function searchTable() {
  let input = document.getElementById("searchInput");
  let filter = input.value.toLowerCase();
  let table = document.getElementById("mainTable");
  let tr = table.getElementsByTagName("tr");

  for (let i = 1; i < tr.length; i++) {
    let rowText = tr[i].textContent || tr[i].innerText;
    if (rowText.toLowerCase().indexOf(filter) > -1) {
      tr[i].style.display = "";
    } else {
      tr[i].style.display = "none";
    }
  }
}

function clearForm() {
  if(window.location.search.includes('edit')) {
    window.location.href = window.location.pathname;
  }
}

// ຟັງຊັນສຳລັບຢືນຢັນກ່ອນລຶບຂໍ້ມູນ
function confirmDelete(url, name) {
  if(confirm('ທ່ານຕ້ອງການລຶບຂໍ້ມູນພະນັກງານ "' + name + '" ແທ້ຫຼືບໍ່?')) {
    window.location.href = url;
  }
}

<?php if ($editData): ?>
document.addEventListener('DOMContentLoaded', () => new bootstrap.Modal(document.getElementById('crudModal')).show());
<?php endif; ?>
</script>
<?php include '../includes/footer.php'; ?>