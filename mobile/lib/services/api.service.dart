
import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiService {
  // Alamat Laravel API untuk pengujian melalui Android Emulator.
 static const String baseUrl =
    'https://tvs-sparepart-inventory-production.up.railway.app/api';
    
  static Future<Map<String, dynamic>> login({
    required String username,
    required String password,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: jsonEncode({
        'username': username,
        'password': password,
      }),
    );

    final data = jsonDecode(response.body);

    if (response.statusCode == 200) {
      return data;
    }

    throw Exception(
      data['message'] ?? 'Login gagal. Silakan coba lagi.',
    );
  }
}
