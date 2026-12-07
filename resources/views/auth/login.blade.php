<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Paragraf Coffee & Eatery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F7F7F5;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 38px;
            border-radius: 18px;
            border: 1px solid #E8E7E2;
            box-shadow: 0 10px 35px rgba(0,0,0,.05);
        }

        .brand {
            color: #353631;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .subtitle {
            color: #77766E;
            font-size: 14px;
        }

        .form-control {
            padding: 12px;
            border-color: #E8E7E2;
            border-radius: 9px;
        }

        .form-control:focus {
            border-color: #77766E;
            box-shadow: none;
        }

        .btn-login {
            background: #353631;
            color: #fff;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #55564F;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <h3 class="brand">PARAGRAF</h3>
            <p class="subtitle">Coffee & Eatery</p>

            <hr>

            <h5 class="mt-3">Login Pegawai</h5>
            <p class="subtitle">
                Silakan masuk menggunakan akun Anda.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-check mb-4">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="form-check-input"
                    id="remember"
                >

                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="subtitle">
                Paragraf Coffee & Eatery &copy; {{ date('Y') }}
            </small>
        </div>

    </div>

</body>
</html>
