import 'package:flutter/material.dart';

import '../../services/api.service.dart';

class BarangKeluarPage extends StatefulWidget {
  const BarangKeluarPage({super.key});

  @override
  State<BarangKeluarPage> createState() => _BarangKeluarPageState();
}

class _BarangKeluarPageState extends State<BarangKeluarPage> {
  final TextEditingController _searchController = TextEditingController();

  List<Map<String, dynamic>> _requests = [];
  List<Map<String, dynamic>> _spareparts = [];
  List<Map<String, dynamic>> _departments = [];

  bool _isLoading = true;
  bool _isSubmitting = false;
  bool _isAdmin = false;
  String? _errorMessage;

  String _searchQuery = '';
  String _selectedStatus = 'all';

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final results = await Future.wait([
        ApiService.getOutgoingRequests(),
        ApiService.getSpareparts(),
        ApiService.getUser(),
      ]);

      final outgoingList = results[0] as List<Map<String, dynamic>>;
      final sparepartList = results[1] as List<Map<String, dynamic>>;
      final userMap = results[2] as Map<String, dynamic>;

      final deptMap = <int, Map<String, dynamic>>{};
      for (final req in outgoingList) {
        final dept = req['department'];
        if (dept is Map<String, dynamic> && dept['id'] != null) {
          final id = (dept['id'] as num).toInt();
          deptMap[id] = {
            'id': id,
            'name': dept['name']?.toString() ?? 'Departemen #$id',
          };
        }
      }

      if (deptMap.isEmpty) {
        deptMap[1] = {'id': 1, 'name': 'Produksi'};
      }

