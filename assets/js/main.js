// ── Sidebar Toggle ──
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const sidebarToggle = document.getElementById('sidebarToggle');

if (sidebarToggle) {
  sidebarToggle.addEventListener('click', () => {
    if (window.innerWidth <= 768) {
      sidebar.classList.toggle('open');
    } else {
      const isCollapsed = sidebar.style.transform === 'translateX(-100%)';
      sidebar.style.transform = isCollapsed ? '' : 'translateX(-100%)';
      mainContent.style.marginLeft = isCollapsed ? 'var(--sidebar-w)' : '0';
    }
  });
}

// ── Date Time ──
function updateTime() {
  const el = document.getElementById('dateTime');
  if (!el) return;
  const now = new Date();
  el.textContent = now.toLocaleDateString('lo-LA', {
    weekday: 'short', year: 'numeric', month: 'short', day: 'numeric'
  }) + '  ' + now.toLocaleTimeString('lo-LA');
}
updateTime();
setInterval(updateTime, 1000);

// ── Search filter ──
function initSearch(inputId, tableId) {
  const input = document.getElementById(inputId);
  if (!input) return;
  input.addEventListener('keyup', () => {
    const q = input.value.toLowerCase();
    const rows = document.querySelectorAll(`#${tableId} tbody tr`);
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}

// ── Toast notification ──
function showToast(msg, type = 'success') {
  const icons = { success: 'bi-check-circle-fill', danger: 'bi-x-circle-fill', warning: 'bi-exclamation-circle-fill' };
  const colors = { success: '#10b981', danger: '#ef4444', warning: '#f59e0b' };

  const container = document.getElementById('toastContainer') || (() => {
    const c = document.createElement('div');
    c.id = 'toastContainer';
    c.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
    document.body.appendChild(c);
    return c;
  })();

  const toast = document.createElement('div');
  toast.style.cssText = `
    background:#1a1e28;border:1px solid ${colors[type]}44;
    border-left:3px solid ${colors[type]};
    border-radius:8px;padding:12px 16px;
    display:flex;align-items:center;gap:10px;
    min-width:260px;box-shadow:0 4px 20px rgba(0,0,0,0.4);
    animation:slideIn .3s ease;font-size:14px;color:#f1f5f9;
  `;
  toast.innerHTML = `<i class="bi ${icons[type]}" style="color:${colors[type]};font-size:16px;"></i>${msg}`;
  container.appendChild(toast);

  const style = document.createElement('style');
  style.textContent = '@keyframes slideIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}';
  document.head.appendChild(style);

  setTimeout(() => {
    toast.style.animation = 'slideIn .3s ease reverse';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

// ── Confirm delete ──
function confirmDelete(url, name) {
  if (confirm(`ລຶບ "${name}" ອອກ?\nການລຶບບໍ່ສາມາດກູ້ຄືນໄດ້.`)) {
    window.location.href = url;
  }
}

// ── Image preview ──
function initImagePreview(inputId, previewId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  if (!input || !preview) return;
  input.addEventListener('change', () => {
    const file = input.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        preview.src = e.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    }
  });
}

// ── Drag & Drop upload ──
function initDragDrop(areaId, inputId) {
  const area = document.getElementById(areaId);
  const input = document.getElementById(inputId);
  if (!area || !input) return;
  area.addEventListener('click', () => input.click());
  area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('dragover'); });
  area.addEventListener('dragleave', () => area.classList.remove('dragover'));
  area.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('dragover');
    input.files = e.dataTransfer.files;
    input.dispatchEvent(new Event('change'));
  });
}

// ── Auto-dismiss alerts ──
document.querySelectorAll('.alert').forEach(a => {
  setTimeout(() => a.style.display = 'none', 4000);
});
