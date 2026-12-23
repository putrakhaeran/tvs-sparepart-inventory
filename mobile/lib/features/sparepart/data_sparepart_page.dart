import 'package:flutter/material.dart';
import '../../services/api.service.dart';

class _SparepartItem {
  final String code;
  final String name;
  final String category;
  final int stock;
  final String updatedAt;
  final String status; // 'Aman' atau 'Minimum'

  const _SparepartItem({
    required this.code,
    required this.name,
    required this.category,
    required this.stock,
    required this.updatedAt,
    required this.status,
  });
}

class DataSparepartPage extends StatefulWidget {
  const DataSparepartPage({super.key});

  @override
  State<DataSparepartPage> createState() => _DataSparepartPageState();
}

class _DataSparepartPageState extends State<DataSparepartPage> {
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _statusFilter = 'Terbaru';
  String _qtyFilter = 'Semua Jumlah';
  String _sortFilter = 'Semua Status';
  int _currentPage = 1;
  static const int _pageSize = 3;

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
            stock += int.tryParse(
              inventory['quantity']?.toString() ?? '',
            ) ?? 0;

            minimum += int.tryParse(
              inventory['minimum_stock']?.toString() ?? '',
            ) ?? 0;
          }
        }
      }

      final updatedAt = DateTime.tryParse(
        sparepart['updated_at']?.toString() ?? '',
      );

      return _SparepartItem(
        code: sparepart['part_number']?.toString() ?? '-',
        name: sparepart['name']?.toString() ?? '-',
        category: category is Map
            ? category['name']?.toString() ?? '-'
            : '-',
        stock: stock,
        updatedAt: updatedAt == null
            ? '-'
            : '${updatedAt.day}/${updatedAt.month}/${updatedAt.year}',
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

  List<_SparepartItem> get _filteredItems {
    final q = _searchQuery.trim().toLowerCase();
    final list = _items.where((item) {
      final matchQuery = q.isEmpty ||
          item.code.toLowerCase().contains(q) ||
          item.name.toLowerCase().contains(q) ||
          item.category.toLowerCase().contains(q);

      final matchQty = _qtyFilter == 'Semua Jumlah' ||
          (_qtyFilter == '> 1000' && item.stock > 1000) ||
          (_qtyFilter == '< 1000' && item.stock < 1000);

      final matchStatus =
          _sortFilter == 'Semua Status' || item.status == _sortFilter;

      return matchQuery && matchQty && matchStatus;
    }).toList();

    if (_statusFilter == 'Lama') {
      return list.reversed.toList();
    }
    return list;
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

  void _showItemDialog(String action, _SparepartItem item) {
    showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF101826),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: Color(0xFF1E293B)),
        ),
        title: Text(
          '$action • ${item.code}',
          style: const TextStyle(color: Colors.white, fontSize: 16),
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              item.name,
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              'Kategori: ${item.category.replaceAll('\n', ' ')}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Stok saat ini: ${_formatNumber(item.stock)}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Update terakhir: ${item.updatedAt}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
          ],
        ),
        actions: [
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
    if (_isLoading) {
      return const Scaffold(
        backgroundColor: Color(0xFF090E1A),
        body: Center(
          child: CircularProgressIndicator(),
        ),
      );
    }

    if (_error != null) {
      return Scaffold(
        backgroundColor: const Color(0xFF090E1A),
        body: Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Text(
                'Gagal mengambil data sparepart',
                style: const TextStyle(color: Colors.white),
              ),
              const SizedBox(height: 12),
              ElevatedButton(
                onPressed: _loadSpareparts,
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }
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
          IconButton(
            icon: const Icon(Icons.refresh),
            tooltip: 'Muat ulang data',
            onPressed: _loadSpareparts,
          ),
          IconButton(
            icon: const Icon(Icons.notifications_none_rounded),
            tooltip: 'Notifikasi stok',
            onPressed: () {
              final totalMinimum = _items
                  .where((item) => item.status == 'Minimum')
                  .length;

              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  backgroundColor: const Color(0xFF101826),
                  content: Text(
                    totalMinimum == 0
                        ? 'Tidak ada notifikasi stok minimum.'
                        : '$totalMinimum sparepart mencapai stok minimum.',
                    style: const TextStyle(color: Colors.white),
                  ),
                ),
              );
            },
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
                  'Data Sparepart',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                  ),
                ),
                const SizedBox(height: 4),
                const Text(
                  'Kelola seluruh data barang pada sparepart TVS Motor',
                  style: TextStyle(
                    fontSize: 12,
                    color: Color(0xFF94A3B8),
                  ),
                ),
                const SizedBox(height: 20),

                // 3 Summary Cards
                _buildSummarySection(constraints.maxWidth),
                const SizedBox(height: 20),

                // Search & Filter Panel
                _buildFilterPanel(constraints.maxWidth),
                const SizedBox(height: 16),

                // Data Table & Pagination Card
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
              isSelected: true,
            ),
            _drawerSection('PERMINTAAN', topPadding: 18),
            _drawerItem(
              icon: Icons.move_to_inbox_outlined,
              title: 'Barang Masuk',
              isSelected: false,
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
              leading: const Icon(Icons.logout, color: Color(0xFFEF4444), size: 18),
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
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 2),
      child: Container(
        decoration: isSelected
            ? BoxDecoration(
                color: const Color(0xFFEF4444),
                borderRadius: BorderRadius.circular(8),
              )
            : null,
        child: ListTile(
          dense: true,
          leading: Icon(
            icon,
            color: isSelected ? Colors.white : const Color(0xFF94A3B8),
            size: 18,
          ),
          title: Text(
            title,
            style: TextStyle(
              color: isSelected ? Colors.white : const Color(0xFFCBD5E1),
              fontSize: 13,
              fontWeight: isSelected ? FontWeight.w600 : FontWeight.normal,
            ),
          ),
          onTap: () => _onDrawerTap(title),
        ),
      ),
    );
  }

  Widget _buildSummarySection(double totalWidth) {
    final isWide = totalWidth >= 900;
    final cards = [
      _buildSummaryCard(
        title: 'Total Sparepart',
        value: _formatNumber(_items.length),
        badgeColor: const Color(0xFF10B981),
        icon: Icons.shopping_bag_outlined,
        iconColor: const Color(0xFFEF4444),
        isBgWatermark: true,
      ),
      _buildSummaryCard(
        title: 'Stok Aman',
        value: _items.where((e) => e.status == 'Aman').length.toString(),
        icon: Icons.check_circle_outline,
        iconColor: const Color(0xFF10B981),
      ),
      _buildSummaryCard(
        title: 'Stok Minimum',
        value: _items.where((e) => e.status == 'Minimum').length.toString(),
        valueColor: const Color(0xFFEF4444),
        badgeText: 'Kritis',
        badgeColor: const Color(0xFFEF4444),
        icon: Icons.warning_amber_rounded,
        iconColor: const Color(0xFFEF4444),
      ),
    ];

    if (isWide) {
      return Row(
        children: [
          Expanded(child: cards[0]),
          const SizedBox(width: 16),
          Expanded(child: cards[1]),
          const SizedBox(width: 16),
          Expanded(child: cards[2]),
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
      ],
    );
  }

  Widget _buildSummaryCard({
    required String title,
    required String value,
    Color valueColor = Colors.white,
    String? badgeText,
    Color? badgeColor,
    required IconData icon,
    Color iconColor = Colors.white,
    bool isBgWatermark = false,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFF101826),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFF1E293B)),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(6),
                    decoration: BoxDecoration(
                      color: const Color(0xFF0C1322),
                      borderRadius: BorderRadius.circular(6),
                      border: Border.all(color: const Color(0xFF1E293B)),
                    ),
                    child: Icon(icon, size: 16, color: iconColor),
                  ),
                  if (badgeText != null) ...[
                    const SizedBox(width: 8),
                    Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 6, vertical: 2),
                      decoration: BoxDecoration(
                        color: badgeColor!.withValues(alpha: 0.16),
                        borderRadius: BorderRadius.circular(4),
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
                ],
              ),
              const SizedBox(height: 16),
              Text(
                title,
                style: const TextStyle(fontSize: 12, color: Color(0xFF64748B)),
              ),
              const SizedBox(height: 4),
              Text(
                value,
                style: TextStyle(
                  fontSize: 26,
                  fontWeight: FontWeight.bold,
                  color: valueColor,
                ),
              ),
            ],
          ),
          if (isBgWatermark)
            const Opacity(
              opacity: 0.05,
              child: Icon(Icons.assignment_outlined,
                  size: 64, color: Colors.white),
            ),
        ],
      ),
    );
  }

  Widget _buildFilterPanel(double totalWidth) {
    final isWide = totalWidth >= 900;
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
                    label: 'STATUS',
                    child: _buildDropdown(
                      value: _statusFilter,
                      items: const ['Terbaru', 'Lama'],
                      onChanged: (v) => setState(() {
                        _statusFilter = v!;
                        _currentPage = 1;
                      }),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 1,
                  child: _buildFilterGroup(
                    label: 'JUMLAH BARANG',
                    child: _buildDropdown(
                      value: _qtyFilter,
                      items: const ['Semua Jumlah', '> 1000', '< 1000'],
                      onChanged: (v) => setState(() {
                        _qtyFilter = v!;
                        _currentPage = 1;
                      }),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 1,
                  child: _buildFilterGroup(
                    label: 'URUTKAN',
                    child: _buildDropdown(
                      value: _sortFilter,
                      items: const ['Semua Status', 'Aman', 'Minimum'],
                      onChanged: (v) => setState(() {
                        _sortFilter = v!;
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
                        label: 'STATUS',
                        child: _buildDropdown(
                          value: _statusFilter,
                          items: const ['Terbaru', 'Lama'],
                          onChanged: (v) => setState(() {
                            _statusFilter = v!;
                            _currentPage = 1;
                          }),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: _buildFilterGroup(
                        label: 'JUMLAH BARANG',
                        child: _buildDropdown(
                          value: _qtyFilter,
                          items: const ['Semua Jumlah', '> 1000', '< 1000'],
                          onChanged: (v) => setState(() {
                            _qtyFilter = v!;
                            _currentPage = 1;
                          }),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: _buildFilterGroup(
                        label: 'URUTKAN',
                        child: _buildDropdown(
                          value: _sortFilter,
                          items: const ['Semua Status', 'Aman', 'Minimum'],
                          onChanged: (v) => setState(() {
                            _sortFilter = v!;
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
        hintText: 'Cari kode barang, nama barang, atau kategori...',
        hintStyle: const TextStyle(fontSize: 12, color: Color(0xFF64748B)),
        prefixIcon: const Icon(Icons.search, size: 18, color: Color(0xFF64748B)),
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
    required List<_SparepartItem> filtered,
    required List<_SparepartItem> pagedItems,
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
              width: 1000,
              child: Table(
                columnWidths: const {
                  0: FlexColumnWidth(1.2),
                  1: FlexColumnWidth(2.0),
                  2: FlexColumnWidth(2.2),
                  3: FlexColumnWidth(1.2),
                  4: FlexColumnWidth(1.6),
                  5: FlexColumnWidth(1.2),
                  6: FlexColumnWidth(1.4),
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
                      _tableHeaderCell('KATEGORI'),
                      _tableHeaderCell('STOK'),
                      _tableHeaderCell('UPDATE'),
                      _tableHeaderCell('STATUS'),
                      _tableHeaderCell('AKSI', alignment: Alignment.center),
                    ],
                  ),
                  if (pagedItems.isEmpty)
                    TableRow(
                      children: List.generate(
                        7,
                        (i) => Padding(
                          padding: const EdgeInsets.all(20),
                          child: i == 1
                              ? const Text(
                                  'Data sparepart tidak ditemukan.',
                                  style: TextStyle(color: Color(0xFF94A3B8)),
                                )
                              : const SizedBox.shrink(),
                        ),
                      ),
                    )
                  else
                    ...pagedItems.map((item) {
                      final isMin = item.status == 'Minimum';
                      return TableRow(
                        decoration: const BoxDecoration(
                          border: Border(
                            bottom: BorderSide(
                                color: Color(0xFF1E293B), width: 0.5),
                          ),
                        ),
                        children: [
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 16, vertical: 14),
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
                                horizontal: 16, vertical: 14),
                            child: Text(
                              item.name,
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 16, vertical: 14),
                            child: Text(
                              item.category,
                              style: const TextStyle(
                                fontSize: 12,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 16, vertical: 14),
                            child: Text(
                              _formatNumber(item.stock),
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 16, vertical: 14),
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
                                horizontal: 16, vertical: 14),
                            child: Align(
                              alignment: Alignment.centerLeft,
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 10, vertical: 4),
                                decoration: BoxDecoration(
                                  color: isMin
                                      ? const Color(0xFFEF4444)
                                          .withValues(alpha: 0.2)
                                      : const Color(0xFF10B981)
                                          .withValues(alpha: 0.2),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Text(
                                  item.status,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: isMin
                                        ? const Color(0xFFEF4444)
                                        : const Color(0xFF10B981),
                                  ),
                                ),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 8, vertical: 10),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                _tableActionButton(
                                  Icons.help_outline,
                                  onTap: () => _showItemDialog('Detail', item),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.calendar_today_outlined,
                                  onTap: () =>
                                      _showItemDialog('Riwayat Stok', item),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.logout_outlined,
                                  color: const Color(0xFFEF4444),
                                  onTap: () =>
                                      _showItemDialog('Keluar / Mutasi', item),
                                ),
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
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Menampilkan $fromItem–$toItem dari ${filtered.length} data sparepart',
                  style: const TextStyle(
                    fontSize: 12,
                    color: Color(0xFF64748B),
                  ),
                ),
                Row(
                  children: [
                    _pageButton(
                      '<',
                      disabled: safePage <= 1,
                      onTap: safePage <= 1
                          ? null
                          : () => setState(() => _currentPage = safePage - 1),
                    ),
                    const SizedBox(width: 4),
                    ...List.generate(totalPages, (index) {
                      final p = index + 1;
                      return Padding(
                        padding: const EdgeInsets.only(right: 4),
                        child: _pageButton(
                          '$p',
                          active: p == safePage,
                          onTap: () => setState(() => _currentPage = p),
                        ),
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

  Widget _tableHeaderCell(String text,
      {Alignment alignment = Alignment.centerLeft}) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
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
                : (disabled ? const Color(0xFF334155) : const Color(0xFF94A3B8)),
          ),
        ),
      ),
    );
  }
}