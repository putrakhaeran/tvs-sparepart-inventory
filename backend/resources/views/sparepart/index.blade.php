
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
        }

        h1 {
            color: #1d3557;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .logout-button {
            background: #e02424;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #c81e1e;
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
                <span style="margin-right: 12px;">{{ auth()->user()->name }}</span>
                <button type="submit" class="logout-button">Logout</button>
            </form>
        @endauth
    </div>

    <h2>Daftar Sparepart</h2>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Sparepart</th>
            <th>Stok</th>
        </tr>

        <tr>
            <td>TVS001</td>
            <td>Oli Mesin</td>
            <td>25</td>
        </tr>

        <tr>
            <td>TVS002</td>
            <td>Filter Udara</td>
            <td>15</td>
        </tr>

        <tr>
            <td>TVS003</td>
            <td>Busi</td>
            <td>30</td>
        </tr>
    </table>

</body>
</html>
