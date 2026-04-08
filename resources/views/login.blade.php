<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Informasi Farmasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            height:100vh;
            background: linear-gradient(135deg,#0d6efd,#6ea8fe);
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: 'Poppins';
        }

        .login-card{
            width:400px;
            border:none;
            border-radius:15px;
        }

        .logo{
            width:70px;
        }

        .form-control{
            border-radius:10px;
        }

        .btn-login{
            border-radius:10px;
            padding:10px;
            font-weight:500;
        }
    </style>
</head>

<body>

<div class="card shadow-lg login-card">
    <div class="card-body p-4">

        <div class="text-center mb-4">
            <img src="{{ asset('img/logo-tf.png') }}" class="logo mb-2">
            <h4>Sistem Informasi Farmasi</h4>
            <small class="text-muted">Teknologi Farmasi</small>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                Login
            </button>

        </form>

    </div>
</div>

</body>
</html>