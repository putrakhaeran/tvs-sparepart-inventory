import re
from typing import Any


def clean_currency(value: str) -> int:
    number = re.sub(r"[^0-9]", "", value)
    return int(number) if number else 0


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
        "tanggal": "date",
        "supplier": "supplier",
    }

    # Membaca informasi utama faktur
    for index, element in enumerate(elements):
        text = element["text"]
        label = text.lower().strip()

        if label in labels and index + 1 < len(elements):
            invoice[labels[label]] = elements[index + 1]["text"]

        if text.lower().startswith("total barang"):
            match = re.search(r"(\d+)", text)

            if match:
                invoice["total_quantity"] = int(match.group(1))

        if text.upper().startswith("TOTAL PEMBELIAN"):
            invoice["total_amount"] = clean_currency(text)

    # Mencari posisi judul kolom
    headers = {}

    header_names = {
        "kode": "code",
        "nama sparepart": "name",
        "jumlah": "quantity",
        "harga satuan": "unit_price",
        "subtotal": "subtotal",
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

        row_elements = [
            element for element in elements
            if abs(element["y"] - row_y) <= tolerance
            and min(
                code_elements,
                key=lambda code: abs(
                    code["y"] - element["y"]
                )
            ) is code_element
        ]

        item = {
            "code": code_element["text"],
            "name": None,
            "quantity": None,
            "unit_price": None,
            "subtotal": None,
        }

        for element in row_elements:
            text = element["text"]

            if element is code_element or not headers:
                continue

            # Menentukan kolom terdekat berdasarkan posisi X
            column = min(
                headers,
                key=lambda key: abs(
                    headers[key] - element["x"]
                )
            )

            if column == "name":
                item["name"] = text

            elif column == "quantity" and text.isdigit():
                item["quantity"] = int(text)

            elif column == "unit_price" and "Rp" in text:
                item["unit_price"] = clean_currency(text)

            elif column == "subtotal" and "Rp" in text:
                item["subtotal"] = clean_currency(text)

        invoice["items"].append(item)

    return invoice