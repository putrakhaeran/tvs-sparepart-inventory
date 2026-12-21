from typing import Any
from difflib import SequenceMatcher
import re

from rag.rag_service import retrieve_sparepart


def normalize_name(value: str) -> str:
    """Membersihkan nama sparepart untuk pencocokan."""
    value = value.lower().strip()
    value = re.sub(r"[^a-z0-9\s]", "", value)
    value = re.sub(r"\s+", " ", value)

    return value


def calculate_similarity(name1: str, name2: str) -> float:
    normalized1 = normalize_name(name1)
    normalized2 = normalize_name(name2)

    if not normalized1 or not normalized2:
        return 0.0

    words1 = set(normalized1.split())
    words2 = set(normalized2.split())

    intersection = words1.intersection(words2)
    union = words1.union(words2)

    if not union:
        return 0.0

    return len(intersection) / len(union)


def match_invoice_items(
    invoice: dict[str, Any],
    spareparts: list[dict]
) -> dict[str, Any]:

    matched_items = []
    suggested_items = []
    unmatched_items = []

    items = invoice.get("items", [])

    for item in items:
        code = item.get("code")
        name = item.get("name") or ""

        if not code:
            unmatched_items.append({
                "invoice_item": item,
                "status": "code_missing"
            })
            continue

        # 1. Mencari kecocokan kode secara persis
        results = retrieve_sparepart(code, spareparts)

        exact_matches = [
            sparepart for sparepart in results
            if (sparepart.get("part_number") or "").strip().lower()
            == code.strip().lower()
        ]

        if len(exact_matches) == 1:
            matched_items.append({
                "invoice_item": item,
                "sparepart": exact_matches[0],
                "status": "matched"
            })
            continue

        if len(exact_matches) > 1:
            unmatched_items.append({
                "invoice_item": item,
                "status": "ambiguous"
            })
            continue

        # 2. Jika kode tidak ditemukan, cari berdasarkan nama
        candidates = []

        for sparepart in spareparts:
            sparepart_name = sparepart.get("name") or ""

            similarity = calculate_similarity(
                name,
                sparepart_name
            )

            if similarity >= 0.55:
                candidates.append({
                    "sparepart": sparepart,
                    "similarity": round(similarity * 100, 2)
                })

        candidates.sort(
            key=lambda candidate: candidate["similarity"],
            reverse=True
        )

        # 3. Mengelompokkan hasil rekomendasi
        if not candidates:
            unmatched_items.append({
                "invoice_item": item,
                "status": "not_found"
            })

        elif (
            len(candidates) > 1
            and candidates[0]["similarity"]
            - candidates[1]["similarity"] <= 5
        ):
            unmatched_items.append({
                "invoice_item": item,
                "status": "ambiguous",
                "candidates": candidates
            })

        else:
            suggested_items.append({
                "invoice_item": item,
                "candidates": candidates[:3],
                "status": "suggested"
            })

    return {
        "total_items": len(items),
        "total_matched": len(matched_items),
        "total_suggested": len(suggested_items),
        "total_unmatched": len(unmatched_items),
        "matched_items": matched_items,
        "suggested_items": suggested_items,
        "unmatched_items": unmatched_items
    }
