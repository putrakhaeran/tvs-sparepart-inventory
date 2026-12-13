import 'package:flutter/material.dart';

class _OutboundItem {
  final String code;
  final String date;
  final String sparepartName;
  final String departmentRequest;
  final String branch;
  final int qtyOut;
  final int finalStock;
  final String status; // 'Selesai', 'Menipis', 'Kritis'

  const _OutboundItem({
    required this.code,
    required this.date,
    required this.sparepartName,
    required this.departmentRequest,
    required this.branch,
    required this.qtyOut,
    required this.finalStock,
    required this.status,
  });
}

class BarangKeluarPage extends StatefulWidget {
  const BarangKeluarPage({super.key});

  @override
  State<BarangKeluarPage> createState() => _BarangKeluarPageState();
}

class _BarangKeluarPageState extends State<BarangKeluarPage> {
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _selectedDate = 'Semua Tanggal';
  String _selectedBranch = 'Semua Cabang';
  String _selectedStatus = 'Semua Status';
  int _currentPage = 1;
  static const int _pageSize = 3;

  final List<_OutboundItem> _items = [
    const _OutboundItem(
      code: 'BK-001',
      date: '15 Juni 2026',
      sparepartName: 'Kampas Rem Depan',
      departmentRequest: 'Dept. Service • REQ-DEP-101',
      branch: 'Cabang Bandung',
      qtyOut: 20,
      finalStock: 430,
      status: 'Selesai',
    ),
    const _OutboundItem(
      code: 'BK-002',
      date: '15 Juni 2026',
      sparepartName: 'Oli Mesin 10W-30',
      departmentRequest: 'Dept. Operasional • REQ-DEP-102',
      branch: 'Cabang Jakarta',
      qtyOut: 15,
      finalStock: 25,
      status: 'Menipis',
    ),
    const _OutboundItem(
      code: 'BK-003',
      date: '14 Juni 2026',
      sparepartName: 'Busi TVS Original',
      departmentRequest: 'Dept. Bengkel • REQ-DEP-103',
      branch: 'Cabang Bekasi',
      qtyOut: 10,
      finalStock: 8,
      status: 'Kritis',
    ),
    const _OutboundItem(
      code: 'BK-004',
      date: '14 Juni 2026',
      sparepartName: 'Filter Udara',
      departmentRequest: 'Dept. Distribusi • REQ-DEP-104',
      branch: 'Cabang Surabaya',
      qtyOut: 25,
      finalStock: 120,
      status: 'Selesai',
    ),
    const _OutboundItem(
      code: 'BK-005',
      date: '13 Juni 2026',
      sparepartName: 'Rantai Motor',
      departmentRequest: 'Dept. Service • REQ-DEP-105',
      branch: 'Cabang Cimahi',
      qtyOut: 12,
      finalStock: 18,
      status: 'Menipis',
    ),
  ];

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

