from ocr.ocr_service import ocr_service

result = ocr_service.extract_text("../uploads/sample_invoice_test.jpg")

for item in result["lines"]:
    print("Teks:", item["text"])
    print("Koordinat:", item["box"])
    print("-" * 40)
