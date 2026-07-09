@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h2>Dashboard</h2>
        <span style="font-size:13px; color:#64748b;">Selamat datang, <strong>{{ auth()->user()->name }}</strong></span>
    </div>

    {{-- Stat Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-num">{{ $totalMahasiswa }}</div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
        <div class="stat-card green">
            <div class="stat-num">{{ $totalUsers }}</div>
            <div class="stat-label">Total Pengguna Sistem</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-num">{{ \App\Models\Mahasiswa::where('jenis_kelamin','Laki-Laki')->count() }}</div>
            <div class="stat-label">Mahasiswa Laki-Laki</div>
        </div>
        <div class="stat-card" style="border-color:#ec4899;">
            <div class="stat-num">{{ \App\Models\Mahasiswa::where('jenis_kelamin','Perempuan')->count() }}</div>
            <div class="stat-label">Mahasiswa Perempuan</div>
        </div>
    </div>

    {{-- Data Terbaru --}}
    <div style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
        <h3 style="font-size:16px; font-weight:600; color:#0f172a;">5 Mahasiswa Terbaru</h3>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Lihat Semua</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Tahun Masuk</th>
                    <th>Ditambahkan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaBaru as $m)
                    <tr>
                        <td>{{ $m->nim }}</td>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->jurusan }}</td>
                        <td>{{ $m->tahun_masuk }}</td>
                        <td>{{ $m->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada data mahasiswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

