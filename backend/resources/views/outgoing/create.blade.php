<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Barang Keluar - TVS Sparepart Inventory</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
            color: #333;
        }

        h1 {
            color: #1d3557;
            margin-bottom: 6px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .nav-link {
            text-decoration: none;
            background: #64748b;
            color: #fff;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 14px;
        }

        .content {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            max-width: 900px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        select,
        input[type="number"],
        input[type="text"],
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr auto;
            gap: 10px;
            align-items: end;
            margin-bottom: 12px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .btn-primary {
            background: #1d3557;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-secondary {
            background: #0284c7;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 13px;
            cursor: pointer;
            margin-bottom: 14px;
        }

        .btn-remove {
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 9px 11px;
            cursor: pointer;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error-box ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <h1>Ajukan Permintaan Barang Keluar</h1>
            <p>Permintaan baru disimpan berstatus PENDING (stok belum terpotong)</p>
        </div>

        <a href="{{ route('outgoing.index') }}" class="nav-link">Kembali ke Daftar</a>
    </div>

    <div class="content">
        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali input berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('outgoing.store') }}">
            @csrf

            <div class="form-group">
                <label for="department_id">Departemen Tujuan</label>
                <select name="department_id" id="department_id" required>
                    <option value="">-- Pilih Departemen --</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>
                            {{ $dept->department_code }} - {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Catatan Permintaan (Opsional)</label>
                <textarea name="notes" id="notes" rows="2" placeholder="Keperluan unit / catatan tambahan...">{{ old('notes') }}</textarea>
            </div>

            <label>Daftar Sparepart Diminta</label>
            <div id="items-container">
                @php
                    $oldItems = old('items', [
                        ['sparepart_id' => '', 'quantity_requested' => 1, 'notes' => ''],
                    ]);
                @endphp

                @foreach ($oldItems as $idx => $oldItem)
                    <div class="item-row">
                        <div>
                            <label>Sparepart (Stok Tersedia)</label>
                            <select name="items[{{ $idx }}][sparepart_id]" required>
                                <option value="">-- Pilih Sparepart --</option>
                                @foreach ($spareparts as $part)
                                    @php
                                        $totalStock = $part->inventories->sum('quantity');
                                    @endphp
                                    <option
                                        value="{{ $part->id }}"
                                        @selected(($oldItem['sparepart_id'] ?? '') == $part->id)
                                    >
                                        {{ $part->part_number }} - {{ $part->name }} (Stok: {{ $totalStock }} {{ $part->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Jumlah Diminta</label>
                            <input
                                type="number"
                                name="items[{{ $idx }}][quantity_requested]"
                                min="1"
                                value="{{ $oldItem['quantity_requested'] ?? 1 }}"
                                required
                            >
                        </div>

                        <div>
                            <label>Catatan Item</label>
                            <input
                                type="text"
                                name="items[{{ $idx }}][notes]"
                                value="{{ $oldItem['notes'] ?? '' }}"
                                placeholder="Opsional"
                            >
                        </div>

                        <button type="button" class="btn-remove" onclick="removeItemRow(this)">Hapus</button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn-secondary" onclick="addItemRow()">+ Tambah Baris Sparepart</button>

            <div>
                <button type="submit" class="btn-primary">Simpan Permintaan</button>
            </div>
        </form>
    </div>

    <script>
        let rowIndex = {{ count($oldItems) }};

        function addItemRow() {
            const container = document.getElementById('items-container');
            const firstRow = container.querySelector('.item-row');
            const clone = firstRow.cloneNode(true);

            clone.querySelectorAll('select, input').forEach((el) => {
                const name = el.getAttribute('name');
                if (!name) return;
                el.setAttribute('name', name.replace(/items\[\d+\]/, `items[${rowIndex}]`));

                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else if (el.type === 'number') {
                    el.value = 1;
                } else {
                    el.value = '';
                }
            });

            container.appendChild(clone);
            rowIndex++;
        }

        function removeItemRow(btn) {
            const container = document.getElementById('items-container');
            const rows = container.querySelectorAll('.item-row');
            if (rows.length > 1) {
                btn.closest('.item-row').remove();
            }
        }
    </script>

</body>
</html>