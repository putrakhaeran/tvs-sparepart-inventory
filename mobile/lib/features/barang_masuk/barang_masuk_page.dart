import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';

import '../../services/api.service.dart';

class _InboundItem {
  final String invoiceNumber;
  final String invoiceDate;
  final int actualStock;
  final String code;
  final String itemName;
  final String supplier;
  final String supplierRequest;
  final int qtyIn;
  final String mlValidation;
  final bool isMlValid;
  final String updatedAt;
  final String status; // 'Diterima', 'Menunggu ML', 'Perlu Revisi'
  final int incomingRequestItemId;
  final int? incomingGoodId;
  final int quantityRequested;

  const _InboundItem({
    required this.code,
    required this.itemName,
    required this.supplier,
    required this.supplierRequest,
    required this.qtyIn,
    required this.mlValidation,
    required this.isMlValid,
    required this.updatedAt,
    required this.status,
    this.incomingRequestItemId = 0,
    this.incomingGoodId,
    this.quantityRequested = 0,
    this.invoiceNumber = '-',
    this.invoiceDate = '-',
    this.actualStock = 0,
  });
}

class BarangMasukPage extends StatefulWidget {
  const BarangMasukPage({super.key});

  @override
  State<BarangMasukPage> createState() => _BarangMasukPageState();
}

class _BarangMasukPageState extends State<BarangMasukPage> {
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _selectedDate = 'Semua Tanggal';
  List<String> _dateOptions = ['Semua Tanggal'];
  String _selectedSupplier = 'Semua Supplier';
  String _selectedStatus = 'Semua Status';
  int _currentPage = 1;
  static const int _pageSize = 3;

  final List<_InboundItem> _items = [];

  int _incomingToday = 0;
  int _totalIncoming = 0;
  int _totalSuppliers = 0;
  List<String> _supplierOptions = ['Semua Supplier'];
  int _pendingValidation = 0;

  bool _isLoading = false;
  String? _loadError;

  @override
  void initState() {
    super.initState();
    _loadIncomingRequests();
  }

