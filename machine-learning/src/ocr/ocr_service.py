from pathlib import Path

from PIL import Image, ImageOps
from paddleocr import PaddleOCR


class OCRService:
    MAX_IMAGE_SIZE = 1600

    def __init__(self):
        self.ocr = PaddleOCR(
            lang="en",
            use_doc_orientation_classify=False,
            use_doc_unwarping=False,
            use_textline_orientation=False,
            engine="paddle",
        )

    def resize_image(self, image_path: str):
        with Image.open(image_path) as source:
            image = ImageOps.exif_transpose(source).convert("RGB")

        original_width, original_height = image.size

        image.thumbnail(
            (self.MAX_IMAGE_SIZE, self.MAX_IMAGE_SIZE),
            Image.Resampling.LANCZOS,
        )

        resized_width, resized_height = image.size

        scale_x = original_width / resized_width
        scale_y = original_height / resized_height

        temp_path = Path(image_path).with_name(
            f"{Path(image_path).stem}_ocr_temp.jpg"
        )

        image.save(temp_path, format="JPEG", quality=90)

        return str(temp_path), scale_x, scale_y

    def extract_text(self, image_path: str):
        temp_path = None

        try:
            temp_path, scale_x, scale_y = self.resize_image(image_path)

            results = self.ocr.predict(temp_path)

            if not results:
                return {
                    "success": False,
                    "message": "Tidak ada teks yang berhasil dibaca.",
                    "rec_texts": [],
                    "rec_boxes": [],
                    "rec_scores": [],
                    "full_text": "",
                    "lines": [],
                }

            result = results[0]

            data = result.json
            res = data.get("res", {})

            texts = res.get("rec_texts", [])
            boxes = res.get("rec_boxes", [])
            scores = res.get("rec_scores", [])

            lines = []
            original_boxes = []

            for index, text in enumerate(texts):
                score = scores[index] if index < len(scores) else 0

                box = None

                if index < len(boxes):
                    raw_box = boxes[index]

                    if hasattr(raw_box, "tolist"):
                        raw_box = raw_box.tolist()

                    box = [
                        round(raw_box[0] * scale_x),
                        round(raw_box[1] * scale_y),
                        round(raw_box[2] * scale_x),
                        round(raw_box[3] * scale_y),
                    ]

                original_boxes.append(box)

                lines.append({
                    "text": str(text),
                    "confidence": round(float(score), 4),
                    "box": box,
                })

            full_text = "\n".join(
                item["text"] for item in lines
                if item["text"].strip()
            )

            return {
                "success": True,
                "message": "OCR berhasil dijalankan.",
                "rec_texts": texts,
                "rec_boxes": original_boxes,
                "rec_scores": scores,
                "full_text": full_text,
                "lines": lines,
            }

        except Exception as error:
            return {
                "success": False,
                "message": f"OCR gagal dijalankan: {str(error)}",
                "rec_texts": [],
                "rec_boxes": [],
                "rec_scores": [],
                "full_text": "",
                "lines": [],
            }

        finally:
            if temp_path and Path(temp_path).exists():
                Path(temp_path).unlink()


# Instance OCR digunakan kembali agar model tidak dimuat berulang.
ocr_service = OCRService()