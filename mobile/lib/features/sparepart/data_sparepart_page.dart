import 'package:flutter/material.dart';
import '../../services/api.service.dart';

class _SparepartItem {
  final String code;
  final String name;
  final String category;
  final int stock;
  final int minimum;
  final String updatedAt;
  final DateTime? updatedAtRaw;
  final String status; // 'Aman' atau 'Minimum'

  const _SparepartItem({
    required this.code,
    required this.name,
    required this.category,
    required this.stock,
    required this.minimum,
    required this.updatedAt,
    required this.updatedAtRaw,
    required this.status,
  });
}

class DataSparepartPage extends StatefulWidget {
  const DataSparepartPage({super.key});

  @override
  State<DataSparepartPage> createState() => _DataSparepartPageState();
}

class _DataSparepartPageState extends State<DataSparepartPage> {
  static const Color _bgCanvas = Color(0xFF090E1A);
  static const Color _bgSurface = Color(0xFF0A1220);
  static const Color _bgCard = Color(0xFF101826);
  static const Color _border = Color(0xFF1E293B);
  static const Color _accent = Color(0xFFD9232E);
  static const Color _accentSoft = Color(0xFFD91E2A);

  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _selectedCategory = 'Semua';
  String _orderFilter = 'Terbaru';
  String _qtyFilter = 'Semua Jumlah';
  String _statusFilter = 'Semua Status';
  int _currentPage = 1;
  static const int _pageSize = 6;

