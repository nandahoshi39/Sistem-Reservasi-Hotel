<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GBB International Hotel — Dashboard Admin</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav class="navbar">
    <div class="nav-inner">
      <div class="brand">GBB International Hotel (Admin)</div>

      <div class="nav-menu">
        <button type="button" class="nav-btn active" id="tab-admin-dashboard">Ringkasan</button>
        <button type="button" class="nav-btn" id="tab-rekap">Rekap Reservasi</button>
      </div>

      <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" class="btn-logout">Keluar</button>
      </form>
    </div>
  </nav>

  @if (session('success'))
    <div class="container" style="padding-bottom:0;">
      <div class="info-box" style="display:block;">
        {{ session('success') }}
      </div>
    </div>
  @endif

  <!-- 1. RINGKASAN ADMIN -->
  <div id="view-admin-dashboard" class="container">
    <div class="header-center">
      <div class="badge-dark">Panel Administrator</div>
      <h1>Dashboard Operasional Hotel</h1>
      <p class="subtitle">Pantau okupansi kamar dan transaksi tamu secara real-time</p>
    </div>

    <section class="hero-card">
      <span style="font-size:11px;font-weight:700;color:#fde68a;letter-spacing:1px;text-transform:uppercase;">Manajemen Basis Data Hotel</span>
      <h2>Selamat Bertugas, {{ Auth::user()->name ?? 'Admin' }}</h2>
      <p>Periksa daftar reservasi masuk, verifikasi pembayaran, dan perbarui status check-in/check-out tamu.</p>
      <button type="button" class="btn-gold-pill" id="go-to-rekap-from-hero">Buka Rekap Reservasi &rarr;</button>
    </section>

    <section class="stats-grid">
      <div class="stat-box">
        <div class="stat-label">Total Reservasi</div>
        <div class="stat-val">{{ $reservasiList->count() }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Kamar Tersedia</div>
        <div class="stat-val">{{ $kamarTersedia }} / {{ $totalKamar }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-val">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Tamu Aktif</div>
        <div class="stat-val">{{ $reservasiList->whereIn('status_reservasi', ['Confirmed', 'Checked-In'])->count() }}</div>
      </div>
    </section>
  </div>

  <!-- 2. REKAP RESERVASI ADMIN -->
  <div id="view-rekap-admin" class="container hidden">
    <div class="header-center">
      <div class="badge-dark">Data Transaksi</div>
      <h1>Rekapitulasi Reservasi Tamu</h1>
      <p class="subtitle">Filter berdasarkan nama tamu, tipe kamar, atau status reservasi</p>
    </div>

    <div class="card">
      <div class="form-grid" style="margin-bottom:16px;">
        <div class="form-group">
          <label for="cari-pelanggan">Cari Nama / NIK / Kode</label>
          <input type="text" id="cari-pelanggan" placeholder="Ketik kata kunci...">
        </div>
        <div class="form-group">
          <label for="filter-kamar">Filter Tipe Kamar</label>
          <select id="filter-kamar">
            <option value="ALL">Semua Tipe Kamar</option>
            @foreach ($tipeKamar as $tipe)
              <option value="{{ $tipe->nama_tipe }}">{{ $tipe->nama_tipe }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="filter-status">Filter Status</label>
          <select id="filter-status">
            <option value="ALL">Semua Status</option>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Checked-In">Checked-In</option>
            <option value="Checked-Out">Checked-Out</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
      </div>

      <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13.5px;text-align:left;">
          <thead>
            <tr style="border-bottom:2px solid #e2e8f0;color:#475569;">
              <th style="padding:10px;">Kode</th>
              <th style="padding:10px;">Nama Tamu</th>
              <th style="padding:10px;">Kamar</th>
              <th style="padding:10px;">Check-in / Out</th>
              <th style="padding:10px;">Total Biaya</th>
              <th style="padding:10px;">Status</th>
              <th style="padding:10px;">Aksi</th>
            </tr>
          </thead>
          <tbody id="body-rekap">
            @forelse ($reservasiList as $res)
              @php
                $kode = 'RSV-' . str_pad($res->reservasi_id, 4, '0', STR_PAD_LEFT);
                $namaTipe = $res->kamar->tipeKamar->nama_tipe ?? '-';
                $noKamar = $res->kamar->nomor_kamar ?? '-';
                $bayarInfo = $res->pembayaran->first();
                $teksBayar = $bayarInfo ? ($bayarInfo->metode_bayar . ' (' . $bayarInfo->status_bayar . ')') : 'Belum ada data';
              @endphp
              <tr style="border-bottom:1px solid #e2e8f0;"
                  data-kamar="{{ $namaTipe }}"
                  data-status="{{ $res->status_reservasi }}">
                <td style="padding:10px;font-weight:700;">{{ $kode }}</td>
                <td style="padding:10px;">{{ $res->tamu->nama_tamu ?? '-' }}</td>
                <td style="padding:10px;">{{ $namaTipe }} (#{{ $noKamar }})</td>
                <td style="padding:10px;">{{ $res->tanggal_checkin }} s/d {{ $res->tanggal_checkout }}</td>
                <td style="padding:10px;">Rp {{ number_format($res->total_biaya, 0, ',', '.') }}</td>
                <td style="padding:10px;"><strong>{{ $res->status_reservasi }}</strong></td>
                <td style="padding:10px;display:flex;gap:6px;flex-wrap:wrap;">
                  <button type="button"
                          class="btn-primary btn-detail"
                          style="padding:6px 10px;font-size:12px;width:auto;"
                          data-kode="{{ $kode }}"
                          data-nama="{{ $res->tamu->nama_tamu ?? '-' }} (NIK: {{ $res->tamu->nik ?? '-' }})"
                          data-kontak="{{ $res->tamu->no_hp ?? '-' }} / {{ $res->tamu->email ?? '-' }}"
                          data-jadwal="{{ $res->tanggal_checkin }} s/d {{ $res->tanggal_checkout }}"
                          data-kamar="{{ $namaTipe }} — Kamar {{ $noKamar }}"
                          data-bayar="Rp {{ number_format($res->total_biaya, 0, ',', '.') }} — {{ $teksBayar }}">
                    Detail
                  </button>

                  <form method="POST" action="{{ route('admin.reservasi.status', $res->reservasi_id) }}" style="display:inline-flex;gap:4px;">
                    @csrf
                    @method('PATCH')
                    <select name="status_reservasi" onchange="this.form.submit()" style="padding:5px;font-size:12px;border-radius:6px;border:1px solid #cbd5e1;">
                      @foreach (['Pending', 'Confirmed', 'Checked-In', 'Checked-Out', 'Cancelled'] as $st)
                        <option value="{{ $st }}" {{ $res->status_reservasi === $st ? 'selected' : '' }}>{{ $st }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="padding:16px;text-align:center;color:#64748b;">Belum ada data reservasi masuk.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- MODAL DETAIL ADMIN -->
  <div id="admin-modal" class="modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.55);align-items:center;justify-content:center;z-index:50;">
    <div class="card" style="max-width:460px;width:92%;margin:auto;">
      <h3 style="margin-top:0;">Detail Reservasi <span id="ad-kode"></span></h3>
      <p><strong>Tamu:</strong> <span id="ad-nama"></span></p>
      <p><strong>Kontak:</strong> <span id="ad-kontak"></span></p>
      <p><strong>Jadwal:</strong> <span id="ad-jadwal"></span></p>
      <p><strong>Kamar:</strong> <span id="ad-kamar"></span></p>
      <p><strong>Pembayaran:</strong> <span id="ad-bayar"></span></p>
      <button type="button" class="btn-primary" id="close-admin-modal" style="margin-top:12px;">Tutup</button>
    </div>
  </div>

  <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
