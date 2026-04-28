@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Tambah Apoteker</h4>

                <form action="{{ route('apoteker.store') }}" method="POST">
                    @csrf

                    <h6 class="mt-2">Data Akun</h6>

                    <div class="form-group">
                        <label>Nama Akun</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password"
                                   class="form-control" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                              <i class="mdi mdi-eye"></i>

                            </button>
                        </div>
                    </div>

                    

                    <hr>

                    <h6>Data Apoteker</h6>

                    <div class="form-group">
                        <label>Nama Apoteker</label>
                        <input type="text" name="nama_apoteker"
                               class="form-control"
                               value="{{ old('nama_apoteker') }}" required>
                    </div>

                    <div class="form-group">
                        <label>No Telpon</label>
                        <input type="number" name="no_telepon"
                            class="form-control"
                            value="{{ old('no_telepon') }}" 
                            maxlength="12"
                            oninput="if(this.value.length > 13) this.value = this.value.slice(0, 13)">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3">{{ old('alamat') }}</textarea>
                    </div>

                    <button class="btn btn-primary mt-3">Simpan</button>
                    <a href="{{ route('apoteker.index') }}" class="btn btn-light mt-3">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>
<script>
                        document.getElementById('togglePassword').addEventListener('click', function() {
                            const passwordInput = document.getElementById('password');
                            const icon = this.querySelector('i');
                            
                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                icon.classList.remove('mdi-eye');
                                icon.classList.add('mdi-eye-off');
                            } else {
                                passwordInput.type = 'password';
                                icon.classList.remove('mdi-eye-off');
                                icon.classList.add('mdi-eye');
                            }
                        });
                    </script>
@endsection
