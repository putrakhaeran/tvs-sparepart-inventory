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

  // ==========================================
  // OCR / RAG
  // ==========================================

  // Mengirim gambar invoice untuk proses OCR dan RAG.
  static Future<Map<String, dynamic>> extractInvoice(String filePath) async {
    final request = http.MultipartRequest(
      'POST',
      Uri.parse('$baseUrl/spareparts/extract-ocr'),
    );

    request.headers.addAll(await _authHeaders());

    request.files.add(await http.MultipartFile.fromPath('file', filePath));

    final streamedResponse = await request.send();

    final response = await http.Response.fromStream(streamedResponse);

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200 && data['success'] == true) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal memproses invoice OCR/RAG.'));
  }

  // ==========================================
  // BARANG MASUK
  // ==========================================

  // Mengambil daftar supplier.
  static Future<List<Map<String, dynamic>>> getSuppliers() async {
    final response = await http.get(
      Uri.parse('$baseUrl/suppliers'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200 && data['success'] == true) {
      final List<dynamic> items = data['data'] ?? [];

      return items.map((item) => Map<String, dynamic>.from(item)).toList();
    }

    throw Exception(_errorMessage(data, 'Gagal mengambil daftar supplier.'));
  }

  // Mengambil daftar pengajuan barang masuk.
  static Future<List<Map<String, dynamic>>> getIncomingRequests() async {
    final response = await http.get(
      Uri.parse('$baseUrl/incoming-requests'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200 && data['success'] == true) {
      final List<dynamic> items = data['data'] ?? [];

      return items.map((item) => Map<String, dynamic>.from(item)).toList();
    }

    throw Exception(
      _errorMessage(data, 'Gagal mengambil daftar pengajuan barang masuk.'),
    );
  }

    // Membuat pengajuan barang masuk dari hasil OCR/RAG.
    static Future<Map<String, dynamic>> createIncomingRequestFromOcr({
      required String supplierName,
      String? invoiceNumber,
      String? invoiceDate,
      String? notes,
      required List<Map<String, dynamic>> items,
    }) async {
      final response = await http.post(
        Uri.parse('$baseUrl/incoming-requests/from-ocr'),
        headers: await _authHeaders(jsonContent: true),
        body: jsonEncode({
          'supplier_name': supplierName,
          'invoice_number': invoiceNumber,
          'invoice_date': invoiceDate,
          'notes': notes ?? 'Pengajuan dari OCR/RAG',
          'items': items,
        }),
      );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201 && data['success'] == true) {
      return data;
    }

    throw Exception(
      _errorMessage(data, 'Gagal membuat pengajuan barang masuk.'),
    );
  }

  // Mencatat barang yang diterima.
  static Future<Map<String, dynamic>> receiveIncomingGood({
    required int incomingRequestItemId,
    required int quantityReceived,
    String? notes,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/incoming-goods'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'incoming_request_item_id': incomingRequestItemId,
        'quantity_received': quantityReceived,
        'notes': notes,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201 && data['success'] == true) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal mencatat penerimaan barang.'));
  }

  // Memvalidasi barang masuk.
  static Future<Map<String, dynamic>> validateIncomingGood({
    required int incomingGoodId,
    required String status,
    String? location,
    String? notes,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/incoming-validations'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'incoming_good_id': incomingGoodId,
        'status': status,
        'location': location,
        'notes': notes,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201 && data['success'] == true) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal memvalidasi barang masuk.'));
  }

  // ==========================================
  // BARANG KELUAR
  // ==========================================

  // Mengambil daftar permintaan barang keluar.
  static Future<List<Map<String, dynamic>>> getOutgoingRequests() async {
    final response = await http.get(
      Uri.parse('$baseUrl/outgoing-requests'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200 && data['success'] == true) {
      final List<dynamic> items = data['data'] ?? [];

      return items.map((item) => Map<String, dynamic>.from(item)).toList();
    }

    throw Exception(
      _errorMessage(data, 'Gagal mengambil daftar permintaan barang keluar.'),
    );
  }

  // Membuat pengajuan barang keluar baru.
  static Future<Map<String, dynamic>> createOutgoingRequest({
    required int departmentId,
    String? notes,
    required List<Map<String, dynamic>> items,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/outgoing-requests'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'department_id': departmentId,
        'notes': notes,
        'items': items,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201 && data['success'] == true) {
      return data;
    }

    throw Exception(
      _errorMessage(data, 'Gagal membuat pengajuan barang keluar.'),
    );
  }

  // Memvalidasi permintaan barang keluar (approved / rejected).
  static Future<Map<String, dynamic>> validateOutgoingRequest({
    required int outgoingRequestId,
    required String status,
    String? notes,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/outgoing-validations'),
      headers: await _authHeaders(jsonContent: true),
      body: jsonEncode({
        'outgoing_request_id': outgoingRequestId,
        'status': status,
        'notes': notes,
      }),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 201 && data['success'] == true) {
      return data;
    }

    throw Exception(
      _errorMessage(data, 'Gagal memvalidasi permintaan barang keluar.'),
    );
  }

  // ==========================================
  // DASHBOARD
  // ==========================================

  // Mengambil data dashboard.
  static Future<Map<String, dynamic>> getDashboard() async {
    final response = await http.get(
      Uri.parse('$baseUrl/dashboard'),
      headers: await _authHeaders(),
    );

    final data = _decodeResponse(response.body);

    if (response.statusCode == 200 && data['success'] == true) {
      return data;
    }

    throw Exception(_errorMessage(data, 'Gagal mengambil data dashboard.'));
  }
}
