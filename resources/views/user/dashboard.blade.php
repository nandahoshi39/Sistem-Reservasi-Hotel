<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GBB International Hotel — Dashboard &amp; Reservasi Tamu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav class="navbar" id="main-navbar">
    <div class="nav-inner">
      <div class="brand">GBB International Hotel</div>

      <div class="nav-menu">
        <button type="button" class="nav-btn active" id="tab-dashboard">Dashboard</button>
        <button type="button" class="nav-btn" id="tab-registrasi">Registrasi Pemesanan</button>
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

  @if ($errors->any())
    <div class="container" style="padding-bottom:0;">
      <div class="info-box" style="display:block;background:#fee2e2;color:#991b1b;">
        <strong>Gagal memproses reservasi:</strong>
        <ul style="margin:6px 0 0 18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  <!-- 1. DASHBOARD USER -->
  <div id="view-dashboard" class="container">
    <div class="header-center">
      <div class="badge-dark">Area Tamu / User</div>
      <h1>Dashboard Hotel</h1>
      <p class="subtitle">GBB International Hotel, Bandung</p>
    </div>

    <section class="hero-card">
      <span style="font-size:11px;font-weight:700;color:#fde68a;letter-spacing:1px;text-transform:uppercase;">Boutique Stay &amp; Reservation</span>
      <h2>Selamat Datang, {{ Auth::user()->name ?? 'Tamu' }}</h2>
      <p>Lihat informasi ketersediaan kamar dan fasilitas hotel, lalu lanjutkan ke Registrasi Pemesanan.</p>
      <button type="button" class="btn-gold-pill" id="go-to-reg-from-hero">Mulai Registrasi Pemesanan &rarr;</button>
    </section>

    <section class="stats-grid">
      <div class="stat-box">
        <div class="stat-label">Kamar Tersedia</div>
        <div class="stat-val">{{ $tipeKamar->sum('kamar_tersedia') }} Unit</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Rating Tamu</div>
        <div class="stat-val">4.9 / 5.0</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">PPN &amp; Layanan</div>
        <div class="stat-val">11%</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Check-in / Out</div>
        <div class="stat-val">14:00 / 12:00</div>
      </div>
    </section>

    <section class="rooms-grid">
      @foreach ($tipeKamar as $tipe)
        <div class="room-card">
          <div>
            <strong>{{ $tipe->nama_tipe }}</strong>
            <div class="room-price">Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }} / Malam</div>
            <p class="room-desc">{{ $tipe->fasilitas }} (Maks. {{ $tipe->kapasitas_maks }} Tamu • Tersedia: {{ $tipe->kamar_tersedia }} kamar)</p>
          </div>
          <button type="button"
                  class="btn-primary select-room-btn"
                  data-tipe-id="{{ $tipe->tipe_id }}"
                  {{ $tipe->kamar_tersedia < 1 ? 'disabled' : '' }}>
            {{ $tipe->kamar_tersedia > 0 ? 'Pilih Kamar' : 'Penuh' }}
          </button>
        </div>
      @endforeach
    </section>

    <section class="facility-panel">
      <strong>Fasilitas Unggulan Hotel</strong>
      <div class="facility-list">
        <span class="facility-pill">Kolam Renang</span>
        <span class="facility-pill">Restoran &amp; Kopi</span>
        <span class="facility-pill">Wi-Fi Gratis</span>
        <span class="facility-pill">Parkir Luas</span>
        <span class="facility-pill">Resepsionis 24 Jam</span>
      </div>
    </section>
  </div>

  <!-- 2. REGISTRASI PEMESANAN USER -->
  <div id="view-registrasi" class="container narrow hidden">
    <div class="header-center">
      <div class="badge-dark">Registrasi Pemesanan</div>
      <h1>Formulir Reservasi Kamar</h1>
      <p class="subtitle">GBB International Hotel, Bandung</p>
    </div>

    <div class="stepper">
      <div class="step-ind active" data-step="1">1. Kamar &amp; Jadwal</div>
      <div class="step-ind" data-step="2">2. Data Tamu</div>
      <div class="step-ind" data-step="3">3. Ringkasan &amp; Bayar</div>
    </div>

    <div class="card">
      <form id="form-pemesanan" method="POST" action="{{ route('reservasi.store') }}">
        @csrf

        <!-- BAGIAN 1 -->
        <div class="step-panel active" id="reg-step-1">
          <div class="section-heading">
            <span>Bagian 1 dari 3</span>
            <h2>Pilih Kamar &amp; Jadwal Menginap</h2>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="tanggal_checkin">Tanggal Check-in</label>
              <input type="date" id="tanggal_checkin" name="tanggal_checkin" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
              <label for="tanggal_checkout">Tanggal Check-out</label>
              <input type="date" id="tanggal_checkout" name="tanggal_checkout" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>
            <div class="form-group">
              <label for="tipe_id">Tipe Kamar</label>
              <select id="tipe_id" name="tipe_id" required>
                @foreach ($tipeKamar as $tipe)
                  <option value="{{ $tipe->tipe_id }}"
                          data-nama="{{ $tipe->nama_tipe }}"
                          data-harga="{{ $tipe->harga_per_malam }}">
                    {{ $tipe->nama_tipe }} (Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }}/malam)
                  </option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="jumlah_dewasa">Jumlah Dewasa</label>
              <input type="number" id="jumlah_dewasa" name="jumlah_dewasa" value="2" min="1" max="10" required>
            </div>
            <div class="form-group">
              <label for="jumlah_anak">Jumlah Anak</label>
              <input type="number" id="jumlah_anak" name="jumlah_anak" value="0" min="0" max="10" required>
            </div>
          </div>

          <div class="nav-buttons">
            <button type="button" class="btn-next" data-step="2">Next &rarr;</button>
          </div>
        </div>

        <!-- BAGIAN 2 -->
        <div class="step-panel" id="reg-step-2">
          <div class="section-heading">
            <span>Bagian 2 dari 3</span>
            <h2>Data Diri Tamu (Sesuai Skema Database)</h2>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="nama_tamu">Nama Lengkap (Sesuai KTP)</label>
              <input type="text" id="nama_tamu" name="nama_tamu" value="{{ Auth::user()->name ?? '' }}" placeholder="Contoh: Budi Santoso" required>
            </div>
            <div class="form-group">
              <label for="nik">NIK (16 Digit)</label>
              <input type="text" id="nik" name="nik" maxlength="16" placeholder="Contoh: 3273010101010001" required>
            </div>
            <div class="form-group">
              <label for="no_hp">No. Telepon / WhatsApp</label>
              <input type="text" id="no_hp" name="no_hp" maxlength="15" placeholder="Contoh: 081234567890" required>
            </div>
            <div class="form-group">
              <label for="email">Alamat Email</label>
              <input type="email" id="email" name="email" value="{{ Auth::user()->email ?? '' }}" placeholder="Contoh: budi@email.com" required>
            </div>
            <div class="form-group">
              <label for="jalan">Alamat Jalan</label>
              <input type="text" id="jalan" name="jalan" placeholder="Contoh: Jl. Asia Afrika No. 10" required>
            </div>
            <div class="form-group">
              <label for="kota">Kota / Kabupaten</label>
              <input type="text" id="kota" name="kota" placeholder="Contoh: Bandung" required>
            </div>
            <div class="form-group">
              <label for="provinsi">Provinsi</label>
              <input type="text" id="provinsi" name="provinsi" placeholder="Contoh: Jawa Barat" required>
            </div>
          </div>

          <div class="form-group">
            <label for="catatan_tambahan">Catatan Tambahan (Opsional)</label>
            <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3" placeholder="Contoh: Bebas asap rokok, perkiraan tiba pukul 14:30"></textarea>
          </div>

          <div class="nav-buttons">
            <button type="button" class="btn-prev" data-step="1">&larr; Prev</button>
            <button type="button" class="btn-next" data-step="3">Next &rarr;</button>
          </div>
        </div>

        <!-- BAGIAN 3 -->
        <div class="step-panel" id="reg-step-3">
          <div class="section-heading">
            <span>Bagian 3 dari 3</span>
            <h2>Ringkasan Biaya &amp; Pembayaran</h2>
          </div>

          <div class="summary-box">
            <div class="summary-row"><span>Nama Tamu</span><strong id="rev-nama">-</strong></div>
            <div class="summary-row"><span>Tipe Kamar</span><strong id="rev-kamar">-</strong></div>
            <div class="summary-row"><span>Durasi Menginap</span><strong id="rev-durasi">1 Malam</strong></div>
            <div class="summary-divider"></div>
            <div class="summary-row"><span>Subtotal</span><span id="rev-subtotal">Rp 0</span></div>
            <div class="summary-row"><span>Pajak &amp; Layanan (11%)</span><span id="rev-pajak">Rp 0</span></div>
            <div class="summary-divider"></div>
            <div class="summary-total"><span>Total Pembayaran</span><span id="rev-total">Rp 0</span></div>
          </div>

          <div class="form-group">
            <label for="metode_bayar">Metode Pembayaran</label>
            <select id="metode_bayar" name="metode_bayar" required>
              <option value="Transfer Bank">Transfer Bank</option>
              <option value="QRIS">QRIS</option>
              <option value="Kartu Kredit">Kartu Kredit</option>
              <option value="Tunai">Tunai</option>
            </select>
          </div>

          <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:normal;cursor:pointer;">
            <input type="checkbox" id="setuju_syarat" required> Saya menyetujui Syarat &amp; Ketentuan pemesanan hotel.
          </label>

          <div class="nav-buttons">
            <button type="button" class="btn-prev" data-step="2">&larr; Prev</button>
            <button type="submit" class="btn-next" id="btn-konfirmasi-pesanan">Konfirmasi &amp; Bayar</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/user.js') }}"></script>
</body>
</html>
