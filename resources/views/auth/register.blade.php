@include('layout.header')

<body>
            @include('sweetalert::alert')
    
<div class="container-scroller">
  <div class="container-fluid page-body-wrapper full-page-wrapper">
    <div class="content-wrapper d-flex align-items-center auth px-0">
      <div class="row w-100 mx-0">
        <div class="col-lg-4 mx-auto">
          <div class="auth-form-light text-left py-5 px-4 px-sm-5">

            <div style="font-family: 'Inter', 'Segoe UI', Roboto, sans-serif; color: #334155;">

              <div class="text-center mb-5">
                <h2 style="font-weight: 800; letter-spacing: -1px; color: #1e293b; margin-bottom: 0;">
                  SI<span style="color: #4f46e5;">JO</span>
                </h2>
                <p style="font-size: 0.85rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                  Sistem Informasi Jual Obat
                </p>
              </div>

              <div class="mb-4">
                <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px;">
                  Daftar Pelanggan
                </h4>
                <p style="font-size: 0.95rem; color: #64748b; line-height: 1.5;">
                  Silakan lengkapi data untuk membuat akun.
                </p>
              </div>

            </div>

            <form class="pt-2" method="POST" action="{{ route('register.pelanggan.store') }}">
              @csrf

              <div class="form-group">
                <input type="hidden"
                       name="kd_pelanggan"
                       class="form-control form-control-lg"
                       value="{{ $kd_pelanggan }}"
                       readonly>
              </div>

              <div class="form-group">
                <input type="text"
                       name="nm_pelanggan"
                       class="form-control form-control-lg"
                       placeholder="Nama pelanggan"
                       required>
              </div>

              <div class="form-group">
                <input type="text"
                       name="alamat"
                       class="form-control form-control-lg"
                       placeholder="Alamat"
                       required>
              </div>

              <div class="form-group">
                <input type="text"
                       name="kota"
                       class="form-control form-control-lg"
                       placeholder="Kota"
                       required>
              </div>

              <div class="form-group">
                <input type="text"
                       name="telpon"
                       class="form-control form-control-lg"
                       placeholder="No. Telepon"
                       maxlength="13"
                       oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                       required>
              </div>

              <div class="form-group">
                <input type="email"
                       name="email"
                       class="form-control form-control-lg"
                       placeholder="Email"
                       required>
              </div>

              <div class="form-group position-relative">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control form-control-lg"
                       placeholder="Password"
                       required>

                <span onclick="togglePassword()"
                      style="
                        position:absolute;
                        right:15px;
                        top:50%;
                        transform:translateY(-50%);
                        cursor:pointer;
                      ">
                  <i class="mdi mdi-eye" id="eyeIcon"></i>
                </span>
              </div>

              <div class="form-group">
                <input type="password"
                       name="password_confirmation"
                       class="form-control form-control-lg"
                       placeholder="Konfirmasi password"
                       required>
              </div>

              <div class="mt-3 d-grid gap-2">
                <button type="submit"
                        class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn">
                  Daftar
                </button>

                <div class="text-center mt-3">
                  <span class="text-muted" style="font-size:13px;">
                    Sudah punya akun?
                  </span>
                  <a href="{{ route('login') }}"
                     class="ms-1 text-primary"
                     style="font-size:13px; text-decoration:none;">
                    Login
                  </a>
                </div>

              </div>

            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('layout.footer')

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon  = document.getElementById("eyeIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("mdi-eye");
        icon.classList.add("mdi-eye-off");
    } else {
        input.type = "password";
        icon.classList.remove("mdi-eye-off");
        icon.classList.add("mdi-eye");
    }
}
</script>
