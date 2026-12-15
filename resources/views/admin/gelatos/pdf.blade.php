<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Gelato FROSTÉ</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #25232B;
            font-size: 11px;
        }

        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 3px solid #C8B5E2;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 4px;
            color: #25232B;
        }

        .tagline {
            color: #777;
            font-size: 10px;
            margin-top: 5px;
        }

        h2 {
            text-align: center;
            margin: 20px 0 5px;
            font-size: 17px;
        }

        .date {
            text-align: right;
            color: #777;
            margin-bottom: 12px;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #25232B;
            color: white;
            padding: 10px 7px;
            text-align: center;
            font-size: 10px;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px 7px;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #F5F0E8;
        }

        .image {
            width: 65px;
            height: 65px;
            object-fit: cover;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="brand">FROSTÉ.</div>
        <div class="tagline">A Little Scoop of Happiness.</div>
    </div>

    <h2>DAFTAR MENU GELATO</h2>

    <div class="date">
        Dicetak pada: {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="14%">Gambar</th>
                <th width="19%">Nama Gelato</th>
                <th width="29%">Komposisi</th>
                <th width="14%">Harga</th>
                <th width="19%">Kategori</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($gelatos as $index => $gelato)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td class="center">
                        @if ($gelato->gambar && file_exists(public_path('storage/' . $gelato->gambar)))
                            <img
                                class="image"
                                src="{{ public_path('storage/' . $gelato->gambar) }}"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $gelato->nama_gelato }}</td>

                    <td>{{ $gelato->komposisi }}</td>

                    <td class="center">
                        Rp {{ number_format($gelato->harga, 0, ',', '.') }}
                    </td>

                    <td class="center">{{ $gelato->kategori }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data gelato.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} FROSTÉ Gelato. All rights reserved.
    </div>

</body>
</html>
