<?php
$page_title = "Suppliers";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $a = $_POST['action'];
  $fullName = trim($_POST['Full_name']);
  $number = trim($_POST['Number']);
  $address = trim($_POST['Address']);
  $supId = isset($_POST['Sup_ID']) ? (int)$_POST['Sup_ID'] : 0;

  // 1. ກວດສອບຄວາມຍາວຂອງຊື່ບໍ່ໃຫ້ເກີນ 50 ຕົວອັກສອນ (VARCHAR 50)
  if (mb_strlen($fullName) > 50) {
    $msg = '<div class="alert alert-danger">❌ ຊື່ຜູ້ສະໜອງຕ້ອງບໍ່ເກີນ 50 ຕົວອັກສອນ!</div>';
  } 
  // 2. ກວດສອບຄວາມຍາວຂອງເບີໂທບໍ່ໃຫ້ເກີນ 15 ຕົວອັກສອນ (VARCHAR 15)
  elseif (mb_strlen($number) > 15) {
    $msg = '<div class="alert alert-danger">❌ ເບີໂທລະສັບຕ້ອງບໍ່ເກີນ 15 ຕົວອັກສອນ!</div>';
  }
  // 3. ກວດສອບຄວາມຍາວຂອງທີ່ຢູ່ບໍ່ໃຫ້ເກີນ 50 ຕົວອັກສອນ (VARCHAR 50)
  elseif (mb_strlen($address) > 50) {
    $msg = '<div class="alert alert-danger">❌ ທີ່ຢູ່ຕ້ອງບໍ່ເກີນ 50 ຕົວອັກສອນ!</div>';
  } else {
    // 4. ກວດສອບວ່າເບີໂທຊ້ຳກັນບໍ
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM supplier WHERE Number = ? AND Sup_ID != ?");
    $checkStmt->execute([$number, $supId]);
    $isDuplicate = $checkStmt->fetchColumn() > 0;

    if ($isDuplicate && !empty($number)) {
      $msg = '<div class="alert alert-danger">❌ ເບີໂທລະສັບນີ້ ("' . htmlspecialchars($number) . '") ມີໃນລະບົບແລ້ວ ບໍ່ສາມາດໃຊ້ຊ້ຳກັນໄດ້!</div>';
    } else {
      if ($a === 'add') {
        $s = $pdo->prepare("INSERT INTO supplier (Full_name, Number, Address) VALUES (?,?,?)");
        $s->execute([$fullName, $number, $address]);
        $msg = '<div class="alert alert-success">✅ ເພີ່ມຜູ້ສະໜອງສຳເລັດ!</div>';
      }
      if ($a === 'edit') {
        $s = $pdo->prepare("UPDATE supplier SET Full_name=?, Number=?, Address=? WHERE Sup_ID=?");
        $s->execute([$fullName, $number, $address, $supId]);
        $msg = '<div class="alert alert-success">✅ ແກ້ໄຂສຳເລັດ!</div>';
      }
    }
  }
}

if (isset($_GET['delete'])) { 
  $pdo->query("DELETE FROM supplier WHERE Sup_ID=".(int)$_GET['delete']); 
  $msg = '<div class="alert alert-danger">🗑 ລຶບສຳເລັດ!</div>'; 
}

$editData = isset($_GET['edit']) ? $pdo->query("SELECT * FROM supplier WHERE Sup_ID=".(int)$_GET['edit'])->fetch() : null;
$rows = $pdo->query("SELECT * FROM supplier ORDER BY Sup_ID DESC")->fetchAll();

include '../includes/header.php';
?>

<?= $msg ?>
<div class="page-header animate-in">
  <div>
    <h1><i class="bi bi-shop me-2" style="color:var(--accent-blue)"></i>ຜູ້ສະໜອງ</h1>
    <p>ຈັດການຂໍ້ມູນຜູ້ສະໜອງ</p>
  </div>
  <button class="btn-amber btn" data-bs-toggle="modal" data-bs-target="#crudModal" onclick="openAddModal()">
    <i class="bi bi-plus-lg me-1"></i>ເພີ່ມຜູ້ສະໜອງ
  </button>
</div>

