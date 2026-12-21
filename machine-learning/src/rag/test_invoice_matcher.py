from rag.invoice_matcher import match_invoice_items

spareparts = [
    {
        "id": 1,
        "part_number": "TVS-RNT-002",
        "name": "Rantai Motor"
    },
    {
        "id": 2,
        "part_number": "TVS-KMP-002",
        "name": "Kampas Rem"
    },
    {
        "id": 3,
        "part_number": "TVS-OLI-003",
        "name": "Oli Mesin"
    }
]

invoice = {
    "items": [
        {
            "code": "TVS-RNT-001",
            "name": "Rantai Motor"
        },
        {
            "code": "TVS-KMP-001",
            "name": "Kampas Rem"
        },
        {
            "code": "TVS-OLI-002",
            "name": "Oli Mesin"
        }
    ]
}

result = match_invoice_items(invoice, spareparts)

print("Total Item:", result["total_items"])
print("Matched:", result["total_matched"])
print("Suggested:", result["total_suggested"])
print("Unmatched:", result["total_unmatched"])