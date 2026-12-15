<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gelato | FROSTÉ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css" rel="stylesheet">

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

        .content-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
        }

        .btn-add {
            background: var(--lavender);
            color: var(--midnight);
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: var(--pistachio);
            color: var(--midnight);
        }

        .btn-export {
            background: var(--midnight);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-weight: bold;
        }

        .btn-export:hover {
            background: #45414d;
            color: white;
        }

        .gelato-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 12px;
        }

        .table th {
            background: var(--midnight);
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-edit {
            background: var(--pistachio);
            color: var(--midnight);
        }

        .btn-delete {
            background: var(--strawberry);
            color: var(--midnight);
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
                <button type="submit" class="logout-link">
                    ↪ Logout
                </button>
            </form>
        </aside>
        <main class="col-md-9 col-lg-10 main-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <p class="text-secondary mb-1">PRODUCT MANAGEMENT</p>
                    <h3 class="fw-bold mb-0">Manage Gelato</h3>
                    <p class="text-secondary mt-2 mb-0">
                        Manage your delicious gelato collection.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.gelatos.create') }}" class="btn btn-add">
                        + Add New Gelato
                    </a>

                    <a href="{{ route('admin.gelatos.export.pdf') }}" class="btn btn-export">
                        Export PDF
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="content-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Gelato Collection</h5>
                    <span class="badge rounded-pill text-dark p-2"
                          style="background: var(--pistachio);">
                        Total: {{ $gelatos->count() }} Products
                    </span>
                </div>
                <div class="table-responsive">
                    <table id="gelatoTable" class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Image</th>
                                <th>Gelato Name</th>
                                <th>Composition</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($gelatos as $gelato)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <img
                                            src="{{ route('gelato.image', basename($gelato->gambar)) }}"
                                            alt="{{ $gelato->nama_gelato }}"
                                            class="gelato-image"
                                        >
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $gelato->nama_gelato }}
                                    </td>

                                    <td>{{ $gelato->komposisi }}</td>

                                    <td>
                                        Rp {{ number_format($gelato->harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge rounded-pill text-dark"
                                            style="background: var(--lavender);">
                                            {{ $gelato->kategori }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.gelatos.edit', $gelato->id) }}"
                                            class="btn btn-sm btn-edit">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.gelatos.destroy', $gelato->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus gelato ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-delete">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-5 text-secondary small">
                &copy; 2026 FROSTÉ Gelato. All rights reserved.
            </div>
        </main>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#gelatoTable', {
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data gelato',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Selanjutnya'
                }
            }
        });
    });
</script>


</body>
</html>