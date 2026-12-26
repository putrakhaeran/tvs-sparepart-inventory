import re
from typing import Any


def clean_currency(value: str) -> int:
    text = str(value).strip()
    # Hapus desimal Rupiah di akhir seperti ",00" atau ".00" agar nominal tidak membesar 100x
    text = re.sub(r"[,\.]00\s*$", "", text)
    number = re.sub(r"[^0-9]", "", text)
    return int(number) if number else 0


def parse_quantity(value: str) -> int | None:
    text = str(value).strip()
    match = re.match(r"^(\d+)(?:\s*(?:pcs|unit|buah|set|botol|box|dus))?$", text, re.IGNORECASE)
    if match:
        return int(match.group(1))
    return None


def looks_like_currency(value: str) -> bool:
    text = str(value).strip()
    if not re.search(r"\d", text):
        return False

    # Terima "Rp 25.000", "rp25.000", "25.000", "25,000", "25000", "25.000,00"
    cleaned = re.sub(r"^(?:rp|r[o0])\.?\s*", "", text, flags=re.IGNORECASE)
    return bool(re.match(r"^\d{1,3}(?:[.,]\d{3})*(?:[.,]\d{2})?$|^\d+$", cleaned))


def _find_value_on_same_row_or_next(
    elements: list[dict[str, Any]],
    index: int,
    validator,
) -> str | None:
    current = elements[index]
    tolerance = max(18.0, current["height"] * 0.85)

    same_row_right = [
        el for el in elements
        if el is not current
        and el["x"] > current["x"]
        and abs(el["y"] - current["y"]) <= tolerance
        and validator(el["text"])
    ]
    if same_row_right:
        nearest = min(same_row_right, key=lambda el: el["x"] - current["x"])
        return nearest["text"]

    if index + 1 < len(elements) and validator(elements[index + 1]["text"]):
        return elements[index + 1]["text"]

    return None


def parse_invoice(result: dict[str, Any]) -> dict[str, Any]:
    texts = result.get("rec_texts", [])
    boxes = result.get("rec_boxes", [])

    elements = []

    for text, box in zip(texts, boxes):
        if box is None:
            continue

        if hasattr(box, "tolist"):
            box = box.tolist()

        x1, y1, x2, y2 = box

        elements.append({
            "text": str(text).strip(),
            "x": (float(x1) + float(x2)) / 2,
            "y": (float(y1) + float(y2)) / 2,
            "height": float(y2) - float(y1),
        })

    invoice = {
        "invoice_number": None,
        "date": None,
        "supplier": None,
        "items": [],
        "total_quantity": None,
        "total_amount": None,
    }

    labels = {
        "nomor faktur": "invoice_number",
        "no faktur": "invoice_number",
        "no. faktur": "invoice_number",
        "tanggal": "date",
        "supplier": "supplier",
    }

    # Membaca informasi utama faktur
    for index, element in enumerate(elements):
        text = element["text"]
        lower_text = text.lower().strip()

        # Tangani format inline seperti "Nomor Faktur: SM-2" atau terpisah di kotak sebelah
        for label_key, field_name in labels.items():
            if lower_text == label_key or lower_text == f"{label_key}:":
                if not invoice[field_name]:
                    value = _find_value_on_same_row_or_next(
                        elements,
                        index,
                        lambda v: bool(v.strip() and v.strip() != ":"),
                    )
                    if value:
                        invoice[field_name] = value.lstrip(":").strip()
            elif lower_text.startswith(f"{label_key}:"):
                inline_val = text.split(":", 1)[1].strip()
                if inline_val and not invoice[field_name]:
                    invoice[field_name] = inline_val

        if lower_text.startswith("total barang"):
            match = re.search(r"(\d+)", text)
            if match:
                invoice["total_quantity"] = int(match.group(1))
            else:
                val = _find_value_on_same_row_or_next(
                    elements,
                    index,
                    lambda v: bool(re.search(r"\d+", v)),
                )
                if val:
                    val_match = re.search(r"(\d+)", val)
                    if val_match:
                        invoice["total_quantity"] = int(val_match.group(1))

        if lower_text.startswith("total pembelian") or lower_text == "total" or lower_text == "total:":
            inline_amount = clean_currency(text)
            if inline_amount > 0:
                invoice["total_amount"] = inline_amount
            else:
                val = _find_value_on_same_row_or_next(
                    elements,
                    index,
                    lambda v: looks_like_currency(v) and clean_currency(v) > 0,
                )
                if val:
                    invoice["total_amount"] = clean_currency(val)

    # Mencari posisi judul kolom
    headers = {}

    header_names = {
        "kode": "code",
        "nama sparepart": "name",
        "jumlah": "quantity",
        "qty": "quantity",
        "harga satuan": "unit_price",
        "harga": "unit_price",
        "subtotal": "subtotal",
        "sub total": "subtotal",
    }

    for element in elements:
        label = element["text"].lower().strip()

        if label in header_names:
            headers[header_names[label]] = element["x"]

    # Mencari kode sparepart
    code_elements = [
        element for element in elements
        if re.match(r"^TVS-[A-Z0-9-]+$", element["text"])
    ]

    for code_element in code_elements:
        row_y = code_element["y"]

        tolerance = max(
            20,
            code_element["height"] * 0.8
        )

        row_elements = sorted(
            [
                element for element in elements
                if abs(element["y"] - row_y) <= tolerance
                and min(
                    code_elements,
                    key=lambda code: abs(
                        code["y"] - element["y"]
                    )
                ) is code_element
            ],
            key=lambda el: el["x"],
        )

        item = {
            "code": code_element["text"],
            "name": None,
            "quantity": None,
            "unit_price": None,
            "subtotal": None,
        }

        name_parts = []

        for element in row_elements:
            text = element["text"]

            if element is code_element or not headers:
                continue

            # Abaikan simbol "Rp" yang terpisah kotak tanpa angka
            if re.fullmatch(r"(?:rp|r[o0])\.?", text, re.IGNORECASE):
                continue

            # Menentukan kolom terdekat berdasarkan posisi X
            column = min(
                headers,
                key=lambda key: abs(
                    headers[key] - element["x"]
                )
            )

            if column == "name":
                name_parts.append(text)

            elif column == "quantity":
                parsed_qty = parse_quantity(text)
                if parsed_qty is not None:
                    item["quantity"] = parsed_qty

            elif column == "unit_price" and looks_like_currency(text):
                amount = clean_currency(text)
                if amount > 0:
                    item["unit_price"] = amount

            elif column == "subtotal" and looks_like_currency(text):
                amount = clean_currency(text)
                if amount > 0:
                    item["subtotal"] = amount

        if name_parts:
            item["name"] = " ".join(name_parts)

        invoice["items"].append(item)

    return invoice
