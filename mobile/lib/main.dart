import 'package:flutter/material.dart';
import 'login_page.dart';
import 'features/dashboard/dashboard_page.dart';
import 'features/barang_keluar/barang_keluar_page.dart';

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
      initialRoute: '/barang-keluar',
      routes: {
        '/login': (context) => const LoginPage(),
        '/dashboard': (context) => const DashboardPage(),
        '/barang-keluar': (context) => const BarangKeluarPage(),
      },
    );
  }
}