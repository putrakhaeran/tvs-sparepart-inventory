import 'package:flutter/material.dart';

import '../../services/api.service.dart';
import 'sparepart_create_page.dart';
import 'sparepart_detail_page.dart';

class SparepartListPage extends StatefulWidget {
  const SparepartListPage({super.key});

  @override
  State<SparepartListPage> createState() => _SparepartListPageState();
}

class _SparepartListPageState extends State<SparepartListPage> {
  late Future<List<Map<String, dynamic>>> _sparepartsFuture;

  @override
  void initState() {
    super.initState();
    _loadSpareparts();
  }

  void _loadSpareparts() {
    _sparepartsFuture = ApiService.getSpareparts();
  }

  Future<void> _refreshSpareparts() async {
    setState(() {
      _loadSpareparts();
    });

    await _sparepartsFuture;
  }

  Future<void> _openCreatePage() async {
    final result = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (context) => const SparepartCreatePage()),
    );

    if (result == true && mounted) {
      setState(() {
        _loadSpareparts();
      });
    }
  }

  Future<void> _openDetailPage(int id) async {
    final result = await Navigator.push<bool>(
      context,
      MaterialPageRoute(
        builder: (context) => SparepartDetailPage(sparepartId: id),
      ),
    );

    if (result == true && mounted) {
      setState(() {
        _loadSpareparts();
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Daftar Sparepart'),
        actions: [
          IconButton(
            onPressed: _refreshSpareparts,
            icon: const Icon(Icons.refresh),
            tooltip: 'Muat ulang',
          ),
        ],
      ),

      floatingActionButton: FloatingActionButton(
        onPressed: _openCreatePage,
        tooltip: 'Tambah Sparepart',
        child: const Icon(Icons.add),
      ),

      body: FutureBuilder<List<Map<String, dynamic>>>(
        future: _sparepartsFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      Icons.error_outline,
                      size: 48,
                      color: Colors.red,
                    ),
                    const SizedBox(height: 12),
                    const Text(
                      'Gagal mengambil data sparepart.',
                      style: TextStyle(fontSize: 16),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      snapshot.error.toString(),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton.icon(
                      onPressed: _refreshSpareparts,
                      icon: const Icon(Icons.refresh),
                      label: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              ),
            );
          }

          final spareparts = snapshot.data ?? [];

          if (spareparts.isEmpty) {
            return RefreshIndicator(
              onRefresh: _refreshSpareparts,
              child: ListView(
                physics: const AlwaysScrollableScrollPhysics(),
                children: const [
                  SizedBox(height: 250),
                  Center(child: Text('Belum ada data sparepart.')),
                ],
              ),
            );
          }

          return RefreshIndicator(
            onRefresh: _refreshSpareparts,
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: spareparts.length,
              itemBuilder: (context, index) {
                final sparepart = spareparts[index];
                final category = sparepart['category'];

                final sparepartId = int.tryParse(
                  sparepart['id']?.toString() ?? '',
                );

                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    onTap: sparepartId == null
                        ? null
                        : () => _openDetailPage(sparepartId),

                    leading: const CircleAvatar(child: Icon(Icons.settings)),

                    title: Text(
                      sparepart['name']?.toString() ?? '-',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),

                    subtitle: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const SizedBox(height: 4),
                        Text('Part Number: ${sparepart['part_number'] ?? '-'}'),
                        Text(
                          'Kategori: ${category is Map ? category['name'] ?? '-' : '-'}',
                        ),
                        Text('Satuan: ${sparepart['unit'] ?? '-'}'),
                      ],
                    ),

                    isThreeLine: true,
                    trailing: const Icon(Icons.chevron_right),
                  ),
                );
              },
            ),
          );
        },
      ),
    );
  }
}
