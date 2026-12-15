<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | FROSTÉ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --midnight: #25232B;
            --vanilla: #F5F0E8;
            --lavender: #C8B5E2;
            --strawberry: #F2A4B3;
            --pistachio: #B5C5A5;
        }

        body {
            background: var(--vanilla);
            color: var(--midnight);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--midnight);
            color: white;
            padding: 30px 22px;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 4px;
        }

        .brand span {
            color: var(--strawberry);
        }

        .sidebar-link {
            display: block;
            color: #ddd6e5;
            text-decoration: none;
            padding: 13px 15px;
            margin-top: 10px;
            border-radius: 10px;
        }

        .sidebar-link.active,
        .sidebar-link:hover {
            background: var(--lavender);
            color: var(--midnight);
        }

        .main-content {
            padding: 35px;
        }

        .welcome-card {
            background: var(--lavender);
            border-radius: 20px;
            padding: 30px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 18px;
            padding: 25px;
            height: 100%;
        }

        .stat-icon {
            font-size: 30px;
        }

        .logout-link {
            display: block;
            width: 100%;
            margin-top: 10px;
            padding: 13px 15px;
            background: transparent;
            border: none;
            border-radius: 10px;
            color: #ddd6e5;
            text-align: left;
            font-family: Arial, sans-serif;
            font-size: 16px;
            cursor: pointer;
        }

        .logout-link:hover {
            background: var(--strawberry);
            color: var(--midnight);
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h2 class="brand mb-5">FROSTÉ<span>.</span></h2>

            <p class="text-secondary small">MAIN MENU</p>

            <a href="{{ url('/admin/dashboard') }}" class="sidebar-link active">
                ◈ Dashboard
            </a>

            <a href="{{ route('admin.gelatos.index') }}" class="sidebar-link">
                ◈ Manage Gelato
            </a>

            <hr class="border-secondary my-4">

            <p class="text-secondary small">ACCOUNT</p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-link">
                    ↪ Logout
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <p class="text-secondary mb-1">ADMINISTRATION</p>
                    <h3 class="fw-bold mb-0">Dashboard</h3>
                </div>

                <span class="badge rounded-pill text-dark p-2" style="background: var(--pistachio);">
                    Administrator
                </span>
            </div>

            <section class="welcome-card mb-4">
                <h2 class="fw-bold">Welcome to FROSTÉ!</h2>
                <p class="mb-0">
                    Manage your gelato collection and keep spreading
                    a little scoop of happiness.
                </p>
            </section>

            <h5 class="fw-bold mb-3">Overview</h5>

            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon">🍨</div>
                        <p class="text-secondary mt-3 mb-1">Total Gelato</p>
                        <h2 class="fw-bold">{{ $totalGelato }}</h2>
                        <small class="text-secondary">Gelato products available</small>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon">🍓</div>
                        <p class="text-secondary mt-3 mb-1">Categories</p>
                        <h2 class="fw-bold">{{ $totalCategories }}</h2>
                        <small class="text-secondary">Gelato categories</small>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon">✨</div>
                        <p class="text-secondary mt-3 mb-1">Brand</p>
                        <h2 class="fw-bold">FROSTÉ</h2>
                        <small class="text-secondary">A Little Scoop of Happiness</small>
                    </div>
                </div>
            </div>

            <div class="mt-5 text-secondary small">
                &copy; 2026 FROSTÉ Gelato. All rights reserved.
            </div>

        </main>
    </div>
</div>

</body>
</html>
