import 'package:flutter/material.dart';

import '../../services/api.service.dart';
import 'sparepart_edit_page.dart';

class SparepartDetailPage extends StatefulWidget {
  final int sparepartId;

  const SparepartDetailPage({super.key, required this.sparepartId});

  @override
  State<SparepartDetailPage> createState() => _SparepartDetailPageState();
}

class _SparepartDetailPageState extends State<SparepartDetailPage> {
  late Future<Map<String, dynamic>> _detailFuture;

  bool _isDeleting = false;

  @override
  void initState() {
    super.initState();
    _loadDetail();
  }

  void _loadDetail() {
    _detailFuture = ApiService.getSparepartDetail(widget.sparepartId);
  }

  Future<void> _refreshDetail() async {
    setState(() {
      _loadDetail();
    });

    await _detailFuture;
  }

  Future<void> _openEditPage(Map<String, dynamic> sparepart) async {
    final result = await Navigator.push<bool>(
      context,
      MaterialPageRoute(
        builder: (context) => SparepartEditPage(sparepart: sparepart),
      ),
    );

    if (result == true && mounted) {
      setState(() {
        _loadDetail();
      });
    }
  }

  Future<void> _deleteSparepart() async {
    final confirmation = await showDialog<bool>(
      context: context,
      builder: (dialogContext) {
        return AlertDialog(
          title: const Text('Hapus Sparepart'),
          content: const Text(
            'Apakah kamu yakin ingin menghapus sparepart ini? '
            'Data yang sudah dihapus tidak dapat dikembalikan.',
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.pop(dialogContext, false);
              },
              child: const Text('Batal'),
            ),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(dialogContext, true);
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.red,
                foregroundColor: Colors.white,
              ),
              child: const Text('Ya, Hapus'),
            ),
          ],
        );
      },
    );

    if (confirmation != true || !mounted) {
      return;
    }

    setState(() {
      _isDeleting = true;
    });

    try {
      await ApiService.deleteSparepart(widget.sparepartId);

      if (!mounted) return;

      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString().replaceFirst('Exception: ', '')),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      if (mounted) {
        setState(() {
          _isDeleting = false;
        });
      }
    }
  }

  Widget _detailItem(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 10),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: TextStyle(fontSize: 13, color: Colors.grey.shade600),
          ),
          const SizedBox(height: 4),
          Text(
            value,
            style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w500),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Sparepart'),
        actions: [
          IconButton(
            onPressed: _refreshDetail,
            icon: const Icon(Icons.refresh),
            tooltip: 'Muat ulang',
          ),
        ],
      ),
      body: FutureBuilder<Map<String, dynamic>>(
        future: _detailFuture,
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
                      color: Colors.red,
                      size: 48,
                    ),
                    const SizedBox(height: 12),
                    const Text('Gagal mengambil detail sparepart.'),
                    const SizedBox(height: 8),
                    Text(
                      snapshot.error.toString(),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton.icon(
                      onPressed: _refreshDetail,
                      icon: const Icon(Icons.refresh),
                      label: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              ),
            );
          }

          final sparepart = snapshot.data ?? {};
          final category = sparepart['category'];
          final suppliers = sparepart['suppliers'];
          final inventories = sparepart['inventories'];

          final supplierCount = suppliers is List ? suppliers.length : 0;

          final inventoryCount = inventories is List ? inventories.length : 0;

          return RefreshIndicator(
            onRefresh: _refreshDetail,
            child: ListView(
              padding: const EdgeInsets.all(20),
              children: [
                const CircleAvatar(
                  radius: 40,
                  child: Icon(Icons.settings, size: 40),
                ),

                const SizedBox(height: 16),

                Text(
                  sparepart['name']?.toString() ?? '-',
                  textAlign: TextAlign.center,
                  style: const TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                  ),
                ),

                const SizedBox(height: 24),

                Card(
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Informasi Sparepart',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const Divider(),

                        _detailItem(
                          'ID Sparepart',
                          sparepart['id']?.toString() ?? '-',
                        ),

                        _detailItem(
                          'Part Number',
                          sparepart['part_number']?.toString() ?? '-',
                        ),

                        _detailItem(
                          'Nama Sparepart',
                          sparepart['name']?.toString() ?? '-',
                        ),

                        _detailItem(
                          'Kategori',
                          category is Map
                              ? category['name']?.toString() ?? '-'
                              : '-',
                        ),

                        _detailItem(
                          'Satuan',
                          sparepart['unit']?.toString() ?? '-',
                        ),

                        _detailItem(
                          'Deskripsi',
                          sparepart['description']?.toString() ?? '-',
                        ),
                      ],
                    ),
                  ),
                ),

                const SizedBox(height: 16),

                Card(
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Informasi Relasi',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const Divider(),

                        _detailItem(
                          'Jumlah Supplier',
                          supplierCount.toString(),
                        ),

                        _detailItem(
                          'Jumlah Data Inventaris',
                          inventoryCount.toString(),
                        ),
                      ],
                    ),
                  ),
                ),

                const SizedBox(height: 20),

                ElevatedButton.icon(
                  onPressed: _isDeleting
                      ? null
                      : () => _openEditPage(sparepart),
                  icon: const Icon(Icons.edit),
                  label: const Text('Edit Sparepart'),
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                ),

                const SizedBox(height: 12),

                OutlinedButton.icon(
                  onPressed: _isDeleting ? null : _deleteSparepart,
                  icon: _isDeleting
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Icon(Icons.delete),
                  label: Text(_isDeleting ? 'Menghapus...' : 'Hapus Sparepart'),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: Colors.red,
                    side: const BorderSide(color: Colors.red),
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                ),

                const SizedBox(height: 20),
              ],
            ),
          );
        },
      ),
    );
  }
}
