import 'package:flutter/material.dart';

import '../../services/api.service.dart';

class SparepartCreatePage extends StatefulWidget {
  const SparepartCreatePage({super.key});

  @override
  State<SparepartCreatePage> createState() => _SparepartCreatePageState();
}

class _SparepartCreatePageState extends State<SparepartCreatePage> {
  final _formKey = GlobalKey<FormState>();

  final _partNumberController = TextEditingController();
  final _nameController = TextEditingController();
  final _unitController = TextEditingController();
  final _descriptionController = TextEditingController();

  List<Map<String, dynamic>> _categories = [];
  int? _selectedCategoryId;

  bool _isLoadingCategories = true;
  bool _isSaving = false;
  String? _categoryError;

  @override
  void initState() {
    super.initState();
    _loadCategories();
  }

  Future<void> _loadCategories() async {
    try {
      final categories = await ApiService.getSparepartCategories();

      if (!mounted) return;

      setState(() {
        _categories = categories;
        _selectedCategoryId = categories.isNotEmpty
            ? int.tryParse(categories.first['id'].toString())
            : null;
        _isLoadingCategories = false;
        _categoryError = null;
      });
    } catch (e) {
      if (!mounted) return;

      setState(() {
        _isLoadingCategories = false;
        _categoryError = e.toString();
      });
    }
  }

  Future<void> _saveSparepart() async {
    if (!_formKey.currentState!.validate()) return;

    if (_selectedCategoryId == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Silakan pilih kategori sparepart.')),
      );
      return;
    }

    setState(() {
      _isSaving = true;
    });

    try {
      await ApiService.createSparepart(
        categoryId: _selectedCategoryId!,
        partNumber: _partNumberController.text.trim(),
        name: _nameController.text.trim(),
        description: _descriptionController.text.trim().isEmpty
            ? null
            : _descriptionController.text.trim(),
        unit: _unitController.text.trim(),
      );

      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Sparepart berhasil ditambahkan.'),
          backgroundColor: Colors.green,
        ),
      );

      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString().replaceFirst('Exception: ', '')),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
      }
    }
  }

  @override
  void dispose() {
    _partNumberController.dispose();
    _nameController.dispose();
    _unitController.dispose();
    _descriptionController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Tambah Sparepart')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Informasi Sparepart',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 20),

              const Text('Kategori Sparepart'),
              const SizedBox(height: 8),

              if (_isLoadingCategories)
                const Center(child: CircularProgressIndicator())
              else if (_categoryError != null)
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Gagal mengambil kategori: $_categoryError',
                      style: const TextStyle(color: Colors.red),
                    ),
                    TextButton(
                      onPressed: _loadCategories,
                      child: const Text('Coba Lagi'),
                    ),
                  ],
                )
              else if (_categories.isEmpty)
                const Text(
                  'Belum ada kategori sparepart.',
                  style: TextStyle(color: Colors.red),
                )
              else
                DropdownButtonFormField<int>(
                  initialValue: _selectedCategoryId,
                  decoration: const InputDecoration(
                    border: OutlineInputBorder(),
                    hintText: 'Pilih kategori',
                  ),
                  items: _categories.map((category) {
                    return DropdownMenuItem<int>(
                      value: int.parse(category['id'].toString()),
                      child: Text(category['name'].toString()),
                    );
                  }).toList(),
                  onChanged: (value) {
                    setState(() {
                      _selectedCategoryId = value;
                    });
                  },
                  validator: (value) {
                    if (value == null) {
                      return 'Kategori wajib dipilih.';
                    }
                    return null;
                  },
                ),

              const SizedBox(height: 16),

              _buildTextField(
                controller: _partNumberController,
                label: 'Part Number',
                hint: 'Contoh: TVS-ENG-002',
              ),

              const SizedBox(height: 16),

              _buildTextField(
                controller: _nameController,
                label: 'Nama Sparepart',
                hint: 'Masukkan nama sparepart',
              ),

              const SizedBox(height: 16),

              _buildTextField(
                controller: _unitController,
                label: 'Satuan',
                hint: 'Contoh: PCS, BOX, SET',
              ),

              const SizedBox(height: 16),

              _buildTextField(
                controller: _descriptionController,
                label: 'Deskripsi',
                hint: 'Masukkan deskripsi sparepart (opsional)',
                maxLines: 3,
                required: false,
              ),

              const SizedBox(height: 28),

              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: _isSaving || _isLoadingCategories
                      ? null
                      : _saveSparepart,
                  icon: _isSaving
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Icon(Icons.save),
                  label: Text(_isSaving ? 'Menyimpan...' : 'Simpan Sparepart'),
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required String hint,
    int maxLines = 1,
    bool required = true,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label),
        const SizedBox(height: 8),
        TextFormField(
          controller: controller,
          maxLines: maxLines,
          decoration: InputDecoration(
            hintText: hint,
            border: const OutlineInputBorder(),
          ),
          validator: (value) {
            if (required && (value == null || value.trim().isEmpty)) {
              return '$label wajib diisi.';
            }
            return null;
          },
        ),
      ],
    );
  }
}