  Future<void> _loadIncomingRequests() async {
    setState(() {
      _isLoading = true;
      _loadError = null;
    });

    try {
      final requests = await ApiService.getIncomingRequests();

      final List<_InboundItem> loadedItems = [];

      int incomingToday = 0;
      int totalIncoming = 0;
      int pendingValidation = 0;

      final Set<String> suppliers = {};
      final today = DateTime.now();

      for (final request in requests) {
        final supplierData = request['supplier'] is Map
            ? Map<String, dynamic>.from(request['supplier'])
            : <String, dynamic>{};

        final supplierName =
            request['supplier_name']?.toString().trim().isNotEmpty == true
                ? request['supplier_name'].toString().trim()
                : supplierData['name']?.toString().trim() ?? '';

        if (supplierName.isNotEmpty) {
          suppliers.add(supplierName);
        }

        final rawItems = request['items'] as List? ?? [];

        for (final rawItem in rawItems) {
          final item = Map<String, dynamic>.from(rawItem);
          final incomingGoods = item['incoming_goods'] as List? ?? [];

          for (final rawGood in incomingGoods) {
            final good = Map<String, dynamic>.from(rawGood);

            totalIncoming++;

            final receivedAt = DateTime.tryParse(
              good['received_at']?.toString() ?? '',
            );

            if (receivedAt != null &&
                receivedAt.year == today.year &&
                receivedAt.month == today.month &&
                receivedAt.day == today.day) {
              incomingToday++;
            }

            final validations = good['validations'] as List? ?? [];

            if (validations.isEmpty) {
              pendingValidation++;
            }
          }
        }
      }

      for (final request in requests) {
        final supplierData = request['supplier'] is Map
            ? Map<String, dynamic>.from(request['supplier'])
            : <String, dynamic>{};

        final supplierName =
        request['supplier_name']?.toString().trim().isNotEmpty == true
            ? request['supplier_name'].toString()
            : supplierData['name']?.toString() ?? '-';

        final requestCode = request['request_code']?.toString() ?? '-';
        final invoiceNumber =
            request['invoice_number']?.toString().trim() ?? '-';

        final invoiceDate = _formatApiDate(
          request['invoice_date']?.toString(),
        );

        final requestStatus = request['status']?.toString() ?? 'pending';

        final rawItems = request['items'] as List? ?? [];

        for (final rawItem in rawItems) {
          final item = Map<String, dynamic>.from(rawItem);

          final sparepart = item['sparepart'] is Map
              ? Map<String, dynamic>.from(item['sparepart'])
              : <String, dynamic>{};

          final inventories = sparepart['inventories'] as List? ?? [];

          int actualStock = 0;

          for (final inventory in inventories) {
            actualStock += int.tryParse(
              inventory['quantity'].toString(),
            ) ?? 0;
          }

          final incomingGoods = (item['incoming_goods'] as List? ?? [])
              .map((e) => Map<String, dynamic>.from(e))
              .toList();

          int totalReceived = 0;
          int? latestIncomingGoodId;
          String? latestReceivedAt;
          String? validationStatus;

          for (final good in incomingGoods) {
            totalReceived +=
                int.tryParse(good['quantity_received'].toString()) ?? 0;

            latestIncomingGoodId = int.tryParse(good['id'].toString());

            latestReceivedAt = good['received_at']?.toString();

            final validations = good['validations'] as List? ?? [];

            if (validations.isNotEmpty) {
              final latestValidation = Map<String, dynamic>.from(
                validations.last,
              );

              validationStatus = latestValidation['status']?.toString();
            }
          }

          final bool isApproved = validationStatus == 'approved';
          final bool isRejected = validationStatus == 'rejected';

          final String validationLabel = isApproved
              ? 'Disetujui'
              : isRejected
              ? 'Ditolak'
              : 'Menunggu Validasi';

          final String itemStatus = isApproved
              ? 'Diterima'
              : isRejected
              ? 'Perlu Revisi'
              : 'Menunggu ML';

          final dateSource =
              latestReceivedAt ??
              request['invoice_date']?.toString() ??
              request['created_at']?.toString();

          loadedItems.add(
            _InboundItem(
              actualStock: actualStock,
              invoiceNumber: invoiceNumber,
              invoiceDate: invoiceDate,
              code: sparepart['part_number']?.toString() ?? '-',
              itemName: sparepart['name']?.toString() ?? '-',
              supplier: supplierName,
              supplierRequest: '$requestCode • $requestStatus',
              qtyIn: totalReceived,
              mlValidation: validationLabel,
              isMlValid: isApproved,
              updatedAt: _formatApiDate(dateSource),
              status: itemStatus,
              incomingRequestItemId: int.tryParse(item['id'].toString()) ?? 0,
              incomingGoodId: latestIncomingGoodId,
              quantityRequested:
                  int.tryParse(item['quantity_requested'].toString()) ?? 0,
            ),
          );
        }
      }

      if (!mounted) return;

      setState(() {
        _items
          ..clear()
          ..addAll(loadedItems);

        _incomingToday = incomingToday;
        _totalIncoming = totalIncoming;
        _totalSuppliers = suppliers.length;
        final dates = loadedItems
            .map((item) => item.updatedAt)
            .where((date) => date != '-')
            .toSet()
            .toList()
          ..sort((a, b) {
            final partsA = a.split('-');
            final partsB = b.split('-');

            if (partsA.length != 3 || partsB.length != 3) {
              return b.compareTo(a);
            }

            final dateA = DateTime.tryParse(
              '${partsA[2]}-${partsA[1]}-${partsA[0]}',
            );
            final dateB = DateTime.tryParse(
              '${partsB[2]}-${partsB[1]}-${partsB[0]}',
            );

            if (dateA == null || dateB == null) return 0;

            return dateB.compareTo(dateA);
          });

        _dateOptions = ['Semua Tanggal', ...dates];

        if (!_dateOptions.contains(_selectedDate)) {
          _selectedDate = 'Semua Tanggal';
        }
        _supplierOptions = [
          'Semua Supplier',
          ...suppliers.toList()..sort(),
        ];

        if (!_supplierOptions.contains(_selectedSupplier)) {
          _selectedSupplier = 'Semua Supplier';
        }
        _pendingValidation = pendingValidation;

        _isLoading = false;
        _currentPage = 1;
      });
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _isLoading = false;
        _loadError = e.toString();
      });
    }
  }

  String _formatApiDate(String? value) {
    if (value == null || value.isEmpty) return '-';

    final date = DateTime.tryParse(value);

    if (date == null) return value;

    final day = date.day.toString().padLeft(2, '0');
    final month = date.month.toString().padLeft(2, '0');

    return '$day-$month-${date.year}';
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  String _formatNumber(int number) {
    final s = number.toString();
    final buffer = StringBuffer();
    for (int i = 0; i < s.length; i++) {
      if (i > 0 && (s.length - i) % 3 == 0) buffer.write('.');
      buffer.write(s[i]);
    }
    return buffer.toString();
  }

  List<_InboundItem> get _filteredItems {
    final q = _searchQuery.trim().toLowerCase();
    return _items.where((item) {
      final matchQuery =
          q.isEmpty ||
          item.invoiceNumber.toLowerCase().contains(q) ||
          item.code.toLowerCase().contains(q) ||
          item.itemName.toLowerCase().contains(q) ||
          item.supplier.toLowerCase().contains(q) ||
          item.supplierRequest.toLowerCase().contains(q) ||
          item.mlValidation.toLowerCase().contains(q);

      final matchDate =
          _selectedDate == 'Semua Tanggal' || item.updatedAt == _selectedDate;

      final matchSupplier =
          _selectedSupplier == 'Semua Supplier' ||
          item.supplier == _selectedSupplier;

      final matchStatus =
          _selectedStatus == 'Semua Status' || item.status == _selectedStatus;

      return matchQuery && matchDate && matchSupplier && matchStatus;
    }).toList();
  }

  void _onDrawerTap(String menu) {
    Navigator.pop(context);

    // Jika sedang berada di halaman Dashboard, tidak perlu pindah lagi
    if (menu == 'Dashboard') return;

    if (menu == 'Data Sparepart') {
      Navigator.pushReplacementNamed(context, '/sparepart');
      return;
    }

    if (menu == 'Barang Masuk') {
      Navigator.pushReplacementNamed(context, '/barang-masuk');
      return;
    }

    if (menu == 'Barang Keluar') {
      Navigator.pushReplacementNamed(context, '/barang-keluar');
      return;
    }

    ScaffoldMessenger.of(context).hideCurrentSnackBar();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        backgroundColor: const Color(0xFF101826),
        content: Text(
          'Menu "$menu" belum diaktifkan.',
          style: const TextStyle(color: Colors.white),
        ),
        duration: const Duration(seconds: 2),
      ),
    );
  }

  Future<void> _showReceiveDialog(_InboundItem item) async {
    final quantity = await showDialog<int>(
      context: context,
      builder: (ctx) => _ReceiveQuantityDialog(item: item),
    );

    if (!mounted || quantity == null) return;

    try {
      await ApiService.receiveIncomingGood(
        incomingRequestItemId: item.incomingRequestItemId,
        quantityReceived: quantity,
      );

      if (!mounted) return;

      await _loadIncomingRequests();

      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Penerimaan berhasil dicatat. Menunggu validasi.'),
          backgroundColor: Color(0xFF10B981),
        ),
      );
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Gagal mencatat penerimaan: $e'),
          backgroundColor: const Color(0xFFEF4444),
        ),
      );
    }
  }

  Future<void> _confirmValidation(_InboundItem item, String status) async {
    final isApproved = status == 'approved';

    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF090E1A),
        title: Text(
          isApproved ? 'Konfirmasi Approve' : 'Konfirmasi Reject',
          style: const TextStyle(color: Colors.white),
        ),
        content: Text(
          isApproved
              ? 'Apakah kamu yakin ingin menyetujui penerimaan ini? Stok akan bertambah.'
              : 'Apakah kamu yakin ingin menolak penerimaan ini? Stok tidak akan berubah.',
          style: const TextStyle(color: Colors.white70),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: Text(
              isApproved ? 'Ya, Approve' : 'Ya, Reject',
              style: TextStyle(
                color: isApproved
                    ? const Color(0xFF10B981)
                    : const Color(0xFFEF4444),
              ),
            ),
          ),
        ],
      ),
    );

    if (!mounted || confirmed != true) return;

    await _validateIncoming(item, status);
  }

  Future<void> _validateIncoming(_InboundItem item, String status) async {
    final id = item.incomingGoodId;
    

    if (id == null) return;

    try {
      await ApiService.validateIncomingGood(
        incomingGoodId: id,
        status: status,
        location: 'Gudang Utama',
      );

      if (!mounted) return;

      await _loadIncomingRequests();

      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            status == 'approved'
                ? 'Barang berhasil disetujui.'
                : 'Barang berhasil ditolak.',
          ),
        ),
      );
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Validasi gagal: $e'),
          backgroundColor: const Color(0xFFEF4444),
        ),
      );
    }
  }

  void _showDetailDialog(_InboundItem item) {
    showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF101826),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: Color(0xFF1E293B)),
        ),
        title: Text(
          'Detail Barang Masuk • ${item.code}',
          style: const TextStyle(color: Colors.white, fontSize: 16),
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              item.itemName,
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Supplier: ${item.supplier}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Permintaan Supplier: ${item.supplierRequest}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Jumlah Diajukan: ${_formatNumber(item.quantityRequested)}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Stok Aktual: ${_formatNumber(item.actualStock)}',
              style: const TextStyle(
                color: Color(0xFF10B981),
                fontSize: 12,
              ),
            ),
            Text(
              'Jumlah Tercatat: ${_formatNumber(item.qtyIn)}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Validasi ML: ${item.mlValidation}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Update: ${item.updatedAt} • Status: ${item.status}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
          ],
        ),
        actions: [
          if (item.incomingGoodId == null && item.incomingRequestItemId > 0)
            TextButton(
              onPressed: () {
                Navigator.pop(ctx);
                _showReceiveDialog(item);
              },
              child: const Text(
                'Catat Penerimaan',
                style: TextStyle(color: Color(0xFF10B981)),
              ),
            ),

          if (item.incomingGoodId != null && item.status == 'Menunggu ML') ...[
            TextButton(
              onPressed: () {
                Navigator.pop(ctx);
                _confirmValidation(item, 'rejected');
              },
              child: const Text(
                'Reject',
                style: TextStyle(color: Color(0xFFEF4444)),
              ),
            ),
            TextButton(
              onPressed: () {
                Navigator.pop(ctx);
                _confirmValidation(item, 'approved');
              },
              child: const Text(
                'Approve',
                style: TextStyle(color: Color(0xFF10B981)),
              ),
            ),
          ],

          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: const Text(
              'Tutup',
              style: TextStyle(color: Color(0xFFEF4444)),
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final filtered = _filteredItems;
    final totalPages = (filtered.length / _pageSize).ceil().clamp(1, 999);
    final safePage = _currentPage.clamp(1, totalPages);
    final startIdx = (safePage - 1) * _pageSize;
    final pagedItems = filtered.skip(startIdx).take(_pageSize).toList();

    return Scaffold(
      backgroundColor: const Color(0xFF090E1A),
      drawer: _buildNavigationDrawer(),
      appBar: AppBar(
        backgroundColor: const Color(0xFF0C1322),
        foregroundColor: Colors.white,
        elevation: 0,
        titleSpacing: 4,
        title: Row(
          children: [
            Container(
              width: 30,
              height: 30,
              alignment: Alignment.center,
              decoration: BoxDecoration(
                color: const Color(0xFFEF4444),
                borderRadius: BorderRadius.circular(7),
              ),
              child: const Text(
                'PS',
                style: TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.bold,
                  color: Colors.white,
                ),
              ),
            ),
            const SizedBox(width: 10),
            const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'SPAREPART ENTERPRISE',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                    letterSpacing: 0.5,
                  ),
                ),
                Text(
                  'DEALER MANAGEMENT',
                  style: TextStyle(
                    fontSize: 9,
                    letterSpacing: 0.7,
                    color: Color(0xFF64748B),
                  ),
                ),
              ],
            ),
          ],
        ),
        actions: [
          Stack(
            alignment: Alignment.center,
            children: [
              IconButton(
                icon: const Icon(Icons.notifications_none_rounded),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(
                      backgroundColor: Color(0xFF101826),
                      content: Text('4 notifikasi transaksi masuk'),
                    ),
                  );
                },
              ),
              Positioned(
                top: 10,
                right: 10,
                child: Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 4,
                    vertical: 1,
                  ),
                  decoration: BoxDecoration(
                    color: const Color(0xFFEF4444),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: const Text(
                    '4',
                    style: TextStyle(
                      fontSize: 9,
                      fontWeight: FontWeight.bold,
                      color: Colors.white,
                    ),
                  ),
                ),
              ),
            ],
          ),
          Padding(
            padding: const EdgeInsets.only(right: 12),
            child: CircleAvatar(
              radius: 15,
              backgroundColor: const Color(0xFFEF4444),
              child: const Text(
                'S',
                style: TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.bold,
                  color: Colors.white,
                ),
              ),
            ),
          ),
        ],
      ),
      body: LayoutBuilder(
        builder: (context, constraints) {
          return SingleChildScrollView(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Barang Masuk',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                  ),
                ),
                const SizedBox(height: 4),
                const Text(
                  'Catat dan kelola sparepart motor TVS yang masuk dari supplier ke gudang secara terstruktur dan real-time.',
                  style: TextStyle(fontSize: 12, color: Color(0xFF94A3B8)),
                ),
                const SizedBox(height: 20),

                // Tombol OCR Invoice
                Wrap(
                  spacing: 12,
                  runSpacing: 12,
                  children: [
                    ElevatedButton.icon(
                      onPressed: () => _pickInvoice(ImageSource.gallery),
                      icon: const Icon(Icons.upload_file),
                      label: const Text('Upload Invoice'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFFEF4444),
                        foregroundColor: Colors.white,
                      ),
                    ),
                    ElevatedButton.icon(
                      onPressed: () => _pickInvoice(ImageSource.camera),
                      icon: const Icon(Icons.camera_alt),
                      label: const Text('Ambil Foto'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFFEF4444),
                        foregroundColor: Colors.white,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 20),

                // 4 Summary Cards
                _buildSummarySection(constraints.maxWidth),
                const SizedBox(height: 20),

                // Search & Filter Bar
                _buildFilterPanel(constraints.maxWidth),
                const SizedBox(height: 16),

                // Table with Permintaan Supplier & ML (Validate) columns
                _buildTableCard(
                  filtered: filtered,
                  pagedItems: pagedItems,
                  safePage: safePage,
                  totalPages: totalPages,
                  startIdx: startIdx,
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Future<void> _pickInvoice(ImageSource source) async {
    try {
      final picker = ImagePicker();

      final image = await picker.pickImage(
        source: source,
        imageQuality: 85,
      );

      if (image == null || !mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Sedang memproses OCR dan RAG...'),
          duration: Duration(seconds: 30),
        ),
      );

      final result = await ApiService.extractInvoice(image.path);

      if (!mounted) return;

      ScaffoldMessenger.of(context).hideCurrentSnackBar();

      final invoice = Map<String, dynamic>.from(
        result['invoice'] ?? {},
      );

      final rag = Map<String, dynamic>.from(
        result['rag_matching'] ?? {},
      );

      final confirmed = await showDialog<bool>(
        context: context,
        barrierDismissible: false,
        builder: (dialogContext) => _OcrConfirmationDialog(
          invoice: invoice,
          rag: rag,
        ),
      );

      if (!mounted) return;

      if (confirmed == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text(
              'Pengajuan barang masuk berhasil dibuat.',
            ),
          ),
        );

        await _loadIncomingRequests();
      }
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).hideCurrentSnackBar();

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Gagal memproses invoice: $e'),
        ),
      );
    }
  }

  Widget _buildNavigationDrawer() {
    return Drawer(
      backgroundColor: const Color(0xFF0C1322),
      child: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _drawerSection('OVERVIEW', topPadding: 16),
            _drawerItem(
              icon: Icons.grid_view_rounded,
              title: 'Dashboard',
              isSelected: false,
            ),
            _drawerSection('INVENTORY', topPadding: 18),
            _drawerItem(
              icon: Icons.inventory_2_outlined,
              title: 'Data Sparepart',
              isSelected: false,
            ),
            _drawerSection('PERMINTAAN', topPadding: 18),
            _drawerItem(
              icon: Icons.move_to_inbox_outlined,
              title: 'Barang Masuk',
              isSelected: true,
            ),
            _drawerItem(
              icon: Icons.shopping_cart_outlined,
              title: 'Barang Keluar',
              isSelected: false,
            ),
            const Spacer(),
            const Divider(color: Color(0xFF1E293B), height: 1),
            Padding(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  CircleAvatar(
                    radius: 16,
                    backgroundColor: const Color(0xFF1E293B),
                    child: const Text(
                      'SA',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                  ),
                  const SizedBox(width: 10),
                  const Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Super Admin',
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w600,
                          color: Colors.white,
                        ),
                      ),
                      Text(
                        'Administrator',
                        style: TextStyle(
                          fontSize: 11,
                          color: Color(0xFF64748B),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
            ListTile(
              dense: true,
              leading: const Icon(
                Icons.logout,
                color: Color(0xFFEF4444),
                size: 18,
              ),
              title: const Text(
                'Logout',
                style: TextStyle(color: Color(0xFFEF4444), fontSize: 13),
              ),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushReplacementNamed(context, '/');
              },
            ),
            const SizedBox(height: 8),
          ],
        ),
      ),
    );
  }

  Widget _drawerSection(String text, {double topPadding = 12}) {
    return Padding(
      padding: EdgeInsets.fromLTRB(16, topPadding, 16, 8),
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 10,
          fontWeight: FontWeight.w600,
          letterSpacing: 1,
          color: Color(0xFF64748B),
        ),
      ),
    );
  }

  Widget _drawerItem({
  required IconData icon,
  required String title,
  required bool isSelected,
}) {
  return Padding(
    padding: const EdgeInsets.symmetric(
      horizontal: 12,
      vertical: 2,
    ),
    child: Material(
      color: isSelected
          ? const Color(0xFFEF4444)
          : Colors.transparent,
      borderRadius: BorderRadius.circular(8),
      child: ListTile(
        dense: true,
        leading: Icon(
          icon,
          color: isSelected
              ? Colors.white
              : const Color(0xFF94A3B8),
          size: 18,
        ),
        title: Text(
          title,
          style: TextStyle(
            color: isSelected
                ? Colors.white
                : const Color(0xFFCBD5E1),
            fontSize: 13,
            fontWeight: isSelected
                ? FontWeight.w600
                : FontWeight.normal,
          ),
        ),
        onTap: () => _onDrawerTap(title),
      ),
    ),
  );
}

  Widget _buildSummarySection(double totalWidth) {
    final cards = [
      _buildSummaryCard(
        title: 'Barang Masuk Hari Ini',
        value: _incomingToday.toString(),
        valueColor: const Color(0xFF3B82F6),
        icon: Icons.apps_rounded,
        iconColor: const Color(0xFF3B82F6),
      ),
      _buildSummaryCard(
        title: 'Transaksi Masuk',
        value: _totalIncoming.toString(),
        valueColor: const Color(0xFF10B981),
        icon: Icons.check_circle_outline,
        iconColor: const Color(0xFF10B981),
      ),
      _buildSummaryCard(
        title: 'Supplier Terlibat',
        value: _totalSuppliers.toString(),
        valueColor: const Color(0xFFF59E0B),
        icon: Icons.warning_amber_rounded,
        iconColor: const Color(0xFFF59E0B),
      ),
      _buildSummaryCard(
        title: 'Menunggu Validasi',
        value: _pendingValidation.toString(),
        valueColor: const Color(0xFFEF4444),
        badgeText: 'Alert',
        badgeColor: const Color(0xFFEF4444),
        icon: Icons.warning_amber_rounded,
        iconColor: const Color(0xFFEF4444),
      ),
    ];

    if (totalWidth >= 1050) {
      return Row(
        children: [
          Expanded(child: cards[0]),
          const SizedBox(width: 14),
          Expanded(child: cards[1]),
          const SizedBox(width: 14),
          Expanded(child: cards[2]),
          const SizedBox(width: 14),
          Expanded(child: cards[3]),
        ],
      );
    }

    if (totalWidth >= 600) {
      return Column(
        children: [
          Row(
            children: [
              Expanded(child: cards[0]),
              const SizedBox(width: 12),
              Expanded(child: cards[1]),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(child: cards[2]),
              const SizedBox(width: 12),
              Expanded(child: cards[3]),
            ],
          ),
        ],
      );
    }

    return Column(
      children: [
        cards[0],
        const SizedBox(height: 12),
        cards[1],
        const SizedBox(height: 12),
        cards[2],
        const SizedBox(height: 12),
        cards[3],
      ],
    );
  }

  Widget _buildSummaryCard({
    required String title,
    required String value,
    required Color valueColor,
    required IconData icon,
    required Color iconColor,
    String? badgeText,
    Color? badgeColor,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFF101826),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Container(
                padding: const EdgeInsets.all(7),
                decoration: BoxDecoration(
                  color: iconColor.withValues(alpha: 0.14),
                  borderRadius: BorderRadius.circular(7),
                ),
                child: Icon(icon, size: 17, color: iconColor),
              ),
              if (badgeText != null && badgeColor != null)
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 7,
                    vertical: 2,
                  ),
                  decoration: BoxDecoration(
                    color: badgeColor.withValues(alpha: 0.16),
                    borderRadius: BorderRadius.circular(5),
                  ),
                  child: Text(
                    badgeText,
                    style: TextStyle(
                      fontSize: 10,
                      fontWeight: FontWeight.bold,
                      color: badgeColor,
                    ),
                  ),
                ),
            ],
          ),
          const SizedBox(height: 16),
          Text(
            title,
            style: const TextStyle(fontSize: 12, color: Color(0xFF94A3B8)),
          ),
          const SizedBox(height: 4),
          Text(
            value,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: valueColor,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterPanel(double totalWidth) {
    final isWide = totalWidth >= 950;
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFF101826),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: isWide
          ? Row(
              children: [
                Expanded(
                  flex: 3,
                  child: _buildFilterGroup(
                    label: 'PENCARIAN',
                    child: _searchBox(),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 1,
                  child: _buildFilterGroup(
                    label: 'TANGGAL',
                    child: _buildDropdown(
                      value: _selectedDate,
                      items: _dateOptions,
                      onChanged: (v) => setState(() {
                        _selectedDate = v!;
                        _currentPage = 1;
                      }),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 1,
                  child: _buildFilterGroup(
                    label: 'SUPPLIER',
                    child: _buildDropdown(
                      value: _selectedSupplier,
                      items: _supplierOptions,
                      onChanged: (v) => setState(() {
                        _selectedSupplier = v!;
                        _currentPage = 1;
                      }),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 1,
                  child: _buildFilterGroup(
                    label: 'STATUS',
                    child: _buildDropdown(
                      value: _selectedStatus,
                      items: const ['Semua Status', 'Diterima', 'Menunggu ML'],
                      onChanged: (v) => setState(() {
                        _selectedStatus = v!;
                        _currentPage = 1;
                      }),
                    ),
                  ),
                ),
              ],
            )
          : Column(
              children: [
                _buildFilterGroup(label: 'PENCARIAN', child: _searchBox()),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: _buildFilterGroup(
                        label: 'TANGGAL',
                        child: _buildDropdown(
                          value: _selectedDate,
                          items: _dateOptions,
                          onChanged: (v) => setState(() {
                            _selectedDate = v!;
                            _currentPage = 1;
                          }),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: _buildFilterGroup(
                        label: 'SUPPLIER',
                        child: _buildDropdown(
                          value: _selectedSupplier,
                          items: _supplierOptions,
                          onChanged: (v) => setState(() {
                            _selectedSupplier = v!;
                            _currentPage = 1;
                          }),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: _buildFilterGroup(
                        label: 'STATUS',
                        child: _buildDropdown(
                          value: _selectedStatus,
                          items: const [
                            'Semua Status',
                            'Diterima',
                            'Menunggu ML',
                          ],
                          onChanged: (v) => setState(() {
                            _selectedStatus = v!;
                            _currentPage = 1;
                          }),
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            ),
    );
  }

  Widget _searchBox() {
    return TextField(
      controller: _searchController,
      onChanged: (v) => setState(() {
        _searchQuery = v;
        _currentPage = 1;
      }),
      style: const TextStyle(fontSize: 13, color: Colors.white),
      decoration: InputDecoration(
        hintText: 'Cari kode transaksi, nama sparepart, atau supplier...',
        hintStyle: const TextStyle(fontSize: 12, color: Color(0xFF64748B)),
        prefixIcon: const Icon(
          Icons.search,
          size: 18,
          color: Color(0xFF64748B),
        ),
        filled: true,
        fillColor: const Color(0xFF0C1322),
        contentPadding: const EdgeInsets.symmetric(vertical: 10),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(6),
          borderSide: const BorderSide(color: Color(0xFF1E293B)),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(6),
          borderSide: const BorderSide(color: Color(0xFFEF4444)),
        ),
      ),
    );
  }

  Widget _buildTableCard({
    required List<_InboundItem> filtered,
    required List<_InboundItem> pagedItems,
    required int safePage,
    required int totalPages,
    required int startIdx,
  }) {
    final fromItem = filtered.isEmpty ? 0 : startIdx + 1;
    final toItem = startIdx + pagedItems.length;

    return Container(
      decoration: BoxDecoration(
        color: const Color(0xFF101826),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: Column(
        children: [
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: SizedBox(
              width: 1220,
              child: Table(
                columnWidths: const {
                  0: FlexColumnWidth(1.0), // Kode
                  1: FlexColumnWidth(1.7), // Nama Barang
                  2: FlexColumnWidth(1.6), // Supplier
                  3: FlexColumnWidth(1.9), // Permintaan Supplier
                  4: FlexColumnWidth(1.1), // Stok Masuk
                  5: FlexColumnWidth(1.7), // ML (Validate)
                  6: FlexColumnWidth(1.2), // Update
                  7: FlexColumnWidth(1.1), // Status
                  8: FlexColumnWidth(1.3), // Aksi
                },
                children: [
                  TableRow(
                    decoration: const BoxDecoration(
                      color: Color(0xFF0C1322),
                      border: Border(
                        bottom: BorderSide(color: Color(0xFF1E293B)),
                      ),
                    ),
                    children: [
                      _tableHeaderCell('KODE'),
                      _tableHeaderCell('NAMA BARANG'),
                      _tableHeaderCell('SUPPLIER'),
                      _tableHeaderCell('NO. INVOICE'),
                      _tableHeaderCell('STOK'),
                      _tableHeaderCell('ML (VALIDATE)'),
                      _tableHeaderCell('UPDATE'),
                      _tableHeaderCell('STATUS'),
                      _tableHeaderCell('AKSI', alignment: Alignment.center),
                    ],
                  ),
                  if (pagedItems.isEmpty)
                    TableRow(
                      children: List.generate(
                        9,
                        (i) => Padding(
                          padding: const EdgeInsets.all(20),
                          child: i == 1
                              ? Text(
                                  _isLoading
                                      ? 'Memuat data barang masuk...'
                                      : _loadError != null
                                      ? 'Gagal memuat data: $_loadError'
                                      : 'Data barang masuk tidak ditemukan.',
                                  style: const TextStyle(
                                    color: Color(0xFF94A3B8),
                                  ),
                                )
                              : const SizedBox.shrink(),
                        ),
                      ),
                    )
                  else
                    ...List.generate(pagedItems.length, (idx) {
                      final item = pagedItems[idx];
                      final isAccepted = item.status == 'Diterima';

                      return TableRow(
                        decoration: const BoxDecoration(
                          border: Border(
                            bottom: BorderSide(
                              color: Color(0xFF1E293B),
                              width: 0.5,
                            ),
                          ),
                        ),
                        children: [
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Text(
                              item.code,
                              style: const TextStyle(
                                fontSize: 12,
                                fontWeight: FontWeight.bold,
                                color: Color(0xFFEF4444),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Text(
                              item.itemName,
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Text(
                              item.supplier,
                              style: const TextStyle(
                                fontSize: 12,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 8,
                                vertical: 4,
                              ),
                              decoration: BoxDecoration(
                                color: const Color(0xFF0C1322),
                                borderRadius: BorderRadius.circular(6),
                                border: Border.all(
                                  color: const Color(0xFF1E293B),
                                ),
                              ),
                              child: Text(
                                item.invoiceNumber,
                                style: const TextStyle(
                                  fontSize: 11,
                                  color: Color(0xFFE2E8F0),
                                ),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Text(
                              _formatNumber(item.actualStock),
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Align(
                              alignment: Alignment.centerLeft,
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 9,
                                  vertical: 4,
                                ),
                                decoration: BoxDecoration(
                                  color: item.isMlValid
                                      ? const Color(0xFF3B82F6)
                                            .withValues(alpha: 0.16)
                                      : const Color(0xFFF59E0B)
                                            .withValues(alpha: 0.16),
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  item.mlValidation,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: item.isMlValid
                                        ? const Color(0xFF60A5FA)
                                        : const Color(0xFFFBBF24),
                                  ),
                                ),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Text(
                              item.updatedAt,
                              style: const TextStyle(
                                fontSize: 12,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 14,
                              vertical: 14,
                            ),
                            child: Align(
                              alignment: Alignment.centerLeft,
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 10,
                                  vertical: 4,
                                ),
                                decoration: BoxDecoration(
                                  color: isAccepted
                                      ? const Color(0xFF10B981)
                                            .withValues(alpha: 0.2)
                                      : const Color(0xFFEF4444)
                                            .withValues(alpha: 0.2),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Text(
                                  item.status,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: isAccepted
                                        ? const Color(0xFF10B981)
                                        : const Color(0xFFEF4444),
                                  ),
                                ),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 8,
                              vertical: 10,
                            ),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                _tableActionButton(
                                  Icons.help_outline,
                                  onTap: () => _showDetailDialog(item),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.verified_outlined,
                                  color: const Color(0xFF10B981),
                                  onTap: () => _showDetailDialog(item),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.logout_outlined,
                                  color: const Color(0xFFEF4444),
                                  onTap: () => _showDetailDialog(item),
                                ),

                                Text(
                                  'Invoice: ${item.invoiceNumber}',
                                  style: const TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                Text(
                                  'Tanggal Invoice: ${item.invoiceDate}',
                                  style: const TextStyle(
                                    color: Color(0xFF94A3B8),
                                    fontSize: 12,
                                  ),
                                ),
                                const SizedBox(height: 8),
                              ],
                            ),
                          ),
                        ],
                      );
                    }),
                ],
              ),
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            decoration: const BoxDecoration(
              border: Border(top: BorderSide(color: Color(0xFF1E293B))),
            ),
            child: Wrap(
              spacing: 12,
              runSpacing: 12,
              alignment: WrapAlignment.spaceBetween,
              crossAxisAlignment: WrapCrossAlignment.center,
              children: [
                Text(
                  'Menampilkan $fromItem-$toItem dari ${filtered.length} transaksi masuk',
                  style: const TextStyle(
                    fontSize: 12,
                    color: Color(0xFF64748B),
                  ),
                ),
                Wrap(
                  spacing: 4,
                  runSpacing: 4,
                  children: [
                    _pageButton(
                      '<',
                      disabled: safePage <= 1,
                      onTap: safePage <= 1
                          ? null
                          : () => setState(() => _currentPage = safePage - 1),
                    ),
                    ...List.generate(totalPages, (index) {
                      final p = index + 1;
                      return _pageButton(
                        '$p',
                        active: p == safePage,
                        onTap: () => setState(() => _currentPage = p),
                      );
                    }),
                    _pageButton(
                      '>',
                      disabled: safePage >= totalPages,
                      onTap: safePage >= totalPages
                          ? null
                          : () => setState(() => _currentPage = safePage + 1),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterGroup({required String label, required Widget child}) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 10,
            fontWeight: FontWeight.w600,
            letterSpacing: 0.8,
            color: Color(0xFF64748B),
          ),
        ),
        const SizedBox(height: 6),
        child,
      ],
    );
  }

  Widget _buildDropdown({
    required String value,
    required List<String> items,
    required ValueChanged<String?> onChanged,
  }) {
    return Container(
      height: 38,
      padding: const EdgeInsets.symmetric(horizontal: 10),
      decoration: BoxDecoration(
        color: const Color(0xFF0C1322),
        borderRadius: BorderRadius.circular(6),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: DropdownButtonHideUnderline(
        child: DropdownButton<String>(
          value: value,
          isExpanded: true,
          dropdownColor: const Color(0xFF101826),
          style: const TextStyle(fontSize: 12, color: Colors.white),
          items: items
              .map((e) => DropdownMenuItem(value: e, child: Text(e)))
              .toList(),
          onChanged: onChanged,
        ),
      ),
    );
  }

  Widget _tableHeaderCell(
    String text, {
    Alignment alignment = Alignment.centerLeft,
  }) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
      alignment: alignment,
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 10,
          fontWeight: FontWeight.w600,
          letterSpacing: 0.8,
          color: Color(0xFF64748B),
        ),
      ),
    );
  }

  Widget _tableActionButton(
    IconData icon, {
    Color color = const Color(0xFF3B82F6),
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(6),
      child: Container(
        width: 28,
        height: 28,
        decoration: BoxDecoration(
          color: const Color(0xFF0C1322),
          borderRadius: BorderRadius.circular(6),
          border: Border.all(color: const Color(0xFF1E293B)),
        ),
        child: Icon(icon, size: 14, color: color),
      ),
    );
  }

  Widget _pageButton(
    String text, {
    bool active = false,
    bool disabled = false,
    VoidCallback? onTap,
  }) {
    return InkWell(
      onTap: disabled ? null : onTap,
      borderRadius: BorderRadius.circular(4),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
        decoration: BoxDecoration(
          color: active
              ? const Color(0xFFEF4444)
              : (disabled ? Colors.transparent : const Color(0xFF0C1322)),
          borderRadius: BorderRadius.circular(4),
          border: Border.all(
            color: active ? const Color(0xFFEF4444) : const Color(0xFF1E293B),
          ),
        ),
        child: Text(
          text,
          style: TextStyle(
            fontSize: 11,
            fontWeight: FontWeight.w600,
            color: active
                ? Colors.white
                : (disabled
                      ? const Color(0xFF334155)
                      : const Color(0xFF94A3B8)),
          ),
        ),
      ),
    );
  }
}

class _ReceiveQuantityDialog extends StatefulWidget {
  final _InboundItem item;

  const _ReceiveQuantityDialog({required this.item});

  @override
  State<_ReceiveQuantityDialog> createState() => _ReceiveQuantityDialogState();
}

class _ReceiveQuantityDialogState extends State<_ReceiveQuantityDialog> {
  final _formKey = GlobalKey<FormState>();
  final _quantityController = TextEditingController();

  @override
  void dispose() {
    _quantityController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      backgroundColor: const Color(0xFF101826),
      title: const Text(
        'Catat Penerimaan',
        style: TextStyle(color: Colors.white),
      ),
      content: Form(
        key: _formKey,
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text(
              '${widget.item.itemName}\n'
              'Jumlah diajukan: ${widget.item.quantityRequested}',
              style: const TextStyle(color: Colors.white),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _quantityController,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: Colors.white),
              decoration: const InputDecoration(
                labelText: 'Jumlah diterima',
                labelStyle: TextStyle(color: Color(0xFF94A3B8)),
                border: OutlineInputBorder(),
              ),
              validator: (value) {
                final qty = int.tryParse(value?.trim() ?? '');

                if (qty == null || qty < 1) {
                  return 'Masukkan jumlah lebih dari 0.';
                }

                if (qty > widget.item.quantityRequested) {
                  return 'Melebihi jumlah pengajuan.';
                }

                return null;
              },
            ),
          ],
        ),
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Text('Batal'),
        ),
        TextButton(
          onPressed: () {
            if (_formKey.currentState!.validate()) {
              Navigator.pop(
                context,
                int.parse(_quantityController.text.trim()),
              );
            }
          },
          child: const Text(
            'Simpan',
            style: TextStyle(color: Color(0xFF10B981)),
          ),
        ),
      ],
    );
  }
}

class _OcrConfirmationDialog extends StatefulWidget {
  final Map<String, dynamic> invoice;
  final Map<String, dynamic> rag;

  const _OcrConfirmationDialog({
    required this.invoice,
    required this.rag,
  });

  @override
  State<_OcrConfirmationDialog> createState() =>
      _OcrConfirmationDialogState();
}

class _OcrConfirmationDialogState
    extends State<_OcrConfirmationDialog> {
  late final TextEditingController _supplierController;
  late final TextEditingController _invoiceController;
  late final TextEditingController _dateController;

  final List<Map<String, dynamic>> _items = [];

  bool _saving = false;
  String? _error;

  @override
  void initState() {
    super.initState();

    _supplierController = TextEditingController(
      text: widget.invoice['supplier']?.toString() ?? '',
    );

    _invoiceController = TextEditingController(
      text: widget.invoice['invoice_number']?.toString() ?? '',
    );

    _dateController = TextEditingController(
      text: _formatDate(widget.invoice['date']?.toString() ?? ''),
    );

    for (final status in [
      'matched',
      'suggested',
      'unmatched',
    ]) {
      final entries = widget.rag['${status}_items'] as List? ?? [];

      for (final raw in entries) {
        final entry = Map<String, dynamic>.from(raw);
        final invoiceItem = Map<String, dynamic>.from(
          entry['invoice_item'] ?? {},
        );

        final sparepart = Map<String, dynamic>.from(
          entry['sparepart'] ?? {},
        );

        _items.add({
          'invoice_item': invoiceItem,
          'status': status,
          'selected': status == 'matched' ? sparepart : null,
          'candidates': entry['candidates'] ?? [],
        });
      }
    }
  }

  String _formatDate(String value) {
    final parsed = DateTime.tryParse(value);
    if (parsed != null) {
      return '${parsed.year.toString().padLeft(4, '0')}-'
          '${parsed.month.toString().padLeft(2, '0')}-'
          '${parsed.day.toString().padLeft(2, '0')}';
    }

    const months = {
      'januari': 1,
      'februari': 2,
      'maret': 3,
      'april': 4,
      'mei': 5,
      'juni': 6,
      'juli': 7,
      'agustus': 8,
      'september': 9,
      'oktober': 10,
      'november': 11,
      'desember': 12,
    };

    final parts = value.trim().toLowerCase().split(RegExp(r'\s+'));

    if (parts.length == 3) {
      final day = int.tryParse(parts[0]);
      final month = months[parts[1]];
      final year = int.tryParse(parts[2]);

      if (day != null && month != null && year != null) {
        return '$year-${month.toString().padLeft(2, '0')}-'
            '${day.toString().padLeft(2, '0')}';
      }
    }

    return '';
  }

  @override
  void dispose() {
    _supplierController.dispose();
    _invoiceController.dispose();
    _dateController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (_saving) return;

    final supplier = _supplierController.text.trim();
    final invoiceNumber = _invoiceController.text.trim();
    final date = _dateController.text.trim();

    if (supplier.isEmpty || invoiceNumber.isEmpty ||
        !RegExp(r'^\d{4}-\d{2}-\d{2}$').hasMatch(date) ||
        DateTime.tryParse(date) == null) {
      setState(() {
        _error = 'Periksa supplier, nomor invoice, dan tanggal '
            '(format YYYY-MM-DD).';
      });
      return;
    }

    if (_items.isEmpty) {
      setState(() {
        _error = 'Tidak ada barang hasil OCR.';
      });
      return;
    }

    final payload = <Map<String, dynamic>>[];
    final usedIds = <int>{};

    for (final item in _items) {
      final selected = item['selected'];
      final invoiceItem = Map<String, dynamic>.from(
        item['invoice_item'],
      );

      if (selected is! Map) {
        setState(() {
          _error = 'Semua sparepart harus dicocokkan terlebih dahulu.';
        });
        return;
      }

      final id = int.tryParse(selected['id']?.toString() ?? '');
      final quantity = int.tryParse(
        invoiceItem['quantity']?.toString() ?? '',
      );

      if (id == null || quantity == null || quantity <= 0) {
        setState(() {
          _error = 'ID sparepart atau jumlah barang tidak valid.';
        });
        return;
      }

      if (!usedIds.add(id)) {
        setState(() {
          _error = 'Ada sparepart yang dipilih lebih dari sekali.';
        });
        return;
      }

      payload.add({
        'sparepart_id': id,
        'quantity_requested': quantity,
        'unit_price': invoiceItem['unit_price'],
      });
    }

    setState(() {
      _saving = true;
      _error = null;
    });

    try {
      await ApiService.createIncomingRequestFromOcr(
        supplierName: supplier,
        invoiceNumber: invoiceNumber,
        invoiceDate: date,
        items: payload,
      );

      if (!mounted) return;

      Navigator.of(context).pop(true);
      } catch (e) {
      if (!mounted) return;

      final message = e.toString().replaceFirst(
        'Exception: ',
        '',
      );

      setState(() {
        _saving = false;
        _error = 'Gagal menyimpan pengajuan: $message';
      });

      await showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          backgroundColor: const Color(0xFF101826),
          title: const Text(
            'Pengajuan Gagal',
            style: TextStyle(color: Colors.white),
          ),
          content: Text(
            message,
            style: const TextStyle(
              color: Color(0xFFCBD5E1),
            ),
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.of(ctx).pop(),
              child: const Text(
                'Mengerti',
                style: TextStyle(
                  color: Color(0xFFEF4444),
                ),
              ),
            ),
          ],
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      title: const Text('Konfirmasi Pengajuan'),
      content: SizedBox(
        width: 450,
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              TextField(
                controller: _invoiceController,
                decoration: const InputDecoration(
                  labelText: 'Nomor Invoice',
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _supplierController,
                decoration: const InputDecoration(
                  labelText: 'Supplier (Hasil OCR)',
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _dateController,
                decoration: const InputDecoration(
                  labelText: 'Tanggal Invoice',
                  hintText: 'YYYY-MM-DD',
                ),
              ),
              const SizedBox(height: 20),
              const Text(
                'Detail Sparepart',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  fontSize: 16,
                ),
              ),
              const Divider(),
              ..._items.map(_buildItem),
              if (_error != null) ...[
                const SizedBox(height: 12),
                Text(
                  _error!,
                  style: const TextStyle(color: Colors.red),
                ),
              ],
            ],
          ),
        ),
      ),
      actions: [
        TextButton(
          onPressed: _saving
              ? null
              : () => Navigator.of(context).pop(false),
          child: const Text('Batal'),
        ),
        ElevatedButton(
          onPressed: _saving ? null : _submit,
          child: Text(
            _saving ? 'Menyimpan...' : 'Konfirmasi Pengajuan',
          ),
        ),
      ],
    );
  }

  Widget _buildItem(Map<String, dynamic> item) {
    final invoiceItem = Map<String, dynamic>.from(
      item['invoice_item'],
    );

    final status = item['status'].toString();
    final selected = item['selected'];

    final candidates = item['candidates'] as List? ?? [];

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            invoiceItem['name']?.toString() ?? '-',
            style: const TextStyle(fontWeight: FontWeight.bold),
          ),
          Text('Kode: ${invoiceItem['code'] ?? '-'}'),
          Text('Jumlah: ${invoiceItem['quantity'] ?? '-'}'),
          Text('Harga satuan: ${invoiceItem['unit_price'] ?? '-'}'),
          Text(
            'Status: ${status.toUpperCase()}',
            style: TextStyle(
              color: status == 'matched'
                  ? Colors.green
                  : Colors.orange,
              fontWeight: FontWeight.bold,
            ),
          ),
          if (selected is Map)
            Text('Database: ${selected['name']}'),
          if (status == 'suggested' && candidates.isNotEmpty)
            DropdownButtonFormField<int>(
              decoration: const InputDecoration(
                labelText: 'Pilih rekomendasi sparepart',
              ),
              items: candidates.map((raw) {
                final candidate = Map<String, dynamic>.from(raw);
                final sparepart = Map<String, dynamic>.from(
                  candidate['sparepart'] ?? {},
                );

                final id = int.tryParse(
                  sparepart['id']?.toString() ?? '',
                );

                return DropdownMenuItem<int>(
                  value: id,
                  child: Text(
                    '${sparepart['name']} '
                    '(${candidate['similarity']}%)',
                    overflow: TextOverflow.ellipsis,
                  ),
                );
              }).toList(),
              onChanged: _saving
                  ? null
                  : (id) {
                      setState(() {
                        for (final raw in candidates) {
                          final candidate =
                              Map<String, dynamic>.from(raw);
                          final sparepart =
                              Map<String, dynamic>.from(
                            candidate['sparepart'] ?? {},
                          );

                          if (sparepart['id'] == id) {
                            item['selected'] = sparepart;
                            break;
                          }
                        }
                      });
                    },
            ),
          if (status == 'unmatched')
            const Text(
              'Sparepart belum cocok dengan database.',
              style: TextStyle(color: Colors.red),
            ),
          const Divider(),
        ],
      ),
    );
  }
}