      if (!mounted) return;
      setState(() {
        _requests = outgoingList;
        _spareparts = sparepartList;
        _departments = deptMap.values.toList()
          ..sort((a, b) => a['name'].toString().compareTo(b['name'].toString()));
        _isAdmin = (userMap['role']?.toString().toLowerCase() ?? '') == 'admin';
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  int _extractStock(Map<String, dynamic> sparepart) {
    final inventories = sparepart['inventories'];
    if (inventories is List) {
      return inventories.fold<int>(
        0,
        (sum, inv) => sum + ((inv['quantity'] as num?)?.toInt() ?? 0),
      );
    }
    return (sparepart['total_stock'] as num?)?.toInt() ??
        (sparepart['stock'] as num?)?.toInt() ??
        0;
  }

  List<Map<String, dynamic>> get _filteredRequests {
    final q = _searchQuery.trim().toLowerCase();
    return _requests.where((req) {
      final status = (req['status']?.toString() ?? '').toLowerCase();
      if (_selectedStatus != 'all' && status != _selectedStatus) {
        return false;
      }

      if (q.isEmpty) return true;

      final code = (req['request_code']?.toString() ?? '').toLowerCase();
      final dept =
          (req['department']?['name']?.toString() ?? '').toLowerCase();
      final notes = (req['notes']?.toString() ?? '').toLowerCase();
      final items = req['items'] as List<dynamic>? ?? [];
      final itemMatch = items.any((item) {
        final name = (item['sparepart']?['name']?.toString() ?? '').toLowerCase();
        return name.contains(q);
      });

      return code.contains(q) || dept.contains(q) || notes.contains(q) || itemMatch;
    }).toList();
  }

  int _countByStatus(String status) {
    return _requests
        .where((r) => (r['status']?.toString().toLowerCase() ?? '') == status)
        .length;
  }

  void _showMessage(String message, {bool isError = false}) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message, style: const TextStyle(color: Colors.white)),
        backgroundColor:
            isError ? const Color(0xFFDC2626) : const Color(0xFF10B981),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  Future<void> _handleValidate({
    required int outgoingRequestId,
    required String requestCode,
    required String status,
  }) async {
    String? notes;

    if (status == 'rejected') {
      final controller = TextEditingController();
      final confirmed = await showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          backgroundColor: const Color(0xFF101826),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: const BorderSide(color: Color(0xFF1E293B)),
          ),
          title: const Text(
            'Tolak Pengajuan',
            style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
          ),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Masukkan alasan penolakan untuk $requestCode. Stok tidak akan berubah.',
                style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 13),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: controller,
                maxLines: 3,
                style: const TextStyle(color: Colors.white, fontSize: 13),
                decoration: InputDecoration(
                  hintText: 'Alasan penolakan...',
                  hintStyle: const TextStyle(color: Color(0xFF64748B)),
                  filled: true,
                  fillColor: const Color(0xFF0C1322),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(color: Color(0xFF1E293B)),
                  ),
                ),
              ),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx, false),
              child: const Text('Batal', style: TextStyle(color: Color(0xFF94A3B8))),
            ),
            ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFFEF4444)),
              onPressed: () {
                if (controller.text.trim().isEmpty) return;
                Navigator.pop(ctx, true);
              },
              child: const Text('Konfirmasi Tolak', style: TextStyle(color: Colors.white)),
            ),
          ],
        ),
      );

      if (confirmed != true) return;
      notes = controller.text.trim();
    } else {
      final confirmed = await showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          backgroundColor: const Color(0xFF101826),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: const BorderSide(color: Color(0xFF1E293B)),
          ),
          title: const Text(
            'Setujui Barang Keluar',
            style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
          ),
          content: Text(
            'Setujui dan keluarkan barang untuk $requestCode? Stok gudang akan otomatis berkurang.',
            style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 13),
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx, false),
              child: const Text('Batal', style: TextStyle(color: Color(0xFF94A3B8))),
            ),
            ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF10B981)),
              onPressed: () => Navigator.pop(ctx, true),
              child: const Text('Setuju', style: TextStyle(color: Colors.white)),
            ),
          ],
        ),
      );

      if (confirmed != true) return;
    }

    setState(() => _isSubmitting = true);

    try {
      await ApiService.validateOutgoingRequest(
        outgoingRequestId: outgoingRequestId,
        status: status,
        notes: notes,
      );
      _showMessage(
        status == 'approved'
            ? 'Permintaan $requestCode berhasil disetujui & stok diperbarui.'
            : 'Permintaan $requestCode ditolak tanpa mengubah stok.',
      );
      await _loadData();
    } catch (e) {
      _showMessage(e.toString().replaceFirst('Exception: ', ''), isError: true);
    } finally {
      if (mounted) {
        setState(() => _isSubmitting = false);
      }
    }
  }

  Future<void> _openCreateDialog() async {
    if (_spareparts.isEmpty) {
      _showMessage('Master sparepart belum tersedia.', isError: true);
      return;
    }

    int? selectedDeptId =
        _departments.isNotEmpty ? (_departments.first['id'] as int) : 1;
    int? selectedSparepartId;
    final qtyController = TextEditingController(text: '1');
    final notesController = TextEditingController();
    String? formError;

    await showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: const Color(0xFF101826),
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
      ),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (ctx, setSheetState) {
            final selectedPart = _spareparts.firstWhere(
              (sp) => (sp['id'] as num?)?.toInt() == selectedSparepartId,
              orElse: () => <String, dynamic>{},
            );
            final availableStock =
                selectedPart.isNotEmpty ? _extractStock(selectedPart) : 0;

            return Padding(
              padding: EdgeInsets.fromLTRB(
                20,
                20,
                20,
                MediaQuery.of(ctx).viewInsets.bottom + 24,
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const Text(
                      'Ajukan Barang Keluar',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    const Text(
                      'Pengajuan baru berstatus PENDING hingga disetujui admin.',
                      style: TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<int>(
                      initialValue: selectedDeptId,
                      dropdownColor: const Color(0xFF0C1322),
                      style: const TextStyle(color: Colors.white, fontSize: 13),
                      decoration: _inputDecoration('Departemen Tujuan'),
                      items: _departments.map((d) {
                        return DropdownMenuItem<int>(
                          value: d['id'] as int,
                          child: Text(d['name'].toString()),
                        );
                      }).toList(),
                      onChanged: (val) => setSheetState(() => selectedDeptId = val),
                    ),
                    const SizedBox(height: 12),
                    DropdownButtonFormField<int>(
                      initialValue: selectedSparepartId,
                      dropdownColor: const Color(0xFF0C1322),
                      style: const TextStyle(color: Colors.white, fontSize: 13),
                      decoration: _inputDecoration('Pilih Sparepart'),
                      items: _spareparts.map((sp) {
                        final id = (sp['id'] as num).toInt();
                        final name = sp['name']?.toString() ?? '-';
                        final stock = _extractStock(sp);
                        return DropdownMenuItem<int>(
                          value: id,
                          child: Text(
                            '$name (Stok: $stock)',
                            overflow: TextOverflow.ellipsis,
                          ),
                        );
                      }).toList(),
                      onChanged: (val) => setSheetState(() {
                        selectedSparepartId = val;
                        formError = null;
                      }),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: qtyController,
                      keyboardType: TextInputType.number,
                      style: const TextStyle(color: Colors.white, fontSize: 13),
                      decoration: _inputDecoration(
                        selectedSparepartId != null
                            ? 'Jumlah Diminta (Maks: $availableStock)'
                            : 'Jumlah Diminta',
                      ),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: notesController,
                      maxLines: 2,
                      style: const TextStyle(color: Colors.white, fontSize: 13),
                      decoration: _inputDecoration('Catatan (Opsional)'),
                    ),
                    if (formError != null) ...[
                      const SizedBox(height: 10),
                      Text(
                        formError!,
                        style: const TextStyle(color: Color(0xFFFCA5A5), fontSize: 12),
                      ),
                    ],
                    const SizedBox(height: 16),
                    ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFFEF4444),
                        padding: const EdgeInsets.symmetric(vertical: 13),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                      ),
                      onPressed: _isSubmitting
                          ? null
                          : () async {
                              final qty = int.tryParse(qtyController.text.trim()) ?? 0;
                              if (selectedDeptId == null) {
                                setSheetState(() => formError = 'Departemen wajib dipilih.');
                                return;
                              }
                              if (selectedSparepartId == null) {
                                setSheetState(() => formError = 'Sparepart wajib dipilih.');
                                return;
                              }
                              if (qty <= 0) {
                                setSheetState(() => formError = 'Jumlah minimal 1.');
                                return;
                              }
                              if (availableStock > 0 && qty > availableStock) {
                                setSheetState(() => formError = 'Jumlah melebihi stok tersedia ($availableStock).');
                                return;
                              }

                              setSheetState(() => formError = null);
                              setState(() => _isSubmitting = true);

                              try {
                                await ApiService.createOutgoingRequest(
                                  departmentId: selectedDeptId!,
                                  notes: notesController.text.trim().isEmpty
                                      ? null
                                      : notesController.text.trim(),
                                  items: [
                                    {
                                      'sparepart_id': selectedSparepartId,
                                      'quantity_requested': qty,
                                    },
                                  ],
                                );
                                if (!ctx.mounted) return;
                                Navigator.pop(ctx);
                                _showMessage('Permintaan barang keluar berhasil diajukan (PENDING).');
                                await _loadData();
                              } catch (e) {
                                setSheetState(() {
                                  formError = e.toString().replaceFirst('Exception: ', '');
                                });
                              } finally {
                                if (mounted) {
                                  setState(() => _isSubmitting = false);
                                }
                              }
                            },
                      child: Text(
                        _isSubmitting ? 'Menyimpan...' : 'Simpan Pengajuan',
                        style: const TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );
  }

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      labelStyle: const TextStyle(color: Color(0xFF94A3B8), fontSize: 13),
      filled: true,
      fillColor: const Color(0xFF0C1322),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: Color(0xFF1E293B)),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: Color(0xFFEF4444)),
      ),
    );
  }

  Color _statusColor(String status) {
    switch (status.toLowerCase()) {
      case 'issued':
      case 'approved':
        return const Color(0xFF10B981);
      case 'rejected':
        return const Color(0xFFEF4444);
      default:
        return const Color(0xFFF59E0B);
    }
  }

  @override
  Widget build(BuildContext context) {
    final filtered = _filteredRequests;

    return Scaffold(
      backgroundColor: const Color(0xFF090E1A),
      appBar: AppBar(
        backgroundColor: const Color(0xFF0C1322),
        foregroundColor: Colors.white,
        elevation: 0,
        title: const Text(
          'Barang Keluar',
          style: TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            onPressed: _isLoading ? null : _loadData,
            tooltip: 'Muat ulang',
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _isLoading ? null : _openCreateDialog,
        backgroundColor: const Color(0xFFEF4444),
        foregroundColor: Colors.white,
        icon: const Icon(Icons.add),
        label: const Text('Ajukan'),
      ),
      body: _isLoading
          ? const Center(
              child: CircularProgressIndicator(color: Color(0xFFEF4444)),
            )
          : _errorMessage != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(Icons.error_outline, color: Color(0xFFEF4444), size: 42),
                        const SizedBox(height: 12),
                        Text(
                          _errorMessage!,
                          textAlign: TextAlign.center,
                          style: const TextStyle(color: Color(0xFFFCA5A5), fontSize: 13),
                        ),
                        const SizedBox(height: 16),
                        ElevatedButton(
                          style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFFEF4444)),
                          onPressed: _loadData,
                          child: const Text('Coba Lagi', style: TextStyle(color: Colors.white)),
                        ),
                      ],
                    ),
                  ),
                )
              : RefreshIndicator(
                  color: const Color(0xFFEF4444),
                  onRefresh: _loadData,
                  child: ListView(
                    padding: const EdgeInsets.fromLTRB(16, 16, 16, 90),
                    children: [
                      Row(
                        children: [
                          _buildSummaryTile('Pending', _countByStatus('pending'), const Color(0xFFF59E0B)),
                          const SizedBox(width: 10),
                          _buildSummaryTile('Issued', _countByStatus('issued'), const Color(0xFF10B981)),
                          const SizedBox(width: 10),
                          _buildSummaryTile('Rejected', _countByStatus('rejected'), const Color(0xFFEF4444)),
                        ],
                      ),
                      const SizedBox(height: 14),
                      TextField(
                        controller: _searchController,
                        onChanged: (v) => setState(() => _searchQuery = v),
                        style: const TextStyle(color: Colors.white, fontSize: 13),
                        decoration: InputDecoration(
                          hintText: 'Cari kode, departemen, atau sparepart...',
                          hintStyle: const TextStyle(color: Color(0xFF64748B), fontSize: 13),
                          prefixIcon: const Icon(Icons.search, color: Color(0xFF64748B), size: 18),
                          filled: true,
                          fillColor: const Color(0xFF101826),
                          contentPadding: const EdgeInsets.symmetric(vertical: 11),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                            borderSide: const BorderSide(color: Color(0xFF1E293B)),
                          ),
                          focusedBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                            borderSide: const BorderSide(color: Color(0xFFEF4444)),
                          ),
                        ),
                      ),
                      const SizedBox(height: 10),
                      SingleChildScrollView(
                        scrollDirection: Axis.horizontal,
                        child: Row(
                          children: [
                            _buildStatusChip('all', 'Semua'),
                            _buildStatusChip('pending', 'Pending'),
                            _buildStatusChip('issued', 'Issued'),
                            _buildStatusChip('rejected', 'Rejected'),
                          ],
                        ),
                      ),
                      const SizedBox(height: 14),
                      if (filtered.isEmpty)
                        Container(
                          padding: const EdgeInsets.all(28),
                          decoration: BoxDecoration(
                            color: const Color(0xFF101826),
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: const Color(0xFF1E293B)),
                          ),
                          child: const Text(
                            'Belum ada permintaan barang keluar.',
                            textAlign: TextAlign.center,
                            style: TextStyle(color: Color(0xFF94A3B8), fontSize: 13),
                          ),
                        )
                      else
                        ...filtered.map(_buildRequestCard),
                    ],
                  ),
                ),
    );
  }

  Widget _buildSummaryTile(String label, int count, Color accent) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: const Color(0xFF101826),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: const Color(0xFF1E293B)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              label.toUpperCase(),
              style: const TextStyle(
                color: Color(0xFF94A3B8),
                fontSize: 10,
                fontWeight: FontWeight.w700,
                letterSpacing: 0.6,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              '$count',
              style: TextStyle(
                color: accent,
                fontSize: 20,
                fontWeight: FontWeight.w800,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildStatusChip(String value, String label) {
    final active = _selectedStatus == value;
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: ChoiceChip(
        label: Text(
          label,
          style: TextStyle(
            color: active ? Colors.white : const Color(0xFF94A3B8),
            fontSize: 12,
            fontWeight: FontWeight.w600,
          ),
        ),
        selected: active,
        selectedColor: const Color(0xFFEF4444),
        backgroundColor: const Color(0xFF101826),
        side: BorderSide(
          color: active ? const Color(0xFFEF4444) : const Color(0xFF1E293B),
        ),
        onSelected: (_) => setState(() => _selectedStatus = value),
      ),
    );
  }

  Widget _buildRequestCard(Map<String, dynamic> req) {
    final id = (req['id'] as num?)?.toInt() ?? 0;
    final code = req['request_code']?.toString() ?? '-';
    final status = req['status']?.toString() ?? 'pending';
    final statusColor = _statusColor(status);
    final deptName = req['department']?['name']?.toString() ?? '-';
    final requesterName = req['requester']?['name']?.toString() ?? '-';
    final notes = req['notes']?.toString();
    final items = req['items'] as List<dynamic>? ?? [];
    final validation = req['validation'] as Map<String, dynamic>?;

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: const Color(0xFF101826),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(
                  code,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 14,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: statusColor.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  status.toUpperCase(),
                  style: TextStyle(
                    color: statusColor,
                    fontSize: 10,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 6),
          Text(
            'Dept: $deptName • Pemohon: $requesterName',
            style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
          ),
          if (items.isNotEmpty) ...[
            const Divider(color: Color(0xFF1E293B), height: 18),
            ...items.map((item) {
              final sp = item['sparepart'] as Map<String, dynamic>?;
              final name = sp?['name']?.toString() ?? 'Sparepart';
              final unit = sp?['unit']?.toString() ?? 'pcs';
              final qty = item['quantity_requested'] ?? 0;
              return Padding(
                padding: const EdgeInsets.only(bottom: 4),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Text(
                        name,
                        style: const TextStyle(color: Color(0xFFE2E8F0), fontSize: 13),
                      ),
                    ),
                    Text(
                      '$qty $unit',
                      style: const TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w600,
                        fontSize: 13,
                      ),
                    ),
                  ],
                ),
              );
            }),
          ],
          if (notes != null && notes.trim().isNotEmpty) ...[
            const SizedBox(height: 6),
            Text(
              'Catatan: $notes',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
          ],
          if (validation != null &&
              validation['notes'] != null &&
              validation['notes'].toString().trim().isNotEmpty) ...[
            const SizedBox(height: 4),
            Text(
              'Validasi: ${validation['notes']}',
              style: const TextStyle(color: Color(0xFFCBD5E1), fontSize: 12),
            ),
          ],
          if (status.toLowerCase() == 'pending' && _isAdmin) ...[
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFF10B981),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                    onPressed: _isSubmitting
                        ? null
                        : () => _handleValidate(
                              outgoingRequestId: id,
                              requestCode: code,
                              status: 'approved',
                            ),
                    child: const Text(
                      'Setuju',
                      style: TextStyle(color: Colors.white, fontWeight: FontWeight.w600),
                    ),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: OutlinedButton(
                    style: OutlinedButton.styleFrom(
                      foregroundColor: const Color(0xFFFCA5A5),
                      side: const BorderSide(color: Color(0xFFEF4444)),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                    onPressed: _isSubmitting
                        ? null
                        : () => _handleValidate(
                              outgoingRequestId: id,
                              requestCode: code,
                              status: 'rejected',
                            ),
                    child: const Text(
                      'Tolak',
                      style: TextStyle(fontWeight: FontWeight.w600),
                    ),
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}
