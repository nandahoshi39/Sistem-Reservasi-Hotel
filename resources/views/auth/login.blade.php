<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GBB International Hotel — Login Sistem</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <div class="container login-wrap">
    <div class="header-center">
      <div class="badge-dark">Portal Akses Hotel</div>
      <h1>Login Sistem Reservasi</h1>
      <p class="subtitle">Masuk sebagai Tamu atau Admin untuk mengelola reservasi</p>
    </div>

    <div class="card">
      @if ($errors->any())
        <div class="info-box" style="display:block;background:#fee2e2;color:#991b1b;margin-bottom:14px;">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
          <label for="login_email">Alamat Email</label>
          <input type="email" id="login_email" name="email" value="{{ old('email') }}" placeholder="contoh: budi@email.com" required autofocus>
        </div>

        <div class="form-group">
          <label for="login_pass">Password</label>
          <div class="password-wrap">
            <input type="password" id="login_pass" name="password" placeholder="Masukkan password" required>
            <button type="button" class="toggle-password" id="toggle-pass-btn" aria-label="Tampilkan atau sembunyikan password">
              <svg id="icon-eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
              <svg id="icon-eye-closed" class="hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-primary">Login</button>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const inputPass = document.getElementById("login_pass");
      const togglePassBtn = document.getElementById("toggle-pass-btn");
      const iconEyeOpen = document.getElementById("icon-eye-open");
      const iconEyeClosed = document.getElementById("icon-eye-closed");

      if (togglePassBtn && inputPass) {
        togglePassBtn.addEventListener("click", function () {
          const isHidden = inputPass.type === "password";
          inputPass.type = isHidden ? "text" : "password";
          iconEyeOpen.classList.toggle("hidden", isHidden);
          iconEyeClosed.classList.toggle("hidden", !isHidden);
        });
      }
    });
  </script>
</body>
</html>
