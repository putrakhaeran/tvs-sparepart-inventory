import os
import tempfile

from io import BytesIO

from fastapi import FastAPI, UploadFile, File, HTTPException
from pydantic import BaseModel
from PIL import Image

from ocr.ocr_service import ocr_service
from ocr.invoice_parser import parse_invoice
from ocr.invoice_validator import validate_invoice

from rag.rag_service import retrieve_sparepart
from rag.invoice_matcher import match_invoice_items

app = FastAPI(
    title="TVS Sparepart AI Service",
    description="Layanan AI untuk OCR Invoice dan RAG Chatbot pada sistem TVS Sparepart Inventory.",
    version="1.0.0"
)

class RAGRequest(BaseModel):
    query: str
    spareparts: list[dict]


class OCRMatchRequest(BaseModel):
    invoice: dict
    spareparts: list[dict]

@app.get("/")
async def root():
    return {
        "success": True,
        "message": "TVS Sparepart AI Service is running."
    }


@app.get("/health")
async def health_check():
    return {
        "success": True,
        "status": "healthy",
        "service": "TVS Sparepart AI Service"
    }


@app.get("/api/ocr")
async def ocr_status():
    return {
        "success": True,
        "module": "OCR",
        "status": "development"
    }


@app.post("/api/ocr/extract")
async def extract_invoice(file: UploadFile = File(...)):
    allowed_types = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ]

    if file.content_type not in allowed_types:
        raise HTTPException(
            status_code=400,
            detail="Format gambar harus JPG, JPEG, PNG, atau WEBP."
        )

    contents = await file.read(10 * 1024 * 1024 + 1)

    if len(contents) > 10 * 1024 * 1024:
        raise HTTPException(
            status_code=413,
            detail="Ukuran gambar maksimal 10 MB."
        )

    if not contents:
        raise HTTPException(
            status_code=400,
            detail="File gambar tidak boleh kosong."
        )

    try:
        image = Image.open(BytesIO(contents))
        image_format = image.format
        image.verify()

        if image_format not in ["JPEG", "PNG", "WEBP"]:
            raise HTTPException(
                status_code=400,
                detail="File yang dikirim bukan gambar JPG, PNG, atau WEBP."
            )

    except HTTPException:
        raise

    except Exception:
        raise HTTPException(
            status_code=400,
            detail="Gambar tidak valid atau tidak dapat dibaca."
        )

    suffix = {
        "JPEG": ".jpg",
        "PNG": ".png",
        "WEBP": ".webp"
    }[image_format]

    temp_path = None

    try:
        with tempfile.NamedTemporaryFile(
            suffix=suffix,
            delete=False
        ) as temp_file:
            temp_file.write(contents)
            temp_path = temp_file.name

        ocr_result = ocr_service.extract_text(temp_path)

        if not ocr_result["success"]:
            return {
                "success": False,
                "message": ocr_result["message"],
                "filename": file.filename,
                "invoice": None,
                "validation": None
            }

        invoice_data = parse_invoice(ocr_result)

        validation_result = validate_invoice(invoice_data)

        return {
            "success": True,
            "message": "Pemrosesan OCR faktur selesai.",
            "filename": file.filename,
            "invoice": invoice_data,
            "validation": validation_result,
            "full_text": ocr_result["full_text"],
            "lines": ocr_result["lines"]
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="Terjadi kesalahan ketika memproses faktur."
        )

    finally:
        if temp_path and os.path.exists(temp_path):
            os.remove(temp_path)


@app.get("/api/rag")
async def rag_status():
    return {
        "success": True,
        "module": "RAG Chatbot",
        "status": "development"
    }

@app.post("/api/rag/search")
async def search_sparepart(request: RAGRequest):
    results = retrieve_sparepart(
        request.query,
        request.spareparts
    )

    return {
        "success": True,
        "query": request.query,
        "total_results": len(results),
        "results": results
    }

@app.post("/api/ocr/match")
async def match_invoice(request: OCRMatchRequest):
    try:
        matching_result = match_invoice_items(
            request.invoice,
            request.spareparts
        )

        return {
            "success": True,
            "message": "Pencocokan sparepart selesai.",
            "matching": matching_result
        }

    except Exception as error:
        raise HTTPException(
            status_code=500,
            detail=f"Terjadi kesalahan saat mencocokkan sparepart: {str(error)}"
        )
