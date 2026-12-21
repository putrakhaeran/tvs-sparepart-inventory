from typing import Any


def validate_invoice(invoice: dict[str, Any]) -> dict[str, Any]:
    errors = []
    warnings = []

    # 1. Memeriksa informasi utama faktur
    required_fields = [
        "invoice_number",
        "date",
        "supplier"
    ]

    for field in required_fields:
        if not invoice.get(field):
            errors.append(f"Informasi {field} belum terbaca.")

    # 2. Memeriksa daftar barang
    items = invoice.get("items", [])

    if not items:
        errors.append("Tidak ada detail barang yang berhasil dibaca.")

    total_quantity = 0
    total_amount = 0
    used_codes = set()

    for index, item in enumerate(items, start=1):
        prefix = f"Barang ke-{index}"

        code = item.get("code")
        name = item.get("name")
        quantity = item.get("quantity")
        unit_price = item.get("unit_price")
        subtotal = item.get("subtotal")

        if not code:
            errors.append(f"{prefix}: kode sparepart belum terbaca.")

        if not name:
            errors.append(f"{prefix}: nama sparepart belum terbaca.")

        if code:
            if code in used_codes:
                warnings.append(
                    f"{prefix}: kode sparepart {code} muncul lebih dari sekali."
                )
            used_codes.add(code)

        if not isinstance(quantity, int) or quantity <= 0:
            errors.append(f"{prefix}: jumlah barang tidak valid.")
            continue

        if (
                not isinstance(unit_price, int)
                or isinstance(unit_price, bool)
                or unit_price <= 0
            ):
                errors.append(f"{prefix}: harga satuan tidak valid.")
                continue

        if (
                not isinstance(subtotal, int)
                or isinstance(subtotal, bool)
                or subtotal <= 0
            ):
                errors.append(f"{prefix}: subtotal tidak valid.")
                continue

        calculated_subtotal = quantity * unit_price

        if calculated_subtotal != subtotal:
            errors.append(
                f"{prefix}: subtotal tidak sesuai. "
                f"Seharusnya {calculated_subtotal}, "
                f"tetapi terbaca {subtotal}."
            )

        total_quantity += quantity
        total_amount += subtotal

    # 3. Memeriksa kesesuaian total faktur
    if invoice.get("total_quantity") != total_quantity:
        errors.append(
            f"Total kuantitas tidak sesuai. "
            f"Seharusnya {total_quantity}, "
            f"tetapi terbaca {invoice.get('total_quantity')}."
        )

    if invoice.get("total_amount") != total_amount:
        errors.append(
            f"Total pembelian tidak sesuai. "
            f"Seharusnya {total_amount}, "
            f"tetapi terbaca {invoice.get('total_amount')}."
        )

    return {
        "is_valid": len(errors) == 0,
        "errors": errors,
        "warnings": warnings,
        "calculated_total_quantity": total_quantity,
        "calculated_total_amount": total_amount
    }
