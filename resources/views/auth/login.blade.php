<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | FROSTÉ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    110deg,
                    rgba(18, 32, 49, .35),
                    rgba(18, 32, 49, .12),
                    rgba(18, 32, 49, .35)
                ),
                url('/images/login-background.jpeg') center center / cover no-repeat;

            background-attachment: fixed;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 42px;
            border-radius: 22px;

            background: rgba(248, 249, 250, .93);
            border: 1px solid rgba(255, 255, 255, .8);

            box-shadow: 0 20px 60px rgba(10, 25, 43, .25);
            backdrop-filter: blur(12px);
        }

        .brand {
            color: #17263B;
            font-size: 40px;
            font-weight: 800;
            letter-spacing: 6px;
            margin-bottom: 5px;
        }

        .scoop {
            color: #8995A2;
        }

        .subtitle {
            color: #687584;
            font-family: Georgia, serif;
            font-style: italic;
            font-size: 15px;
        }

        .welcome-title {
            color: #17263B;
        }

        .form-label {
            color: #263A53;
        }

        .form-control {
            padding: 13px;
            border-radius: 10px;
            border: 1px solid #D0D6DC;
            background: #FFFFFF;
        }

        .form-control:focus {
            border-color: #647589;
            box-shadow: 0 0 0 .2rem rgba(100, 117, 137, .15);
        }

        .btn-login {
            padding: 13px;
            border-radius: 10px;
            border: 1px solid #17263B;

            color: #FFFFFF;
            background: linear-gradient(110deg, #17263B, #344B66);

            font-weight: 600;
            transition: .3s ease;
        }

        .btn-login:hover {
            color: #FFFFFF;
            background: linear-gradient(110deg, #344B66, #17263B);
            transform: translateY(-2px);
        }

        .btn-home {
            display: block;
            width: 100%;
            padding: 11px;
            margin-top: 12px;

            color: #263A53;
            background: transparent;
            border: 1px solid #AEB8C2;
            border-radius: 10px;

            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: .3s ease;
        }

        .btn-home:hover {
            color: #FFFFFF;
            background: #263A53;
            border-color: #263A53;
        }

        .copyright {
            color: #7A8795;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 23px;
            }

            .brand {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <h1 class="brand">FROSTÉ<span class="scoop">.</span></h1>

            <p class="subtitle">
                A Little Scoop of Happiness.
            </p>

            <h5 class="welcome-title mt-4 fw-bold">
                Welcome Back!
            </h5>

            <p class="text-secondary small">
                Login to your admin account
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter your username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login to Dashboard
            </button>

            <a href="{{ route('home') }}" class="btn-home">
                ← Back to Home
            </a>
        </form>

        <p class="text-center copyright mt-4 mb-0">
            &copy; 2026 FROSTÉ Gelato. All rights reserved.
        </p>

    </div>

</body>
</html>
