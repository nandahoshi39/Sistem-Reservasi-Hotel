document.addEventListener("DOMContentLoaded", function () {
  const viewDashboard = document.getElementById("view-dashboard");
  const viewRegistrasi = document.getElementById("view-registrasi");
  const tabDashboard = document.getElementById("tab-dashboard");
  const tabRegistrasi = document.getElementById("tab-registrasi");

  function showUserPage(pageName) {
    if (pageName === "registrasi") {
      viewDashboard.classList.add("hidden");
      viewRegistrasi.classList.remove("hidden");
      tabDashboard.classList.remove("active");
      tabRegistrasi.classList.add("active");
      updateRingkasan();
    } else {
      viewRegistrasi.classList.add("hidden");
      viewDashboard.classList.remove("hidden");
      tabRegistrasi.classList.remove("active");
      tabDashboard.classList.add("active");
    }
  }

  tabDashboard.addEventListener("click", function () {
    showUserPage("dashboard");
  });

  tabRegistrasi.addEventListener("click", function () {
    showUserPage("registrasi");
  });

  document.getElementById("go-to-reg-from-hero").addEventListener("click", function () {
    showUserPage("registrasi");
  });

  document.querySelectorAll(".select-room-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const tipeId = this.getAttribute("data-tipe-id");
      document.getElementById("tipe_id").value = tipeId;
      showUserPage("registrasi");
    });
  });

  const rupiah = function (n) {
    return "Rp " + Number(n).toLocaleString("id-ID");
  };

  function updateRingkasan() {
    const nama = document.getElementById("nama_tamu").value.trim() || "Tamu";
    const kamarEl = document.getElementById("tipe_id");
    const opt = kamarEl.options[kamarEl.selectedIndex];
    const namaKamar = opt ? opt.getAttribute("data-nama") : "-";
    const harga = Number(opt ? opt.getAttribute("data-harga") : 0);

    const tglIn = document.getElementById("tanggal_checkin").value;
    const tglOut = document.getElementById("tanggal_checkout").value;

    let malam = 1;
    if (tglIn && tglOut) {
      const d1 = new Date(tglIn + "T00:00:00");
      const d2 = new Date(tglOut + "T00:00:00");
      const selisih = Math.round((d2 - d1) / 86400000);
      malam = selisih > 0 ? selisih : 1;
    }

    const subtotal = harga * malam;
    const pajak = Math.round(subtotal * 0.11);
    const total = subtotal + pajak;

    document.getElementById("rev-nama").textContent = nama;
    document.getElementById("rev-kamar").textContent = namaKamar;
    document.getElementById("rev-durasi").textContent = malam + " Malam";
    document.getElementById("rev-subtotal").textContent = rupiah(subtotal);
    document.getElementById("rev-pajak").textContent = rupiah(pajak);
    document.getElementById("rev-total").textContent = rupiah(total);
  }

  function goToRegStep(stepNum) {
    updateRingkasan();
    document.querySelectorAll(".step-panel").forEach(function (panel, idx) {
      panel.classList.toggle("active", idx + 1 === stepNum);
    });
    document.querySelectorAll(".step-ind").forEach(function (ind, idx) {
      ind.classList.toggle("active", idx + 1 === stepNum);
    });
  }

  document.querySelectorAll("[data-step]").forEach(function (el) {
    el.addEventListener("click", function () {
      goToRegStep(Number(this.getAttribute("data-step")));
    });
  });

  // Perbarui ringkasan otomatis saat tanggal atau tipe kamar berubah
  document.getElementById("tanggal_checkin").addEventListener("change", updateRingkasan);
  document.getElementById("tanggal_checkout").addEventListener("change", updateRingkasan);
  document.getElementById("tipe_id").addEventListener("change", updateRingkasan);
});
