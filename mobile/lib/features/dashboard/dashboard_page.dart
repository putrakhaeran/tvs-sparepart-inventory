import 'package:flutter/material.dart';
import 'widgets/stat_card.dart';
import '../../services/api.service.dart';

class _MetricItem {
  final String label;
  final String value;
  final String subtitle;
  final IconData icon;
  final Color badgeColor;

  const _MetricItem({
    required this.label,
    required this.value,
    required this.subtitle,
    required this.icon,
    required this.badgeColor,
  });
}

class DashboardPage extends StatefulWidget {
  const DashboardPage({super.key});

  @override
  State<DashboardPage> createState() => _DashboardPageState();
}

class _DashboardPageState extends State<DashboardPage> {
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _activeMenu = 'Dashboard';

  Map<String, dynamic> _dashboardMetrics = {};
bool _isLoading = true;
String? _dashboardError;

@override
void initState() {
  super.initState();
  _loadDashboard();
}

Future<void> _loadDashboard() async {
  setState(() {
    _isLoading = true;
    _dashboardError = null;
  });

  try {
    final response = await ApiService.getDashboard();

    if (!mounted) return;

    setState(() {
      _dashboardMetrics = Map<String, dynamic>.from(
        response['metrics'] ?? {},
      );
      _isLoading = false;
    });
  } catch (e) {
    if (!mounted) return;

    setState(() {
      _isLoading = false;
      _dashboardError = e.toString();
    });
  }
}

String _metricValue(String key) {
  return _dashboardMetrics[key]?.toString() ?? '0';
}

