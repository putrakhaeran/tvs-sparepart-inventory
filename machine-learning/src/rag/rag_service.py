def retrieve_sparepart(query: str, spareparts: list):
    results = []

    query = query.strip().lower()

    if not query:
        return results

    for sparepart in spareparts:
        part_number = sparepart.get("part_number", "").lower()
        name = sparepart.get("name", "").lower()

        if query in part_number or query in name:
            results.append(sparepart)

    return results