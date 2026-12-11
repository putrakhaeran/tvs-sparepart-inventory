import 'package:flutter/material.dart';

import '../../services/api.service.dart';

class SparepartEditPage extends StatefulWidget {
  final Map<String, dynamic> sparepart;

  const SparepartEditPage({super.key, required this.sparepart});

  @override
  State<SparepartEditPage> createState() => _SparepartEditPageState();
}

class _SparepartEditPageState extends State<SparepartEditPage> {
  final _formKey = GlobalKey<FormState>();

  late TextEditingController _partNumberController;
  late TextEditingController _nameController;
  late TextEditingController _descriptionController;
  late TextEditingController _unitController;

  late Future<List<Map<String, dynamic>>> _categoriesFuture;

  int? _selectedCategoryId;
  bool _isSaving = false;

  @override
  void initState() {
    super.initState();

    final sparepart = widget.sparepart;
    final category = sparepart['category'];

    _partNumberController = TextEditingController(
      text: sparepart['part_number']?.toString() ?? '',
    );

    _nameController = TextEditingController(
      text: sparepart['name']?.toString() ?? '',
    );

    _descriptionController = TextEditingController(
      text: sparepart['description']?.toString() ?? '',
    );

    _unitController = TextEditingController(
      text: sparepart['unit']?.toString() ?? '',
    );

    _selectedCategoryId = int.tryParse(
      (sparepart['category_id'] ?? (category is Map ? category['id'] : null))
              ?.toString() ??
          '',
    );

    _categoriesFuture = ApiService.getSparepartCategories();
  }

  @override
  void dispose() {
    _partNumberController.dispose();
    _nameController.dispose();
    _descriptionController.dispose();
    _unitController.dispose();

    super.dispose();
  }

  Future<void> _updateSparepart() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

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
      final sparepartId = int.parse(widget.sparepart['id'].toString());

      await ApiService.updateSparepart(
        id: sparepartId,
        categoryId: _selectedCategoryId!,
        partNumber: _partNumberController.text.trim(),
        name: _nameController.text.trim(),
        description: _descriptionController.text.trim(),
        unit: _unitController.text.trim(),
      );

      if (!mounted) return;

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Sparepart berhasil diperbarui.'),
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

  Widget _buildTextField({
    required String label,
    required TextEditingController controller,
    required String validatorMessage,
    int maxLines = 1,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 16),
      child: TextFormField(
        controller: controller,
        maxLines: maxLines,
        decoration: InputDecoration(
          labelText: label,
          border: const OutlineInputBorder(),
          alignLabelWithHint: maxLines > 1,
        ),
        validator: (value) {
          if (validatorMessage.isEmpty) {
            return null;
          }

          if (value == null || value.trim().isEmpty) {
            return validatorMessage;
          }

          return null;
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Edit Sparepart')),
      body: FutureBuilder<List<Map<String, dynamic>>>(
        future: _categoriesFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      Icons.error_outline,
                      size: 48,
                      color: Colors.red,
                    ),
                    const SizedBox(height: 12),
                    const Text('Gagal mengambil kategori sparepart.'),
                    const SizedBox(height: 12),
                    ElevatedButton.icon(
                      onPressed: () {
                        setState(() {
                          _categoriesFuture =
                              ApiService.getSparepartCategories();
                        });
                      },
                      icon: const Icon(Icons.refresh),
                      label: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              ),
            );
          }

          final categories = snapshot.data ?? [];

          return SingleChildScrollView(
            padding: const EdgeInsets.all(20),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const Text(
                    'Informasi Sparepart',
                    style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                  ),

                  const SizedBox(height: 20),

                  _buildTextField(
                    label: 'Part Number',
                    controller: _partNumberController,
                    validatorMessage: 'Part Number wajib diisi.',
                  ),

                  _buildTextField(
                    label: 'Nama Sparepart',
                    controller: _nameController,
                    validatorMessage: 'Nama sparepart wajib diisi.',
                  ),

                  Padding(
                    padding: const EdgeInsets.only(bottom: 16),
                    child: DropdownButtonFormField<int>(
                      initialValue:
                          categories.any(
                            (item) =>
                                int.tryParse(item['id'].toString()) ==
                                _selectedCategoryId,
                          )
                          ? _selectedCategoryId
                          : null,
                      decoration: const InputDecoration(
                        labelText: 'Kategori Sparepart',
                        border: OutlineInputBorder(),
                      ),
                      items: categories.map((category) {
                        return DropdownMenuItem<int>(
                          value: int.tryParse(category['id'].toString()),
                          child: Text(category['name']?.toString() ?? '-'),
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
                  ),

                  _buildTextField(
                    label: 'Satuan',
                    controller: _unitController,
                    validatorMessage: 'Satuan wajib diisi.',
                  ),

                  _buildTextField(
                    label: 'Deskripsi',
                    controller: _descriptionController,
                    validatorMessage: '',
                    maxLines: 3,
                  ),

                  const SizedBox(height: 12),

                  ElevatedButton.icon(
                    onPressed: _isSaving ? null : _updateSparepart,
                    icon: _isSaving
                        ? const SizedBox(
                            width: 18,
                            height: 18,
                            child: CircularProgressIndicator(strokeWidth: 2),
                          )
                        : const Icon(Icons.save),
                    label: Text(
                      _isSaving ? 'Menyimpan...' : 'Simpan Perubahan',
                    ),
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 16),
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}
