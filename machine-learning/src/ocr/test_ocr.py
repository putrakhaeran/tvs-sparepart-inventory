import json
from pathlib import Path

from ocr.ocr_service import ocr_service
from ocr.invoice_parser import parse_invoice
from ocr.invoice_validator import validate_invoice


BASE_DIR = Path(__file__).resolve().parents[2]
IMAGE_PATH = BASE_DIR / "uploads" / "sample_invoice.webp"


def main():
    if not IMAGE_PATH.exists():
        print(f"File faktur tidak ditemukan: {IMAGE_PATH}")
        return

    print("Memulai mesin OCR...")

    print("Membaca gambar faktur melalui OCRService...")
    ocr_result = ocr_service.extract_text(str(IMAGE_PATH))

    if not ocr_result["success"]:
        print(ocr_result["message"])
        return

    print("OCR berhasil membaca gambar.")

    print("\n========== HASIL MENTAH OCR ==========\n")

    print(json.dumps(
        ocr_result["lines"],
        ensure_ascii=False,
        indent=4
    ))

    invoice_data = parse_invoice(ocr_result)
    validation_result = validate_invoice(invoice_data)

    print("\n========== DATA FAKTUR ==========\n")
    print(json.dumps(invoice_data, ensure_ascii=False, indent=4))

    print("\n========== HASIL VALIDASI ==========\n")
    print(json.dumps(validation_result, ensure_ascii=False, indent=4))

    if validation_result["is_valid"]:
        print("\nSTATUS: FAKTUR LOLOS VALIDASI")
    else:
        print("\nSTATUS: FAKTUR MEMERLUKAN PERBAIKAN")

    print("\n========== PENGUJIAN SELESAI ==========")


if __name__ == "__main__":
    main()
