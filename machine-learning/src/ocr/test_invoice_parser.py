import unittest

from ocr.invoice_parser import clean_currency, parse_invoice
from ocr.invoice_validator import validate_invoice


class InvoiceParserTest(unittest.TestCase):
    def test_clean_currency_strips_indonesian_decimals(self) -> None:
        self.assertEqual(clean_currency("Rp 25.000"), 25000)
        self.assertEqual(clean_currency("Rp 25.000,00"), 25000)
        self.assertEqual(clean_currency("rp25.000"), 25000)
        self.assertEqual(clean_currency("25.000"), 25000)
        self.assertEqual(clean_currency("1.250.000.00"), 1250000)

    def test_parse_invoice_handles_missing_rp_split_totals_and_inline_headers(self) -> None:
        ocr_result = {
            "rec_texts": [
                "Nomor Faktur: SM-2",
                "Tanggal",
                "2026-12-20",
                "Supplier:",
                "PT Suku Cadang Nusantara",
                "Kode",
                "Nama Sparepart",
                "Jumlah",
                "Harga Satuan",
                "Subtotal",
                "TVS-BUSI-001",
                "Busi TVS",
                "Original",
                "10 pcs",
                "Rp",
                "25.000,00",
                "250.000",
                "TVS-OLI-123",
                "Oli Mesin TVS",
                "5",
                "rp 50.000",
                "Rp 250.000",
                "Total Barang",
                "15",
                "TOTAL PEMBELIAN",
                "Rp 500.000,00",
            ],
            "rec_boxes": [
                [20, 20, 220, 44],
                [20, 50, 100, 74],
                [150, 50, 260, 74],
                [20, 80, 100, 104],
                [150, 80, 340, 104],
                [20, 140, 100, 164],
                [180, 140, 340, 164],
                [400, 140, 470, 164],
                [520, 140, 640, 164],
                [700, 140, 800, 164],
                [20, 200, 140, 224],
                [180, 200, 260, 224],
                [265, 200, 330, 224],
                [400, 200, 465, 224],
                [515, 200, 540, 224],
                [545, 200, 640, 224],
                [700, 200, 795, 224],
                [20, 260, 140, 284],
                [180, 260, 320, 284],
                [410, 260, 450, 284],
                [525, 260, 635, 284],
                [700, 260, 810, 284],
                [20, 340, 140, 364],
                [160, 340, 200, 364],
                [480, 340, 650, 364],
                [680, 340, 820, 364],
            ],
        }

        invoice = parse_invoice(ocr_result)
        validation = validate_invoice(invoice)

        self.assertEqual(invoice["invoice_number"], "SM-2")
        self.assertEqual(invoice["date"], "2026-12-20")
        self.assertEqual(invoice["supplier"], "PT Suku Cadang Nusantara")
        self.assertEqual(invoice["total_quantity"], 15)
        self.assertEqual(invoice["total_amount"], 500000)
        self.assertEqual(len(invoice["items"]), 2)
        self.assertEqual(invoice["items"][0]["name"], "Busi TVS Original")
        self.assertEqual(invoice["items"][0]["quantity"], 10)
        self.assertEqual(invoice["items"][0]["unit_price"], 25000)
        self.assertEqual(invoice["items"][0]["subtotal"], 250000)
        self.assertEqual(invoice["items"][1]["unit_price"], 50000)
        self.assertEqual(invoice["items"][1]["subtotal"], 250000)
        self.assertTrue(validation["is_valid"], validation["errors"])


if __name__ == "__main__":
    unittest.main()
