@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="page-header">
        <h2>Data Mahasiswa</h2>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('mahasiswa.index') }}" class="search-bar">
        <input type="text" name="search" placeholder="Cari NIM atau nama..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
        @if(request('search'))
            <a href="{{ route('mahasiswa.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Tempat Lahir</th>
                    <th>Jurusan</th>
                    <th>Tahun Masuk</th>
                    <th style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $m)
                    <tr>
                        <td>{{ $m->nim }}</td>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->jenis_kelamin }}</td>
                        <td>{{ $m->tanggal_lahir->format('d-m-Y') }}</td>
                        <td>{{ $m->tempat_lahir }}</td>
                        <td>{{ $m->jurusan }}</td>
                        <td>{{ $m->tahun_masuk }}</td>
                        <td>
                            <a href="{{ route('mahasiswa.edit', $m->id) }}" class="link-edit">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin hapus data {{ $m->nama }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            @if(request('search'))
                                Tidak ada data mahasiswa untuk "{{ request('search') }}".
                            @else
                                Belum ada data mahasiswa.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($mahasiswas->hasPages())
            <div class="pagination-wrap">
                {{ $mahasiswas->links() }}
            </div>
        @endif
    </div>
@endsection

