import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/mahasiswa.dart';
import '../models/user_model.dart';

class ApiService {
  // PENTING:
  // - Kalau tes di Flutter Web (Chrome): pakai "http://localhost:8000/api"
  // - Kalau tes di Android Emulator: ganti "localhost" jadi "10.0.2.2"
  // - Kalau tes di HP fisik / device asli: ganti dengan IP komputer kamu, misal "http://192.168.1.5:8000/api"
  static const String baseUrl = 'http://localhost:8000/api';

  // ===== Token management =====
  static Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
  }

  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }

  static Future<void> _clearToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  static Future<Map<String, String>> _authHeaders() async {
    final token = await getToken();
    return {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  // ===== AUTH =====
  static Future<UserModel> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
      body: jsonEncode({'email': email, 'password': password}),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      await _saveToken(data['token']);
      return UserModel.fromJson(data['user']);
    } else {
      final data = jsonDecode(response.body);
      throw Exception(data['message'] ?? 'Login gagal. Periksa email/password.');
    }
  }

  static Future<void> logout() async {
    final headers = await _authHeaders();
    await http.post(Uri.parse('$baseUrl/logout'), headers: headers);
    await _clearToken();
  }

  // ===== PROFIL =====
  static Future<UserModel> getProfile() async {
    final headers = await _authHeaders();
    final response = await http.get(Uri.parse('$baseUrl/profil'), headers: headers);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      return UserModel.fromJson(data['user']);
    } else {
      throw Exception('Gagal mengambil data profil');
    }
  }

  static Future<UserModel> updateProfile(String name) async {
    final headers = await _authHeaders();
    final response = await http.put(
      Uri.parse('$baseUrl/profil'),
      headers: headers,
      body: jsonEncode({'name': name}),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      return UserModel.fromJson(data['user']);
    } else {
      final data = jsonDecode(response.body);
      throw Exception(data['message'] ?? 'Gagal memperbarui profil');
    }
  }

  static Future<void> updatePassword({
    required String currentPassword,
    required String newPassword,
    required String confirmPassword,
  }) async {
    final headers = await _authHeaders();
    final response = await http.put(
      Uri.parse('$baseUrl/profil/password'),
      headers: headers,
      body: jsonEncode({
        'current_password': currentPassword,
        'password': newPassword,
        'password_confirmation': confirmPassword,
      }),
    );

    if (response.statusCode != 200) {
      final data = jsonDecode(response.body);
      final errors = data['errors'];
      if (errors is Map && errors.isNotEmpty) {
        final first = errors.values.first;
        throw Exception(first is List ? first.first : first.toString());
      }
      throw Exception(data['message'] ?? 'Gagal memperbarui password');
    }
  }

  // ===== MAHASISWA (CRUD) =====
  static Future<List<Mahasiswa>> getMahasiswaList({String? search}) async {
    final headers = await _authHeaders();
    final uri = Uri.parse('$baseUrl/mahasiswa').replace(
      queryParameters: search != null && search.isNotEmpty ? {'search': search} : null,
    );
    final response = await http.get(uri, headers: headers);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      final List list = data['data'];
      return list.map((e) => Mahasiswa.fromJson(e)).toList();
    } else {
      throw Exception('Gagal mengambil data mahasiswa');
    }
  }

  static Future<void> createMahasiswa(Mahasiswa m) async {
    final headers = await _authHeaders();
    final response = await http.post(
      Uri.parse('$baseUrl/mahasiswa'),
      headers: headers,
      body: jsonEncode(m.toJson()),
    );

    if (response.statusCode != 201) {
      throw Exception('Gagal menambah data mahasiswa');
    }
  }

  static Future<void> updateMahasiswa(int id, Mahasiswa m) async {
    final headers = await _authHeaders();
    final response = await http.put(
      Uri.parse('$baseUrl/mahasiswa/$id'),
      headers: headers,
      body: jsonEncode(m.toJson()),
    );

    if (response.statusCode != 200) {
      throw Exception('Gagal memperbarui data mahasiswa');
    }
  }

  static Future<void> deleteMahasiswa(int id) async {
    final headers = await _authHeaders();
    final response = await http.delete(Uri.parse('$baseUrl/mahasiswa/$id'), headers: headers);

    if (response.statusCode != 200) {
      throw Exception('Gagal menghapus data mahasiswa');
    }
  }
}
