document.addEventListener("DOMContentLoaded", function () {
  const viewDashboard = document.getElementById("view-admin-dashboard");
  const viewRekap = document.getElementById("view-rekap-admin");
  const tabDashboard = document.getElementById("tab-admin-dashboard");
  const tabRekap = document.getElementById("tab-rekap");

  function showAdminSection(sectionName) {
    if (sectionName === "rekap") {
      viewDashboard.classList.add("hidden");
      viewRekap.classList.remove("hidden");
      tabDashboard.classList.remove("active");
      tabRekap.classList.add("active");
    } else {
      viewRekap.classList.add("hidden");
      viewDashboard.classList.remove("hidden");
      tabRekap.classList.remove("active");
      tabDashboard.classList.add("active");
    }
  }

  tabDashboard.addEventListener("click", function () {
    showAdminSection("dashboard");
  });

  tabRekap.addEventListener("click", function () {
    showAdminSection("rekap");
  });

  document.getElementById("go-to-rekap-from-hero").addEventListener("click", function () {
    showAdminSection("rekap");
  });

  const cariEl = document.getElementById("cari-pelanggan");
  const kamarEl = document.getElementById("filter-kamar");
  const statusEl = document.getElementById("filter-status");
  const rows = document.querySelectorAll("#body-rekap tr");

  function filterAdmin() {
    const kw = cariEl.value.trim().toLowerCase();
    const km = kamarEl.value;
    const st = statusEl.value;

    rows.forEach(function (row) {
      const cocokKw = kw === "" || row.textContent.toLowerCase().indexOf(kw) !== -1;
      const cocokKm = km === "ALL" || row.getAttribute("data-kamar") === km;
      const cocokSt = st === "ALL" || row.getAttribute("data-status") === st;
      row.style.display = (cocokKw && cocokKm && cocokSt) ? "" : "none";
    });
  }

  cariEl.addEventListener("input", filterAdmin);
  kamarEl.addEventListener("change", filterAdmin);
  statusEl.addEventListener("change", filterAdmin);

  const adminModal = document.getElementById("admin-modal");
  document.querySelectorAll(".btn-detail").forEach(function (btn) {
    btn.addEventListener("click", function () {
      document.getElementById("ad-kode").textContent = this.getAttribute("data-kode");
      document.getElementById("ad-nama").textContent = this.getAttribute("data-nama");
      document.getElementById("ad-kontak").textContent = this.getAttribute("data-kontak");
      document.getElementById("ad-jadwal").textContent = this.getAttribute("data-jadwal");
      document.getElementById("ad-kamar").textContent = this.getAttribute("data-kamar");
      document.getElementById("ad-bayar").textContent = this.getAttribute("data-bayar");
      adminModal.style.display = "flex";
    });
  });

  document.getElementById("close-admin-modal").addEventListener("click", function () {
    adminModal.style.display = "none";
  });

  adminModal.addEventListener("click", function (e) {
    if (e.target === adminModal) {
      adminModal.style.display = "none";
    }
  });
});
