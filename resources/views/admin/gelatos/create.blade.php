<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Gelato | FROSTÉ</title>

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
            padding: 30px 22px;
        }

        .brand {
            color: white;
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

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--lavender);
            color: var(--midnight);
        }

        .main-content {
            padding: 35px;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            max-width: 850px;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-save {
            background: var(--lavender);
            color: var(--midnight);
            border: none;
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: bold;
        }

        .btn-save:hover {
            background: var(--pistachio);
        }

        .btn-cancel {
            background: #e8e5e9;
            color: var(--midnight);
            border-radius: 10px;
            padding: 12px 25px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px;
            }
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
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h2 class="brand mb-5">FROSTÉ<span>.</span></h2>
            <p class="text-secondary small">MAIN MENU</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                ◈ Dashboard
            </a>
            <a href="{{ route('admin.gelatos.index') }}" class="sidebar-link active">
                ◈ Manage Gelato
            </a>
            <hr class="border-secondary my-4">
            <p class="text-secondary small">ACCOUNT</p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <<button type="submit" class="logout-link">
                    ↪ Logout
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">
                <p class="text-secondary mb-1">PRODUCT MANAGEMENT</p>
                <h3 class="fw-bold">Add New Gelato</h3>
                <p class="text-secondary">
                    Add a new flavor to your FROSTÉ collection.
                </p>
            </div>

            <div class="form-card shadow-sm">

                <h5 class="fw-bold mb-4">Gelato Information</h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.gelatos.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gelato Image</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp"
                               required>
                        <small class="text-secondary">
                            JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gelato Name</label>
                        <input type="text"
                               name="nama_gelato"
                               class="form-control"
                               value="{{ old('nama_gelato') }}"
                               placeholder="Enter gelato name..."
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Composition</label>
                        <textarea name="komposisi"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe the ingredients..."
                                  required>{{ old('komposisi') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (Rp)</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ old('harga') }}"
                               min="0"
                               step="1"
                               placeholder="Example: 35000"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Choose a category</option>
                            <option value="Classic" {{ old('kategori') == 'Classic' ? 'selected' : '' }}>Classic</option>
                            <option value="Fruity" {{ old('kategori') == 'Fruity' ? 'selected' : '' }}>Fruity</option>
                            <option value="Chocolate" {{ old('kategori') == 'Chocolate' ? 'selected' : '' }}>Chocolate</option>
                            <option value="Nutty" {{ old('kategori') == 'Nutty' ? 'selected' : '' }}>Nutty</option>
                            <option value="Special Edition" {{ old('kategori') == 'Special Edition' ? 'selected' : '' }}>Special Edition</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-save">
                            Save Gelato
                        </button>

                        <a href="{{ route('admin.gelatos.index') }}"
                           class="btn btn-cancel">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

            <div class="mt-5 text-secondary small">
                &copy; 2026 FROSTÉ Gelato. All rights reserved.
            </div>

        </main>
    </div>
</div>

</body>
</html>
