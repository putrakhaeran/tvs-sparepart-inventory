from rag.rag_service import retrieve_sparepart

spareparts = [
    {
        "part_number": "TVS-BSI-001",
        "name": "Busi"
    },
    {
        "part_number": "TVS-ENG-001",
        "name": "Baut Mesin"
    }
]

query = "Bus"

results = retrieve_sparepart(query, spareparts)

print("Query:", query)
print("Hasil pencarian:", results)