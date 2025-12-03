@extends('layout.app')
@section('title', 'Edit Data ' . $user->nama)
@section('content')
    <div class="card mb-4">
        <!-- Card Body -->
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4"> <i class="ti ti-user"></i> Edit Data Pengguna {{ $user->nama }}</h5>
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                {{-- Nama Lengkap --}}
                <div class="form-group mb-1">
                    <label class="col-form-label" for="nama" style="font-weight: 500">Nama Lengkap</label>
                    <input id="nama" type="text" class="form-control @error('nama') is-invalid @enderror"
                        name="nama" value="{{ $user->nama }}" required autocomplete="nama" autofocus>
                    @error('nama')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group mb-1">
                    <label class="col-form-label" for="email" style="font-weight: 500">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ $user->email }}" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group mb-1">
                    <label class="col-form-label" for="password" style="font-weight: 500">Password Baru (Opsional)</label>
                    <div class="input-group">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" autocomplete="new-password" onkeyup="cekPassword()">
                        <button type="button" class="input-group-text rounded-end-2" id="showHidePw">
                            <i class="fa fa-eye" aria-hidden="true"></i></button>
                        <div class="invalid-feedback" role="alert" id="password_error">
                        </div>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group mb-1">
                    <label class="col-form-label" for="password-confirm" style="font-weight: 500">Konfirmasi
                        Password</label>
                    <div class="input-group">
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            autocomplete="new-password" onkeyup="cekPassword()">
                        <button type="button" class="input-group-text rounded-end-2" id="showHideConfPw">
                            <i class="fa fa-eye" aria-hidden="true"></i></button>
                        <div class="invalid-feedback" role="alert" id="password_error_confirm">
                        </div>
                    </div>
                </div>

                {{-- No HP --}}
                <div class="form-group mb-1">
                    <label class="col-form-label" for="no_hp" style="font-weight: 500">Nomor HP</label>
                    <input id="no_hp" type="number" class="form-control @error('no_hp') is-invalid @enderror"
                        name="no_hp" value="{{ $user->no_hp }}" required autocomplete="no_hp">
                    @error('no_hp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="col-form-label" for="role" style="font-weight: 500">Role</label>
                    <select id="role" class="form-control @error('role') is-invalid @enderror" name="role"
                        required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="freelancer" {{ $user->role == 'freelancer' ? 'selected' : '' }}>Freelancer
                        </option>
                    </select>
                    @error('role')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Tombol Submit --}}
                <div class="form-group col-12 text-center my-4">
                    <a href="{{ route('user.index') }}" class="btn btn-light text-danger">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#showHidePw').click(function(e) {
            e.preventDefault();
            var pw = $('#password').attr('type');
            if (pw === "password") {
                $('#password').attr('type', 'text');
            } else {
                $('#password').attr('type', 'password')
            }
        });

        $('#showHideConfPw').click(function(e) {
            e.preventDefault();
            var pw = $('#password-confirm').attr('type');
            if (pw === "password") {
                $('#password-confirm').attr('type', 'text');
            } else {
                $('#password-confirm').attr('type', 'password')
            }
        });

        function validasiPassword(password) {
            let temp = ''
            // Cek keberadaan angka
            if (!/\d/.test(password)) {
                temp += '<p class="mb-0"><strong>- Harus memiliki angka</strong></p>';
            }
            // Cek keberadaan huruf kapital
            if (!/[A-Z]/.test(password)) {
                temp += '<p class="mb-0"><strong>- Harus memiliki huruf kapital</strong></p>';
            }

            return temp;
        }

        function cekPassword() {
            var password = $("#password").val();

            let validate = validasiPassword(password);
            if (!validate) {
                $('#password').removeClass('is-invalid');
                $('#password_error').empty();
                $('#register_btn').prop('disabled', false);
            } else {
                $('#password').addClass('is-invalid');
                $('#password_error').html(validate);
                $('#register_btn').prop('disabled', true);
                if (password.length === 0) {
                    $('#password').removeClass('is-invalid');
                    $('#password_error').empty();
                    $('#register_btn').prop('disabled', false);
                }
            }
            var confirm = $("#password-confirm").val();

            if (password != confirm) {
                $('#password-confirm').addClass('is-invalid');
                $('#password_error_confirm').html(`<p class="mb-0"><strong>Password tidak sesuai</strong></p>`);
                $('#register_btn').prop('disabled', true);
                if (confirm.length === 0) {
                    $('#password-confirm').removeClass('is-invalid');
                    $('#password_error_confirm').empty();
                    $('#register_btn').prop('disabled', false);
                }
            } else {
                $('#password-confirm').removeClass('is-invalid');
                $('#password_error_confirm').empty();
                $('#register_btn').prop('disabled', false);
            }
        }
    </script>
@endsection