  List<_MetricItem> get _metrics => [
  _MetricItem(
    label: 'BARANG MASUK',
    value: _metricValue('incomingGoodsCount'),
    subtitle: 'Total penerimaan',
    icon: Icons.inventory_2_outlined,
    badgeColor: const Color(0xFF10B981),
  ),
  _MetricItem(
    label: 'BARANG KELUAR',
    value: _metricValue('outgoingRequestsCount'),
    subtitle: 'Total pengajuan keluar',
    icon: Icons.shopping_cart_outlined,
    badgeColor: const Color(0xFF3B82F6),
  ),
  _MetricItem(
    label: 'PENGAJUAN KELUAR PENDING',
    value: _metricValue('pendingOutgoingCount'),
    subtitle: 'Menunggu validasi',
    icon: Icons.local_shipping_outlined,
    badgeColor: const Color(0xFFF59E0B),
  ),
  _MetricItem(
    label: 'STOK KRITIS',
    value: _metricValue('lowStockCount'),
    subtitle: 'Perlu restock',
    icon: Icons.warning_amber_rounded,
    badgeColor: const Color(0xFFEF4444),
  ),
  _MetricItem(
    label: 'TOTAL JENIS SPAREPART',
    value: _metricValue('totalSparepartTypes'),
    subtitle: 'Jumlah master sparepart',
    icon: Icons.category_outlined,
    badgeColor: const Color(0xFFF43F5E),
  ),
  _MetricItem(
    label: 'TOTAL STOK',
    value: _metricValue('totalStock'),
    subtitle: 'Semua sparepart',
    icon: Icons.all_inbox_outlined,
    badgeColor: const Color(0xFFEF4444),
  ),
];

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  void _onSelectMenu(String menuTitle) {
    Navigator.pop(context);
    setState(() {
      _activeMenu = menuTitle;
    });

    if (menuTitle == 'Dashboard') return;

    if (menuTitle == 'Data Sparepart') {
      Navigator.pushNamed(context, '/sparepart').then((_) {
        if (mounted) {
          setState(() => _activeMenu = 'Dashboard');
        }
      });
      return;
    }

    if (menuTitle == 'Barang Masuk') {
      Navigator.pushNamed(context, '/barang-masuk').then((_) {
        if (mounted) {
          setState(() => _activeMenu = 'Dashboard');
        }
      });
      return;
    }

    if (menuTitle == 'Barang Keluar') {
      Navigator.pushNamed(context, '/barang-keluar').then((_) {
        if (mounted) {
          setState(() => _activeMenu = 'Dashboard');
        }
      });
      return;
    }

    ScaffoldMessenger.of(context).hideCurrentSnackBar();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        backgroundColor: const Color(0xFF101826),
        content: Text(
          'Menu "$menuTitle" belum diaktifkan.',
          style: const TextStyle(color: Colors.white),
        ),
        duration: const Duration(seconds: 2),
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

if (_dashboardError != null) {
  return Scaffold(
    backgroundColor: const Color(0xFF090E1A),
    body: Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          const Text(
            'Gagal mengambil dashboard Railway',
            style: TextStyle(color: Colors.white),
          ),
          const SizedBox(height: 12),
          ElevatedButton(
            onPressed: _loadDashboard,
            child: const Text('Coba Lagi'),
          ),
        ],
      ),
    ),
  );
}
    final filteredMetrics = _metrics.where((item) {
      final q = _searchQuery.trim().toLowerCase();
      if (q.isEmpty) return true;
      return item.label.toLowerCase().contains(q) ||
          item.subtitle.toLowerCase().contains(q) ||
          item.value.toLowerCase().contains(q);
    }).toList();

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
            icon: const Icon(Icons.notifications_none_rounded),
            tooltip: 'Notifikasi pengajuan',
            onPressed: () {
              final pending = int.tryParse(
                _metricValue('pendingRequestsCount'),
              ) ?? 0;

              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  backgroundColor: const Color(0xFF101826),
                  content: Text(
                    pending == 0
                        ? 'Tidak ada pengajuan menunggu validasi.'
                        : '$pending pengajuan menunggu validasi.',
                    style: const TextStyle(color: Colors.white),
                  ),
                ),
              );
            },
          ),
          const Padding(
            padding: EdgeInsets.only(right: 12),
            child: CircleAvatar(
              radius: 15,
              backgroundColor: Color(0xFFEF4444),
              child: Text(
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
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            TextField(
              controller: _searchController,
              onChanged: (value) => setState(() => _searchQuery = value),
              style: const TextStyle(fontSize: 13, color: Colors.white),
              decoration: InputDecoration(
                hintText: 'Cari sparepart, distribusi, cabang...',
                hintStyle: const TextStyle(
                  fontSize: 13,
                  color: Color(0xFF64748B),
                ),
                prefixIcon: const Icon(
                  Icons.search,
                  size: 18,
                  color: Color(0xFF64748B),
                ),
                suffixIcon: _searchQuery.isNotEmpty
                    ? IconButton(
                        icon: const Icon(
                          Icons.close,
                          size: 16,
                          color: Color(0xFF94A3B8),
                        ),
                        onPressed: () {
                          _searchController.clear();
                          setState(() => _searchQuery = '');
                        },
                      )
                    : null,
                filled: true,
                fillColor: const Color(0xFF101826),
                contentPadding: const EdgeInsets.symmetric(vertical: 12),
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
            const SizedBox(height: 20),
            const Text(
              'Dashboard Operasional',
              style: TextStyle(
                fontSize: 22,
                fontWeight: FontWeight.bold,
                color: Colors.white,
              ),
            ),
            const SizedBox(height: 4),
            const Text(
              'Monitoring realtime jaringan dealer ProSpare Indonesia',
              style: TextStyle(
                fontSize: 12,
                color: Color(0xFF94A3B8),
              ),
            ),
            const SizedBox(height: 18),
            if (filteredMetrics.isEmpty)
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: const Color(0xFF101826),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: const Color(0xFF1E293B)),
                ),
                child: const Text(
                  'Data metrik tidak ditemukan.',
                  textAlign: TextAlign.center,
                  style: TextStyle(color: Color(0xFF94A3B8)),
                ),
              )
            else
              ...List.generate(filteredMetrics.length, (index) {
                final item = filteredMetrics[index];
                return Padding(
                  padding: EdgeInsets.only(
                    bottom: index == filteredMetrics.length - 1 ? 0 : 12,
                  ),
                  child: StatCard(
                    label: item.label,
                    value: item.value,
                    subtitle: item.subtitle,
                    icon: item.icon,
                    badgeColor: item.badgeColor,
                  ),
                );
              }),
          ],
        ),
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
            _sectionLabel('OVERVIEW', topPadding: 16),
            _drawerItem(
              icon: Icons.grid_view_rounded,
              title: 'Dashboard',
              isSelected: _activeMenu == 'Dashboard',
            ),
            _sectionLabel('INVENTORY', topPadding: 18),
            _drawerItem(
              icon: Icons.inventory_2_outlined,
              title: 'Data Sparepart',
              isSelected: _activeMenu == 'Data Sparepart',
            ),
            _sectionLabel('PERMINTAAN', topPadding: 18),
            _drawerItem(
              icon: Icons.move_to_inbox_outlined,
              title: 'Barang Masuk',
              isSelected: _activeMenu == 'Barang Masuk',
            ),
            _drawerItem(
              icon: Icons.shopping_cart_outlined,
              title: 'Barang Keluar',
              isSelected: _activeMenu == 'Barang Keluar',
            ),
            const Spacer(),
            const Divider(color: Color(0xFF1E293B), height: 1),
            const Padding(
              padding: EdgeInsets.all(16),
              child: Row(
                children: [
                  CircleAvatar(
                    radius: 16,
                    backgroundColor: Color(0xFF1E293B),
                    child: Text(
                      'SA',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                  ),
                  SizedBox(width: 10),
                  Column(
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
                Navigator.pushReplacementNamed(context, '/login');
              },
            ),
            const SizedBox(height: 8),
          ],
        ),
      ),
    );
  }

  Widget _sectionLabel(String text, {double topPadding = 12}) {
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
          onTap: () => _onSelectMenu(title),
        ),
      ),
    );
  }
}