  List<_SparepartItem> _items = [];
  bool _isLoading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadSpareparts();
  }

  Future<void> _loadSpareparts() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final data = await ApiService.getSpareparts();

      final items = data.map((sparepart) {
        final category = sparepart['category'];
        final inventories = sparepart['inventories'];

        int stock = 0;
        int minimum = 0;

        if (inventories is List) {
          for (final inventory in inventories) {
            if (inventory is Map) {
              stock += int.tryParse(inventory['quantity']?.toString() ?? '') ?? 0;
              minimum +=
                  int.tryParse(inventory['minimum_stock']?.toString() ?? '') ?? 0;
            }
          }
        }

        final parsedDate = DateTime.tryParse(
          sparepart['updated_at']?.toString() ?? '',
        );

        final categoryName = category is Map
            ? (category['name']?.toString().trim().isNotEmpty == true
                ? category['name'].toString().trim()
                : '-')
            : '-';

        return _SparepartItem(
          code: sparepart['part_number']?.toString() ?? '-',
          name: sparepart['name']?.toString() ?? '-',
          category: categoryName,
          stock: stock,
          minimum: minimum,
          updatedAtRaw: parsedDate,
          updatedAt: parsedDate == null
              ? '-'
              : '${parsedDate.day}/${parsedDate.month}/${parsedDate.year}',
          status: stock <= minimum ? 'Minimum' : 'Aman',
        );
      }).toList();

      if (!mounted) return;
      setState(() {
        _items = items;
        _isLoading = false;
        _currentPage = 1;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _error = e.toString();
      });
    }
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

  List<String> get _categories {
    final set = <String>{'Semua'};
    for (final item in _items) {
      if (item.category != '-') set.add(item.category);
    }
    return set.toList();
  }

  List<_SparepartItem> get _filteredItems {
    final q = _searchQuery.trim().toLowerCase();
    final list = _items.where((item) {
      final matchQuery = q.isEmpty ||
          item.code.toLowerCase().contains(q) ||
          item.name.toLowerCase().contains(q) ||
          item.category.toLowerCase().contains(q);

      final matchCategory =
          _selectedCategory == 'Semua' || item.category == _selectedCategory;

      final matchQty = _qtyFilter == 'Semua Jumlah' ||
          (_qtyFilter == '> 1000' && item.stock > 1000) ||
          (_qtyFilter == '< 1000' && item.stock < 1000);

      final matchStatus =
          _statusFilter == 'Semua Status' || item.status == _statusFilter;

      return matchQuery && matchCategory && matchQty && matchStatus;
    }).toList();

    if (_orderFilter == 'Lama') {
      return list.reversed.toList();
    }
    return list;
  }

  bool get _hasActiveFilters =>
      _searchQuery.trim().isNotEmpty ||
      _selectedCategory != 'Semua' ||
      _qtyFilter != 'Semua Jumlah' ||
      _statusFilter != 'Semua Status' ||
      _orderFilter != 'Terbaru';

  void _resetFilters() {
    _searchController.clear();
    setState(() {
      _searchQuery = '';
      _selectedCategory = 'Semua';
      _qtyFilter = 'Semua Jumlah';
      _statusFilter = 'Semua Status';
      _orderFilter = 'Terbaru';
      _currentPage = 1;
    });
  }

  void _onDrawerTap(String menu) {
    Navigator.pop(context);
    if (menu == 'Data Sparepart') return;

    final routeMap = <String, String>{
      'Dashboard': '/dashboard',
      'Barang Masuk': '/barang-masuk',
      'Barang Keluar': '/barang-keluar',
    };

    final target = routeMap[menu];
    if (target != null) {
      Navigator.pushReplacementNamed(context, target);
      return;
    }

    ScaffoldMessenger.of(context).hideCurrentSnackBar();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        backgroundColor: _bgCard,
        content: Text('Menu "$menu" belum diaktifkan.'),
      ),
    );
  }

  void _showItemSheet(String mode, _SparepartItem item) {
    final isMin = item.status == 'Minimum';
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: _bgCard,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(18)),
        side: BorderSide(color: _border),
      ),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.fromLTRB(20, 14, 20, 24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: Container(
                width: 40,
                height: 4,
                margin: const EdgeInsets.only(bottom: 14),
                decoration: BoxDecoration(
                  color: _border,
                  borderRadius: BorderRadius.circular(99),
                ),
              ),
            ),
            Row(
              children: [
                Expanded(
                  child: Text(
                    '$mode • ${item.code}',
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                _statusBadge(item.status, isMin),
              ],
            ),
            const SizedBox(height: 6),
            Text(
              item.name,
              style: const TextStyle(color: Color(0xFFCBD5E1), fontSize: 14),
            ),
            const SizedBox(height: 16),
            _detailRow('Kategori', item.category),
            _detailRow('Stok Saat Ini', '${_formatNumber(item.stock)} unit'),
            _detailRow('Minimum Stok', '${_formatNumber(item.minimum)} unit'),
            _detailRow('Update Terakhir', item.updatedAt),
            const SizedBox(height: 18),
            SizedBox(
              width: double.infinity,
              child: FilledButton(
                style: FilledButton.styleFrom(
                  backgroundColor: _accent,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                ),
                onPressed: () => Navigator.pop(ctx),
                child: const Text('Tutup'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _detailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 5),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 13)),
          Text(
            value,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 13,
              fontWeight: FontWeight.w600,
            ),
          ),
        ],
      ),
    );
  }

  void _openFilterSheet() {
    String tempOrder = _orderFilter;
    String tempQty = _qtyFilter;
    String tempStatus = _statusFilter;

    showModalBottomSheet<void>(
      context: context,
      backgroundColor: _bgCard,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(18)),
        side: BorderSide(color: _border),
      ),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheetState) => Padding(
          padding: const EdgeInsets.fromLTRB(20, 14, 20, 24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Filter Katalog Sparepart',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 16,
                  fontWeight: FontWeight.w700,
                ),
              ),
              const SizedBox(height: 14),
              _sheetDropdown(
                label: 'Urutan',
                value: tempOrder,
                options: const ['Terbaru', 'Lama'],
                onChanged: (v) => setSheetState(() => tempOrder = v!),
              ),
              const SizedBox(height: 12),
              _sheetDropdown(
                label: 'Jumlah Stok',
                value: tempQty,
                options: const ['Semua Jumlah', '> 1000', '< 1000'],
                onChanged: (v) => setSheetState(() => tempQty = v!),
              ),
              const SizedBox(height: 12),
              _sheetDropdown(
                label: 'Status Stok',
                value: tempStatus,
                options: const ['Semua Status', 'Aman', 'Minimum'],
                onChanged: (v) => setSheetState(() => tempStatus = v!),
              ),
              const SizedBox(height: 18),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton(
                      style: OutlinedButton.styleFrom(
                        side: const BorderSide(color: _border),
                        foregroundColor: const Color(0xFFCBD5E1),
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      onPressed: () {
                        _resetFilters();
                        Navigator.pop(ctx);
                      },
                      child: const Text('Reset'),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: FilledButton(
                      style: FilledButton.styleFrom(
                        backgroundColor: _accent,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      onPressed: () {
                        setState(() {
                          _orderFilter = tempOrder;
                          _qtyFilter = tempQty;
                          _statusFilter = tempStatus;
                          _currentPage = 1;
                        });
                        Navigator.pop(ctx);
                      },
                      child: const Text('Terapkan'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _sheetDropdown({
    required String label,
    required String value,
    required List<String> options,
    required ValueChanged<String?> onChanged,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12)),
        const SizedBox(height: 6),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 12),
          decoration: BoxDecoration(
            color: _bgSurface,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: _border),
          ),
          child: DropdownButtonHideUnderline(
            child: DropdownButton<String>(
              value: value,
              isExpanded: true,
              dropdownColor: _bgCard,
              style: const TextStyle(color: Colors.white, fontSize: 13),
              items: options
                  .map((o) => DropdownMenuItem(value: o, child: Text(o)))
                  .toList(),
              onChanged: onChanged,
            ),
          ),
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(
        backgroundColor: _bgCanvas,
        body: Center(child: CircularProgressIndicator(color: _accent)),
      );
    }

    if (_error != null) {
      return Scaffold(
        backgroundColor: _bgCanvas,
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Icon(Icons.cloud_off_rounded, color: _accent, size: 42),
                const SizedBox(height: 12),
                const Text(
                  'Gagal mengambil data sparepart',
                  style: TextStyle(color: Colors.white, fontWeight: FontWeight.w700),
                ),
                const SizedBox(height: 6),
                Text(
                  _error!,
                  textAlign: TextAlign.center,
                  style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
                ),
                const SizedBox(height: 16),
                FilledButton(
                  style: FilledButton.styleFrom(backgroundColor: _accent),
                  onPressed: _loadSpareparts,
                  child: const Text('Coba Lagi'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final safeCount = _items.where((e) => e.status == 'Aman').length;
    final minCount = _items.where((e) => e.status == 'Minimum').length;
    final filtered = _filteredItems;
    final totalPages = (filtered.length / _pageSize).ceil().clamp(1, 999);
    final safePage = _currentPage.clamp(1, totalPages);
    final startIdx = (safePage - 1) * _pageSize;
    final pagedItems = filtered.skip(startIdx).take(_pageSize).toList();

    return Scaffold(
      backgroundColor: _bgCanvas,
      drawer: _buildNavigationDrawer(),
      appBar: AppBar(
        backgroundColor: _bgSurface,
        foregroundColor: Colors.white,
        elevation: 0,
        title: const Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Data Sparepart',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700),
            ),
            Text(
              'TVS Sparepart Inventory',
              style: TextStyle(fontSize: 11, color: Color(0xFF94A3B8)),
            ),
          ],
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.tune_rounded),
            tooltip: 'Filter',
            onPressed: _openFilterSheet,
          ),
          IconButton(
            icon: const Icon(Icons.notifications_none_rounded),
            tooltip: 'Notifikasi stok',
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  backgroundColor: _bgCard,
                  content: Text(
                    minCount == 0
                        ? 'Tidak ada notifikasi stok minimum.'
                        : '$minCount sparepart mencapai stok minimum.',
                  ),
                ),
              );
            },
          ),
        ],
      ),
      body: RefreshIndicator(
        color: _accent,
        backgroundColor: _bgCard,
        onRefresh: _loadSpareparts,
        child: ListView(
          padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
          children: [
            _buildBentoSummary(
              total: _items.length,
              safe: safeCount,
              minimum: minCount,
            ),
            const SizedBox(height: 14),
            _buildSearchField(),
            const SizedBox(height: 10),
            _buildCategoryChips(),
            if (_hasActiveFilters) ...[
              const SizedBox(height: 10),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    '${filtered.length} item cocok dengan filter',
                    style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
                  ),
                  TextButton(
                    onPressed: _resetFilters,
                    child: const Text(
                      'Reset filter',
                      style: TextStyle(color: _accent, fontSize: 12),
                    ),
                  ),
                ],
              ),
            ],
            const SizedBox(height: 12),
            if (pagedItems.isEmpty)
              Container(
                padding: const EdgeInsets.all(28),
                decoration: BoxDecoration(
                  color: _bgCard,
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(color: _border),
                ),
                child: const Center(
                  child: Text(
                    'Data sparepart tidak ditemukan.',
                    style: TextStyle(color: Color(0xFF94A3B8)),
                  ),
                ),
              )
            else
              ...pagedItems.map(_buildCatalogCard),
            const SizedBox(height: 14),
            _buildPaginationFooter(
              filteredCount: filtered.length,
              pagedCount: pagedItems.length,
              startIdx: startIdx,
              safePage: safePage,
              totalPages: totalPages,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBentoSummary({
    required int total,
    required int safe,
    required int minimum,
  }) {
    return Column(
      children: [
        Container(
          width: double.infinity,
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            gradient: const LinearGradient(
              colors: [Color(0xFF191220), _bgCard],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: _accent.withValues(alpha: 0.45)),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'TOTAL KATALOG SPAREPART',
                    style: TextStyle(
                      color: Color(0xFF94A3B8),
                      fontSize: 11,
                      letterSpacing: 0.6,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    _formatNumber(total),
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 28,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                ],
              ),
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: _accent.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: const Icon(Icons.inventory_2_rounded, color: _accent, size: 26),
              ),
            ],
          ),
        ),
        const SizedBox(height: 10),
        Row(
          children: [
            Expanded(
              child: _bentoMiniCard(
                label: 'Stok Aman',
                value: _formatNumber(safe),
                color: const Color(0xFF10B981),
                active: _statusFilter == 'Aman',
                onTap: () => setState(() {
                  _statusFilter = _statusFilter == 'Aman' ? 'Semua Status' : 'Aman';
                  _currentPage = 1;
                }),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: _bentoMiniCard(
                label: 'Stok Minimum',
                value: _formatNumber(minimum),
                color: _accentSoft,
                active: _statusFilter == 'Minimum',
                onTap: () => setState(() {
                  _statusFilter =
                      _statusFilter == 'Minimum' ? 'Semua Status' : 'Minimum';
                  _currentPage = 1;
                }),
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _bentoMiniCard({
    required String label,
    required String value,
    required Color color,
    required bool active,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: _bgCard,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: active ? color : _border),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                CircleAvatar(radius: 4, backgroundColor: color),
                const SizedBox(width: 6),
                Text(
                  label,
                  style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Text(
              value,
              style: TextStyle(
                color: color,
                fontSize: 22,
                fontWeight: FontWeight.w800,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSearchField() {
    return TextField(
      controller: _searchController,
      onChanged: (v) => setState(() {
        _searchQuery = v;
        _currentPage = 1;
      }),
      style: const TextStyle(color: Colors.white, fontSize: 13),
      decoration: InputDecoration(
        hintText: 'Cari kode, nama barang, atau kategori...',
        hintStyle: const TextStyle(color: Color(0xFF64748B), fontSize: 12),
        prefixIcon: const Icon(Icons.search, color: Color(0xFF64748B), size: 20),
        suffixIcon: _searchQuery.isEmpty
            ? null
            : IconButton(
                icon: const Icon(Icons.close, color: Color(0xFF94A3B8), size: 18),
                onPressed: () {
                  _searchController.clear();
                  setState(() {
                    _searchQuery = '';
                    _currentPage = 1;
                  });
                },
              ),
        filled: true,
        fillColor: _bgCard,
        contentPadding: const EdgeInsets.symmetric(vertical: 12),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: _border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: _accent),
        ),
      ),
    );
  }

  Widget _buildCategoryChips() {
    final categories = _categories;
    return SizedBox(
      height: 36,
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        itemCount: categories.length,
        separatorBuilder: (_, __) => const SizedBox(width: 8),
        itemBuilder: (ctx, i) {
          final cat = categories[i];
          final selected = cat == _selectedCategory;
          return ChoiceChip(
            label: Text(cat),
            selected: selected,
            selectedColor: _accent,
            backgroundColor: _bgCard,
            side: BorderSide(color: selected ? _accent : _border),
            labelStyle: TextStyle(
              color: selected ? Colors.white : const Color(0xFFCBD5E1),
              fontSize: 12,
              fontWeight: selected ? FontWeight.w600 : FontWeight.normal,
            ),
            onSelected: (_) => setState(() {
              _selectedCategory = cat;
              _currentPage = 1;
            }),
          );
        },
      ),
    );
  }

  Widget _buildCatalogCard(_SparepartItem item) {
    final isMin = item.status == 'Minimum';
    final double ratio = item.minimum <= 0
        ? 1.0
        : (item.stock / (item.minimum * 2)).clamp(0.0, 1.0);

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: _bgCard,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(
          color: isMin ? _accentSoft.withValues(alpha: 0.45) : _border,
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Text(
                item.code,
                style: const TextStyle(
                  color: _accent,
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                ),
              ),
              const SizedBox(width: 8),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                decoration: BoxDecoration(
                  color: _bgSurface,
                  borderRadius: BorderRadius.circular(6),
                  border: Border.all(color: _border),
                ),
                child: Text(
                  item.category,
                  style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 11),
                ),
              ),
              const Spacer(),
              _statusBadge(item.status, isMin),
            ],
          ),
          const SizedBox(height: 8),
          Text(
            item.name,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 15,
              fontWeight: FontWeight.w700,
            ),
          ),
          const SizedBox(height: 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                'Stok: ${_formatNumber(item.stock)}',
                style: const TextStyle(
                  color: Colors.white,
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                ),
              ),
              Text(
                'Update ${item.updatedAt}',
                style: const TextStyle(color: Color(0xFF64748B), fontSize: 11),
              ),
            ],
          ),
          const SizedBox(height: 6),
          ClipRRect(
            borderRadius: BorderRadius.circular(99),
            child: LinearProgressIndicator(
              value: ratio,
              minHeight: 5,
              backgroundColor: _bgSurface,
              valueColor: AlwaysStoppedAnimation<Color>(
                isMin ? _accentSoft : const Color(0xFF10B981),
              ),
            ),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: _cardActionBtn(
                  icon: Icons.info_outline_rounded,
                  label: 'Detail',
                  onTap: () => _showItemSheet('Detail', item),
                ),
              ),
              const SizedBox(width: 8),
              Expanded(
                child: _cardActionBtn(
                  icon: Icons.history_rounded,
                  label: 'Riwayat',
                  onTap: () => _showItemSheet('Riwayat Stok', item),
                ),
              ),
              const SizedBox(width: 8),
              Expanded(
                child: _cardActionBtn(
                  icon: Icons.swap_horiz_rounded,
                  label: 'Mutasi',
                  color: _accentSoft,
                  onTap: () => _showItemSheet('Keluar / Mutasi', item),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _statusBadge(String status, bool isMin) {
    final color = isMin ? _accentSoft : const Color(0xFF10B981);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.16),
        borderRadius: BorderRadius.circular(99),
      ),
      child: Text(
        status,
        style: TextStyle(color: color, fontSize: 11, fontWeight: FontWeight.w700),
      ),
    );
  }

  Widget _cardActionBtn({
    required IconData icon,
    required String label,
    Color color = const Color(0xFFCBD5E1),
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 8),
        decoration: BoxDecoration(
          color: _bgSurface,
          borderRadius: BorderRadius.circular(8),
          border: Border.all(color: _border),
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, size: 15, color: color),
            const SizedBox(width: 5),
            Text(label, style: TextStyle(color: color, fontSize: 12)),
          ],
        ),
      ),
    );
  }

  Widget _buildPaginationFooter({
    required int filteredCount,
    required int pagedCount,
    required int startIdx,
    required int safePage,
    required int totalPages,
  }) {
    final from = filteredCount == 0 ? 0 : startIdx + 1;
    final to = startIdx + pagedCount;
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          '$from–$to dari $filteredCount item',
          style: const TextStyle(color: Color(0xFF64748B), fontSize: 12),
        ),
        Row(
          children: [
            IconButton.filledTonal(
              style: IconButton.styleFrom(backgroundColor: _bgCard),
              onPressed:
                  safePage <= 1 ? null : () => setState(() => _currentPage = safePage - 1),
              icon: const Icon(Icons.chevron_left, size: 18),
            ),
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 10),
              child: Text(
                '$safePage / $totalPages',
                style: const TextStyle(color: Colors.white, fontSize: 12),
              ),
            ),
            IconButton.filledTonal(
              style: IconButton.styleFrom(backgroundColor: _bgCard),
              onPressed: safePage >= totalPages
                  ? null
                  : () => setState(() => _currentPage = safePage + 1),
              icon: const Icon(Icons.chevron_right, size: 18),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildNavigationDrawer() {
    return Drawer(
      backgroundColor: _bgSurface,
      child: SafeArea(
        child: ListView(
          padding: const EdgeInsets.symmetric(vertical: 12),
          children: [
            const Padding(
              padding: EdgeInsets.fromLTRB(16, 8, 16, 14),
              child: Text(
                'TVS SPAREPART SYSTEM',
                style: TextStyle(
                  color: Colors.white,
                  fontWeight: FontWeight.w800,
                  letterSpacing: 0.6,
                ),
              ),
            ),
            _drawerTile(Icons.grid_view_rounded, 'Dashboard', false),
            _drawerTile(Icons.inventory_2_outlined, 'Data Sparepart', true),
            _drawerTile(Icons.move_to_inbox_outlined, 'Barang Masuk', false),
            _drawerTile(Icons.shopping_cart_outlined, 'Barang Keluar', false),
            const Divider(color: _border, height: 24),
            ListTile(
              leading: const Icon(Icons.logout, color: _accentSoft, size: 20),
              title: const Text('Logout', style: TextStyle(color: _accentSoft)),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushReplacementNamed(context, '/');
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _drawerTile(IconData icon, String title, bool selected) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 2),
      child: ListTile(
        selected: selected,
        selectedTileColor: _accent,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        leading: Icon(icon, color: selected ? Colors.white : const Color(0xFF94A3B8)),
        title: Text(
          title,
          style: TextStyle(
            color: selected ? Colors.white : const Color(0xFFCBD5E1),
            fontWeight: selected ? FontWeight.w600 : FontWeight.normal,
          ),
        ),
        onTap: () => _onDrawerTap(title),
      ),
    );
  }
}