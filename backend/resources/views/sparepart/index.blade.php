
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Sparepart Inventory</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
            color: #333;
        }

        h1 {
            color: #1d3557;
            margin-bottom: 8px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .logout-button {
            background: #e02424;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 9px 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #c81e1e;
        }

        .content {
            background: white;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        .empty-data {
            text-align: center;
            color: #777;
            padding: 25px;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <h1>TVS Sparepart Inventory</h1>
            <p>Sistem Pencatatan Stok Sparepart</p>
        </div>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <span style="margin-right: 12px;">
                    {{ auth()->user()->name }}
                </span>
                <button type="submit" class="logout-button">Logout</button>
            </form>
        @endauth
    </div>

    <div class="content">
        <h2>Daftar Sparepart</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Sparepart</th>
                    <th>Nama Sparepart</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($spareparts as $index => $sparepart)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $sparepart->part_number }}</td>
                        <td>{{ $sparepart->name }}</td>
                        <td>{{ $sparepart->category?->name ?? '-' }}</td>
                        <td>{{ $sparepart->unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-data">
                            Belum ada data sparepart.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