<div class="card-dark animate-in mb-3">
  <div class="search-box" style="max-width:320px">
    <i class="bi bi-search"></i><input type="text" id="searchInput" placeholder="ຄົ້ນຫາ...">
  </div>
</div>

<div class="card-dark animate-in">
  <div class="table-responsive">
    <table class="table-dark-custom" id="mainTable">
      <thead><tr><th>#</th><th>ຊື່</th><th>ເບີໂທ</th><th>ທີ່ຢູ່</th><th>ຈັດການ</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><strong><?= htmlspecialchars($r['Full_name']) ?></strong></td>
          <td><i class="bi bi-telephone me-1" style="color:var(--accent-blue)"></i><?= htmlspecialchars($r['Number']) ?></td>
          <td><?= htmlspecialchars($r['Address']) ?></td>
          <td>
            <button type="button" class="btn-icon edit" onclick='openEditModal(<?= json_encode([
                "Sup_ID"    => $r["Sup_ID"],
                "Full_name" => $r["Full_name"],
                "Number"    => $r["Number"],
                "Address"   => $r["Address"],
            ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="bi bi-pencil-fill"></i></button>
            <button class="btn-icon del ms-1" onclick="confirmDelete('?delete=<?= $r['Sup_ID'] ?>','<?= addslashes($r['Full_name']) ?>')"><i class="bi bi-trash-fill"></i></button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade modal-dark" id="crudModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="crudModalTitle"><i class="bi bi-shop me-2" style="color:var(--accent-blue)"></i>ເພີ່ມຜູ້ສະໜອງ</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <form method="post" id="crudForm">
      <input type="hidden" name="action" id="formAction" value="add">
      <input type="hidden" name="Sup_ID" id="formSupId" value="">
      <div class="modal-body row g-3">
        <div class="col-12"><label class="form-label-dark">ຊື່ * (ສູງສຸດ 50 ຕົວອັກສອນ)</label>
          <input type="text" name="Full_name" id="formFullName" class="form-control form-control-dark" required maxlength="50" value=""></div>
        <div class="col-6"><label class="form-label-dark">ເບີໂທ * (ສູງສຸດ 15 ຕົວອັກສອນ, ຫ້າມຊ້ຳ)</label>
          <input type="text" name="Number" id="formNumber" class="form-control form-control-dark" required maxlength="15" value=""></div>
        <div class="col-6"><label class="form-label-dark">ທີ່ຢູ່ (ສູງສຸດ 50 ຕົວອັກສອນ)</label>
          <input type="text" name="Address" id="formAddress" class="form-control form-control-dark" maxlength="50" value=""></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-outline-custom btn" data-bs-dismiss="modal">ຍົກເລີກ</button>
        <button type="submit" class="btn-amber btn"><i class="bi bi-check-lg me-1"></i>ບັນທຶກ</button>
      </div>
    </form>
  </div></div>
</div>

<script>
if(typeof initSearch === 'function'){
  initSearch('searchInput','mainTable');
} else {
  document.getElementById('searchInput').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('#mainTable tbody tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
  });
}

function openAddModal(){
    document.getElementById('crudModalTitle').innerHTML =
        '<i class="bi bi-shop me-2" style="color:var(--accent-blue)"></i>ເພີ່ມຜູ້ສະໜອງ';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formSupId').value = '';
    document.getElementById('formFullName').value = '';
    document.getElementById('formNumber').value = '';
    document.getElementById('formAddress').value = '';
}

function openEditModal(data){
    document.getElementById('crudModalTitle').innerHTML =
        '<i class="bi bi-shop me-2" style="color:var(--accent-blue)"></i>ແກ້ໄຂຜູ້ສະໜອງ';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formSupId').value = data.Sup_ID;
    document.getElementById('formFullName').value = data.Full_name;
    document.getElementById('formNumber').value = data.Number;
    document.getElementById('formAddress').value = data.Address;

    new bootstrap.Modal(document.getElementById('crudModal')).show();
}

function confirmDelete(url, name) {
  if(confirm('ທ່ານຕ້ອງການລຶບຜູ້ສະໜອງ "' + name + '" ແທ້ຫຼືບໍ່?')) {
    window.location.href = url;
  }
}
</script>
<?php include '../includes/footer.php'; ?>