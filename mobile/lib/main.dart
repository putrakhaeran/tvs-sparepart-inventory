import 'package:flutter/material.dart';
import 'login_page.dart';
import 'features/dashboard/dashboard_page.dart';
import 'features/barang_keluar/barang_keluar_page.dart';
import 'features/barang_masuk/barang_masuk_page.dart';
import 'features/sparepart/data_sparepart_page.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'TVS Sparepart System',
      theme: ThemeData(
        brightness: Brightness.dark,
        scaffoldBackgroundColor: const Color(0xFF090E1A),
        colorScheme: ColorScheme.fromSeed(
          brightness: Brightness.dark,
          seedColor: const Color(0xFFD9232E),
          primary: const Color(0xFFD9232E),
          surface: const Color(0xFF101826),
        ),
        useMaterial3: true,
      ),
      initialRoute: '/login',
      routes: {
        '/login': (context) => const LoginPage(),
        '/dashboard': (context) => const DashboardPage(),
        '/sparepart': (context) => const DataSparepartPage(),
        '/barang-masuk': (context) => const BarangMasukPage(),
        '/barang-keluar': (context) => const BarangKeluarPage(),
      },
    );
  }
}