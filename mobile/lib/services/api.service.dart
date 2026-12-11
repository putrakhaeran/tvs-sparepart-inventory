import 'dart:convert';

import 'package:http/http.dart' as http;

import '../storage/token_storage.dart';

class ApiService {
  static const String baseUrl =
      'https://tvs-sparepart-inventory-production.up.railway.app/api';

  // Mengubah respons JSON menjadi Map.
  static Map<String, dynamic> _decodeResponse(String body) {
    if (body.isEmpty) return {};

    final decoded = jsonDecode(body);

    if (decoded is Map<String, dynamic>) {
      return decoded;
    }

    return {};
  }

  // Mengambil pesan error dari Laravel.
  static String _errorMessage(
    Map<String, dynamic> data,
    String defaultMessage,
  ) {
    return data['message']?.toString() ?? defaultMessage;
  }

  // Mengambil token autentikasi.
  static Future<String> _getAuthToken() async {
    final token = await TokenStorage.getToken();

    if (token == null || token.isEmpty) {
      throw Exception('Token tidak ditemukan. Silakan login kembali.');
    }

    return token;
  }

  // Header untuk request yang membutuhkan autentikasi.
  static Future<Map<String, String>> _authHeaders({
    bool jsonContent = false,
  }) async {
    final token = await _getAuthToken();

    return {
      'Accept': 'application/json',
      'Authorization': 'Bearer $token',
      if (jsonContent) 'Content-Type': 'application/json',
    };
  }

  // ==========================================
  // AUTHENTICATION
  // ==========================================

  // Login menggunakan username dan password.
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
      body: jsonEncode({'username': username, 'password': password}),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Login gagal. Silakan coba lagi.'));
  }

  // Mengambil data pengguna.
  static Future<Map<String, dynamic>> getUser() async {
    final response = await http.get(
      Uri.parse('$baseUrl/user'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal mengambil data pengguna.'));
  }

  // ==========================================
  // SPAREPART
  // ==========================================

  // Mengambil seluruh kategori sparepart.
  static Future<List<Map<String, dynamic>>> getSparepartCategories() async {
    final response = await http.get(
      Uri.parse('$baseUrl/sparepart-categories'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      final List<dynamic> items = data['data'] ?? [];

      return items.map((item) => Map<String, dynamic>.from(item)).toList();
    }

    throw Exception(
      _errorMessage(data, 'Gagal mengambil data kategori sparepart.'),
    );
  }

  // Mengambil seluruh data sparepart.
  static Future<List<Map<String, dynamic>>> getSpareparts() async {
    final response = await http.get(
      Uri.parse('$baseUrl/spareparts'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      final List<dynamic> items = data['data'] ?? [];

      return items.map((item) => Map<String, dynamic>.from(item)).toList();
    }

    throw Exception(_errorMessage(data, 'Gagal mengambil data sparepart.'));
  }

  // Mengambil detail satu sparepart.
  static Future<Map<String, dynamic>> getSparepartDetail(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/spareparts/$id'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      return Map<String, dynamic>.from(data['data']);
    }

    throw Exception(_errorMessage(data, 'Gagal mengambil detail sparepart.'));
  }

  // Menambahkan sparepart baru.
  static Future<Map<String, dynamic>> createSparepart({
    required int categoryId,
    required String partNumber,
    required String name,
    String? description,
    required String unit,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/spareparts'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'category_id': categoryId,
        'part_number': partNumber,
        'name': name,
        'description': description,
        'unit': unit,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal menambahkan sparepart.'));
  }

  // Memperbarui data sparepart.
  static Future<Map<String, dynamic>> updateSparepart({
    required int id,
    required int categoryId,
    required String partNumber,
    required String name,
    String? description,
    required String unit,
  }) async {
    final response = await http.put(
      Uri.parse('$baseUrl/spareparts/$id'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'category_id': categoryId,
        'part_number': partNumber,
        'name': name,
        'description': description,
        'unit': unit,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal memperbarui sparepart.'));
  }

  // Menghapus sparepart.
  static Future<String> deleteSparepart(int id) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/spareparts/$id'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200) {
      return _errorMessage(data, 'Sparepart berhasil dihapus.');
    }

    throw Exception(_errorMessage(data, 'Gagal menghapus sparepart.'));
  }
}