  List<_OutboundItem> get _filteredItems {
    final q = _searchQuery.trim().toLowerCase();
    return _items.where((item) {
      final matchQuery = q.isEmpty ||
          item.code.toLowerCase().contains(q) ||
          item.sparepartName.toLowerCase().contains(q) ||
          item.departmentRequest.toLowerCase().contains(q) ||
          item.branch.toLowerCase().contains(q);

      final matchDate =
          _selectedDate == 'Semua Tanggal' || item.date == _selectedDate;

      final matchBranch =
          _selectedBranch == 'Semua Cabang' || item.branch == _selectedBranch;

      final matchStatus =
          _selectedStatus == 'Semua Status' || item.status == _selectedStatus;

      return matchQuery && matchDate && matchBranch && matchStatus;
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

  void _approveDeptRequest(int index) {
    final item = _items[index];
    setState(() {
      _items[index] = _OutboundItem(
        code: item.code,
        date: item.date,
        sparepartName: item.sparepartName,
        departmentRequest: '${item.departmentRequest.split('•').first.trim()} • Disetujui',
        branch: item.branch,
        qtyOut: item.qtyOut,
        finalStock: item.finalStock,
        status: 'Selesai',
      );
    });

    ScaffoldMessenger.of(context).hideCurrentSnackBar();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        backgroundColor: const Color(0xFF101826),
        content: Text(
          'Permintaan departemen untuk ${item.code} (${item.sparepartName}) disetujui.',
          style: const TextStyle(color: Colors.white),
        ),
        duration: const Duration(seconds: 2),
      ),
    );
  }

  void _showDetailDialog(_OutboundItem item) {
    showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF101826),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: Color(0xFF1E293B)),
        ),
        title: Text(
          'Detail Barang Keluar • ${item.code}',
          style: const TextStyle(color: Colors.white, fontSize: 16),
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              item.sparepartName,
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Permintaan Departemen: ${item.departmentRequest}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Cabang Tujuan: ${item.branch}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Jumlah Keluar: ${_formatNumber(item.qtyOut)}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Stok Akhir: ${_formatNumber(item.finalStock)}',
              style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12),
            ),
            Text(
              'Tanggal: ${item.date} • Status: ${item.status}',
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
                      content: Text('4 notifikasi transaksi keluar'),
                    ),
                  );
                },
              ),
              Positioned(
                top: 10,
                right: 10,
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 4, vertical: 1),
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
                  'Barang Keluar',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                  ),
                ),
                const SizedBox(height: 4),
                const Text(
                  'Catat dan kelola sparepart motor TVS yang keluar dari gudang ke cabang atau unit tujuan secara terstruktur dan real-time.',
                  style: TextStyle(
                    fontSize: 12,
                    color: Color(0xFF94A3B8),
                  ),
                ),
                const SizedBox(height: 20),

                // 4 Summary Cards
                _buildSummarySection(constraints.maxWidth),
                const SizedBox(height: 20),

                // Search & Filter Bar
                _buildFilterPanel(constraints.maxWidth),
                const SizedBox(height: 16),

                // Outbound Table with Permintaan Departemen column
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
              isSelected: false,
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
              isSelected: true,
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
    final cards = [
      _buildSummaryCard(
        title: 'Barang Keluar Hari Ini',
        value: '0',
        valueColor: const Color(0xFF3B82F6),
        icon: Icons.apps_rounded,
        iconColor: const Color(0xFF3B82F6),
      ),
      _buildSummaryCard(
        title: 'Transaksi Keluar',
        value: '0',
        valueColor: const Color(0xFF10B981),
        icon: Icons.check_circle_outline,
        iconColor: const Color(0xFF10B981),
      ),
      _buildSummaryCard(
        title: 'Cabang Tujuan',
        value: '0',
        valueColor: const Color(0xFFF59E0B),
        icon: Icons.warning_amber_rounded,
        iconColor: const Color(0xFFF59E0B),
      ),
      _buildSummaryCard(
        title: 'Stok Kritis Terdampak',
        value: '0',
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
                  padding:
                      const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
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
                      items: const [
                        'Semua Tanggal',
                        '15 Juni 2026',
                        '14 Juni 2026',
                        '13 Juni 2026',
                      ],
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
                    label: 'CABANG',
                    child: _buildDropdown(
                      value: _selectedBranch,
                      items: const [
                        'Semua Cabang',
                        'Cabang Bandung',
                        'Cabang Jakarta',
                        'Cabang Bekasi',
                        'Cabang Surabaya',
                        'Cabang Cimahi',
                      ],
                      onChanged: (v) => setState(() {
                        _selectedBranch = v!;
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
                      items: const [
                        'Semua Status',
                        'Selesai',
                        'Menipis',
                        'Kritis',
                      ],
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
                          items: const [
                            'Semua Tanggal',
                            '15 Juni 2026',
                            '14 Juni 2026',
                            '13 Juni 2026',
                          ],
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
                        label: 'CABANG',
                        child: _buildDropdown(
                          value: _selectedBranch,
                          items: const [
                            'Semua Cabang',
                            'Cabang Bandung',
                            'Cabang Jakarta',
                            'Cabang Bekasi',
                            'Cabang Surabaya',
                            'Cabang Cimahi',
                          ],
                          onChanged: (v) => setState(() {
                            _selectedBranch = v!;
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
                            'Selesai',
                            'Menipis',
                            'Kritis',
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
        hintText: 'Cari kode transaksi, nama sparepart, atau cabang tujuan...',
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
    required List<_OutboundItem> filtered,
    required List<_OutboundItem> pagedItems,
    required int safePage,
    required int totalPages,
    required int startIdx,
  }) {
    final fromItem = filtered.isEmpty ? 0 : startIdx + 1;
    final toItem = startIdx + pagedItems.length;

    Color statusBg(String status) {
      if (status == 'Selesai') {
        return const Color(0xFF10B981).withValues(alpha: 0.2);
      }
      if (status == 'Menipis') {
        return const Color(0xFFF59E0B).withValues(alpha: 0.2);
      }
      return const Color(0xFFEF4444).withValues(alpha: 0.2);
    }

    Color statusFg(String status) {
      if (status == 'Selesai') return const Color(0xFF10B981);
      if (status == 'Menipis') return const Color(0xFFFBBF24);
      return const Color(0xFFEF4444);
    }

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
              width: 1240,
              child: Table(
                columnWidths: const {
                  0: FlexColumnWidth(1.0), // Kode Keluar
                  1: FlexColumnWidth(1.2), // Tanggal
                  2: FlexColumnWidth(1.7), // Nama Sparepart
                  3: FlexColumnWidth(2.0), // Permintaan Departemen
                  4: FlexColumnWidth(1.4), // Cabang Tujuan
                  5: FlexColumnWidth(1.0), // Jumlah Keluar
                  6: FlexColumnWidth(1.1), // Stok Akhir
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
                      _tableHeaderCell('KODE KELUAR'),
                      _tableHeaderCell('TANGGAL'),
                      _tableHeaderCell('NAMA SPAREPART'),
                      _tableHeaderCell('PERMINTAAN DEPARTEMEN'),
                      _tableHeaderCell('CABANG TUJUAN'),
                      _tableHeaderCell('JUMLAH'),
                      _tableHeaderCell('STOK AKHIR'),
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
                          child: i == 2
                              ? const Text(
                                  'Data barang keluar tidak ditemukan.',
                                  style: TextStyle(color: Color(0xFF94A3B8)),
                                )
                              : const SizedBox.shrink(),
                        ),
                      ),
                    )
                  else
                    ...pagedItems.map((item) {
                      final actualIndex = _items.indexOf(item);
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
                                horizontal: 14, vertical: 14),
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
                                horizontal: 14, vertical: 14),
                            child: Text(
                              item.date,
                              style: const TextStyle(
                                fontSize: 12,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Text(
                              item.sparepartName,
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: const Color(0xFF0C1322),
                                borderRadius: BorderRadius.circular(6),
                                border: Border.all(
                                    color: const Color(0xFF1E293B)),
                              ),
                              child: Text(
                                item.departmentRequest,
                                style: const TextStyle(
                                  fontSize: 11,
                                  color: Color(0xFFE2E8F0),
                                ),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Text(
                              item.branch,
                              style: const TextStyle(
                                fontSize: 12,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Text(
                              _formatNumber(item.qtyOut),
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Text(
                              _formatNumber(item.finalStock),
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 14, vertical: 14),
                            child: Align(
                              alignment: Alignment.centerLeft,
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 10, vertical: 4),
                                decoration: BoxDecoration(
                                  color: statusBg(item.status),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Text(
                                  item.status,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: statusFg(item.status),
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
                                  onTap: () => _showDetailDialog(item),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.check_circle_outline,
                                  color: const Color(0xFF10B981),
                                  onTap: actualIndex == -1
                                      ? () {}
                                      : () => _approveDeptRequest(actualIndex),
                                ),
                                const SizedBox(width: 6),
                                _tableActionButton(
                                  Icons.logout_outlined,
                                  color: const Color(0xFFEF4444),
                                  onTap: () => _showDetailDialog(item),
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
                  'Menampilkan $fromItem–$toItem dari ${filtered.length} transaksi keluar',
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
                : (disabled ? const Color(0xFF334155) : const Color(0xFF94A3B8)),
          ),
        ),
      ),
    );
  }
}