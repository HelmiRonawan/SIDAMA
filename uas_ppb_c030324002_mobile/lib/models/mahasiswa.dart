class Mahasiswa {
  final int id;
  final String nim;
  final String nama;
  final String jenisKelamin;
  final String tanggalLahir;
  final String tempatLahir;
  final String jurusan;
  final int tahunMasuk;

  Mahasiswa({
    required this.id,
    required this.nim,
    required this.nama,
    required this.jenisKelamin,
    required this.tanggalLahir,
    required this.tempatLahir,
    required this.jurusan,
    required this.tahunMasuk,
  });

  factory Mahasiswa.fromJson(Map<String, dynamic> json) {
    return Mahasiswa(
      id: json['id'],
      nim: json['nim'] ?? '',
      nama: json['nama'] ?? '',
      jenisKelamin: json['jenis_kelamin'] ?? '',
      tanggalLahir: (json['tanggal_lahir'] ?? '').toString().split('T').first,
      tempatLahir: json['tempat_lahir'] ?? '',
      jurusan: json['jurusan'] ?? '',
      tahunMasuk: int.tryParse(json['tahun_masuk'].toString()) ?? 0,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'nim': nim,
      'nama': nama,
      'jenis_kelamin': jenisKelamin,
      'tanggal_lahir': tanggalLahir,
      'tempat_lahir': tempatLahir,
      'jurusan': jurusan,
      'tahun_masuk': tahunMasuk,
    };
  }
}
